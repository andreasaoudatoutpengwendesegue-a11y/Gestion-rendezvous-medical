<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Message;
use App\Models\User;
use App\Models\BlockedDate;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DoctorController extends Controller
{
    public function dashboard()
    {
        $doctor = auth()->user();

        $stats = [
            'pending'   => Appointment::where('doctor_id', $doctor->id)->where('status', 'pending')->count(),
            'accepted'  => Appointment::where('doctor_id', $doctor->id)->where('status', 'accepted')->count(),
            'completed' => Appointment::where('doctor_id', $doctor->id)->where('status', 'completed')->count(),
            'total'     => Appointment::where('doctor_id', $doctor->id)->count(),
        ];

        $todayAppointments = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', today())
            ->with('patient')
            ->orderBy('appointment_date')
            ->get();

        $unreadCount = Message::where('receiver_id', $doctor->id)->where('is_read', false)->count();

        $recentAppointments = Appointment::where('doctor_id', $doctor->id)
            ->with('patient')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('doctor.dashboard', compact('stats', 'todayAppointments', 'unreadCount', 'recentAppointments'));
    }

    public function appointments(Request $request)
    {
        $query = Appointment::where('doctor_id', auth()->id())->with('patient');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        $appointments = $query->orderByDesc('appointment_date')->paginate(10);

        return view('doctor.appointments', compact('appointments'));
    }

    public function updateAppointment(Request $request, Appointment $appointment)
    {
        // Sécurité : seul le médecin concerné peut modifier
        abort_if($appointment->doctor_id !== auth()->id(), 403);

        $request->validate([
            'status' => 'required|in:accepted,rejected,completed',
            'notes'  => 'nullable|string|max:2000',
        ]);

        $appointment->update($request->only('status', 'notes'));

        return back()->with('success', 'Rendez-vous mis à jour.');
    }

    public function blockedDates()
    {
        $blocked = BlockedDate::where('doctor_id', auth()->id())->orderBy('blocked_date')->get();
        return view('doctor.blocked-dates', compact('blocked'));
    }

    public function storeBlockedDate(Request $request)
    {
        $request->validate([
            'blocked_date' => 'required|date|after_or_equal:today',
            'reason'       => 'nullable|string|max:255',
        ]);

        BlockedDate::create([
            'doctor_id'    => auth()->id(),
            'blocked_date' => $request->blocked_date,
            'reason'       => $request->reason,
        ]);

        return back()->with('success', 'Date bloquée.');
    }

    public function deleteBlockedDate(BlockedDate $blockedDate)
    {
        abort_if($blockedDate->doctor_id !== auth()->id(), 403);
        $blockedDate->delete();
        return back()->with('success', 'Date débloquée.');
    }
}
