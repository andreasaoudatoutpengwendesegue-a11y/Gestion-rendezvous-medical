<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\BlockedDate;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function dashboard()
    {
        $patient = auth()->user();

        $stats = [
            'pending'   => Appointment::where('patient_id', $patient->id)->where('status', 'pending')->count(),
            'accepted'  => Appointment::where('patient_id', $patient->id)->where('status', 'accepted')->count(),
            'completed' => Appointment::where('patient_id', $patient->id)->where('status', 'completed')->count(),
        ];

        $upcomingAppointments = Appointment::where('patient_id', $patient->id)
            ->whereIn('status', ['pending', 'accepted'])
            ->where('appointment_date', '>=', now())
            ->with('doctor')
            ->orderBy('appointment_date')
            ->take(5)
            ->get();

        return view('patient.dashboard', compact('stats', 'upcomingAppointments'));
    }

    public function doctors(Request $request)
    {
        $query = User::where('role', 'doctor')->where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('specialization', 'like', "%$search%");
            });
        }

        if ($request->filled('specialization')) {
            $query->where('specialization', $request->specialization);
        }

        if ($request->filled('min_fee')) {
            $query->where('consultation_fee', '>=', $request->min_fee);
        }

        if ($request->filled('max_fee')) {
            $query->where('consultation_fee', '<=', $request->max_fee);
        }

        if ($request->filled('min_rating')) {
            $query->where('average_rating', '>=', $request->min_rating);
        }

        $specializations = User::where('role', 'doctor')->distinct()->pluck('specialization')->filter()->sort();

        $doctors = $query->orderByDesc('average_rating')->paginate(9);

        return view('patient.doctors', compact('doctors', 'specializations'));
    }

    public function doctorProfile(User $doctor)
    {
        abort_if(!$doctor->isDoctor(), 404);
        $reviews = $doctor->reviewsAsDoctor()->with('patient')->latest()->take(10)->get();
        return view('patient.doctor-profile', compact('doctor', 'reviews'));
    }

    public function bookAppointment(Request $request, User $doctor)
    {
        abort_if(!$doctor->isDoctor(), 404);

        $request->validate([
            'appointment_date' => 'required|date|after:now',
            'reason'           => 'nullable|string|max:500',
        ]);

        // Vérifier si la date est bloquée
        $isBlocked = BlockedDate::where('doctor_id', $doctor->id)
            ->whereDate('blocked_date', date('Y-m-d', strtotime($request->appointment_date)))
            ->exists();

        if ($isBlocked) {
            return back()->withErrors(['appointment_date' => 'Ce médecin est indisponible à cette date.']);
        }

        // Vérifier doublon
        $exists = Appointment::where('doctor_id', $doctor->id)
            ->where('patient_id', auth()->id())
            ->whereIn('status', ['pending', 'accepted'])
            ->whereDate('appointment_date', date('Y-m-d', strtotime($request->appointment_date)))
            ->exists();

        if ($exists) {
            return back()->withErrors(['appointment_date' => 'Vous avez déjà un rendez-vous ce jour avec ce médecin.']);
        }

        Appointment::create([
            'patient_id'       => auth()->id(),
            'doctor_id'        => $doctor->id,
            'appointment_date' => $request->appointment_date,
            'reason'           => $request->reason,
            'fee'              => $doctor->consultation_fee,
            'status'           => 'pending',
        ]);

        return redirect()->route('patient.appointments')->with('success', 'Rendez-vous demandé avec succès !');
    }

    public function appointments()
    {
        $appointments = Appointment::where('patient_id', auth()->id())
            ->with('doctor')
            ->orderByDesc('appointment_date')
            ->paginate(10);

        return view('patient.appointments', compact('appointments'));
    }

    public function cancelAppointment(Appointment $appointment)
    {
        abort_if($appointment->patient_id !== auth()->id(), 403);
        abort_if(!in_array($appointment->status, ['pending', 'accepted']), 403);

        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Rendez-vous annulé.');
    }

    public function storeReview(Request $request, Appointment $appointment)
    {
        abort_if($appointment->patient_id !== auth()->id(), 403);
        abort_if(!$appointment->isCompleted(), 403);
        abort_if($appointment->review()->exists(), 403);

        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'patient_id'     => auth()->id(),
            'doctor_id'      => $appointment->doctor_id,
            'appointment_id' => $appointment->id,
            'rating'         => $request->rating,
            'comment'        => $request->comment,
        ]);

        // Recalcul note moyenne
        $doctor = $appointment->doctor;
        $avg    = Review::where('doctor_id', $doctor->id)->avg('rating');
        $total  = Review::where('doctor_id', $doctor->id)->count();
        $doctor->update(['average_rating' => round($avg, 1), 'total_reviews' => $total]);

        return back()->with('success', 'Avis publié, merci !');
    }
}
