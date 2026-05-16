@extends('layouts.app')

@section('title', 'Dr. '.$doctor->full_name)
@section('page-title', 'Profil du médecin')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Profil --}}
    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
            <div class="gradient-bg h-32 relative">
                <img src="{{ $doctor->avatar_url }}"
                     class="w-24 h-24 rounded-2xl object-cover border-4 border-white shadow-xl absolute -bottom-12 left-6">
            </div>
            <div class="pt-16 p-6">
                <h2 class="text-2xl font-bold text-gray-800">Dr. {{ $doctor->full_name }}</h2>
                <p class="text-sky-600 font-semibold">{{ $doctor->specialization }}</p>
                @if($doctor->city)
                <p class="text-gray-400 text-sm mt-1"><i class="fas fa-map-marker-alt mr-1"></i>{{ $doctor->city }}</p>
                @endif

                <div class="flex items-center gap-2 mt-3">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= $doctor->average_rating ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                    @endfor
                    <span class="text-sm text-gray-500">({{ $doctor->total_reviews }} avis)</span>
                </div>

                <div class="mt-4 p-3 bg-sky-50 rounded-xl">
                    <p class="text-xs text-gray-500">Frais de consultation</p>
                    <p class="text-2xl font-bold text-sky-600">{{ number_format($doctor->consultation_fee, 0) }} MAD</p>
                </div>

                @if($doctor->biography)
                <div class="mt-4">
                    <h4 class="font-semibold text-gray-700 mb-2">Biographie</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $doctor->biography }}</p>
                </div>
                @endif

                <a href="{{ route('messages.conversation', $doctor) }}"
                   class="mt-4 flex items-center justify-center gap-2 w-full border-2 border-sky-500 text-sky-600 py-2.5 rounded-xl font-semibold hover:bg-sky-50 transition">
                    <i class="fas fa-comments"></i> Envoyer un message
                </a>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        {{-- Formulaire RDV --}}
        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <h3 class="font-bold text-gray-800 text-lg mb-5">
                <i class="fas fa-calendar-plus text-sky-500 mr-2"></i>Prendre un rendez-vous
            </h3>

            <form method="POST" action="{{ route('patient.book', $doctor) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Date et heure</label>
                    <input type="datetime-local" name="appointment_date" required
                           min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Motif de consultation</label>
                    <textarea name="reason" rows="3" placeholder="Décrivez brièvement votre motif..."
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none resize-none"></textarea>
                </div>
                <div class="bg-yellow-50 border border-yellow-100 rounded-xl p-3 text-sm text-yellow-700">
                    <i class="fas fa-info-circle mr-2"></i>
                    Frais de consultation : <strong>{{ $doctor->consultation_fee }} MAD</strong>.
                    Le rendez-vous sera confirmé par le médecin.
                </div>
                <button type="submit" class="w-full gradient-bg text-white font-bold py-3 rounded-xl hover:opacity-90 transition shadow-lg">
                    <i class="fas fa-paper-plane mr-2"></i>Envoyer la demande
                </button>
            </form>
        </div>

        {{-- Avis --}}
        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <h3 class="font-bold text-gray-800 text-lg mb-5">
                <i class="fas fa-star text-yellow-500 mr-2"></i>Avis patients ({{ $reviews->count() }})
            </h3>

            @forelse($reviews as $review)
            <div class="p-4 bg-gray-50 rounded-xl mb-3">
                <div class="flex items-center gap-3 mb-2">
                    <img src="{{ $review->patient->avatar_url }}" class="w-9 h-9 rounded-full object-cover">
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">{{ $review->patient->full_name }}</p>
                        <div class="flex">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-xs {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                            @endfor
                        </div>
                    </div>
                    <span class="ml-auto text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                </div>
                @if($review->comment)
                <p class="text-sm text-gray-600">{{ $review->comment }}</p>
                @endif
            </div>
            @empty
            <p class="text-center text-gray-400 py-6">Aucun avis pour ce médecin</p>
            @endforelse
        </div>
    </div>
</div>
@endsection