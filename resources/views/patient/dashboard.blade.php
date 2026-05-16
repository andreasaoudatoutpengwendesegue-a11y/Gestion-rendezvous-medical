@extends('layouts.app')

@section('title', 'Dashboard Patient')
@section('page-title', 'Mon espace santé')

@section('content')
{{-- Stats --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    @foreach([
        ['label' => 'En attente',  'value' => $stats['pending'],   'icon' => 'clock',          'from' => '#F59E0B', 'to' => '#FBBF24'],
        ['label' => 'Confirmés',   'value' => $stats['accepted'],   'icon' => 'calendar-check', 'from' => '#0EA5E9', 'to' => '#38BDF8'],
        ['label' => 'Terminés',    'value' => $stats['completed'],  'icon' => 'check-double',   'from' => '#10B981', 'to' => '#34D399'],
    ] as $card)
    <div class="rounded-2xl p-6 text-white card-hover shadow-lg" style="background: linear-gradient(135deg, {{ $card['from'] }}, {{ $card['to'] }})">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/80 text-sm">{{ $card['label'] }}</p>
                <p class="text-4xl font-bold mt-1">{{ $card['value'] }}</p>
            </div>
            <i class="fas fa-{{ $card['icon'] }} text-4xl text-white/30"></i>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Prochains RDV --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-gray-800 text-lg"><i class="fas fa-calendar-alt text-sky-500 mr-2"></i>Prochains rendez-vous</h2>
            <a href="{{ route('patient.appointments') }}" class="text-sky-500 text-sm hover:underline">Voir tout</a>
        </div>

        @forelse($upcomingAppointments as $apt)
        <div class="flex items-center gap-4 p-4 border border-gray-100 rounded-xl mb-3 hover:border-sky-200 transition">
            <img src="{{ $apt->doctor->avatar_url }}" class="w-14 h-14 rounded-2xl object-cover border-2 border-sky-100">
            <div class="flex-1">
                <p class="font-semibold text-gray-800">Dr. {{ $apt->doctor->full_name }}</p>
                <p class="text-sm text-gray-500">{{ $apt->doctor->specialization }}</p>
                <p class="text-xs text-sky-600 mt-1"><i class="fas fa-clock mr-1"></i>{{ $apt->appointment_date->format('d/m/Y à H:i') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold
                {{ $apt->status === 'accepted' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                {{ ucfirst($apt->status) }}
            </span>
        </div>
        @empty
        <div class="text-center py-10 text-gray-400">
            <i class="fas fa-calendar-plus text-5xl mb-3"></i>
            <p>Aucun rendez-vous à venir</p>
            <a href="{{ route('patient.doctors') }}" class="mt-3 inline-block gradient-bg text-white px-5 py-2 rounded-xl text-sm font-semibold">
                Prendre un RDV
            </a>
        </div>
        @endforelse
    </div>

    {{-- Actions rapides --}}
    <div class="space-y-4">
        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <h2 class="font-bold text-gray-800 mb-4">Actions rapides</h2>
            <div class="space-y-3">
                <a href="{{ route('patient.doctors') }}"
                   class="flex items-center gap-3 p-3 bg-sky-50 rounded-xl hover:bg-sky-100 transition">
                    <div class="w-10 h-10 bg-sky-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-search text-white"></i>
                    </div>
                    <span class="font-medium text-gray-800 text-sm">Trouver un médecin</span>
                    <i class="fas fa-chevron-right ml-auto text-gray-400 text-xs"></i>
                </a>
                <a href="{{ route('messages.index') }}"
                   class="flex items-center gap-3 p-3 bg-purple-50 rounded-xl hover:bg-purple-100 transition">
                    <div class="w-10 h-10 bg-purple-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-comments text-white"></i>
                    </div>
                    <span class="font-medium text-gray-800 text-sm">Messagerie</span>
                    <i class="fas fa-chevron-right ml-auto text-gray-400 text-xs"></i>
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 p-3 bg-green-50 rounded-xl hover:bg-green-100 transition">
                    <div class="w-10 h-10 bg-green-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-cog text-white"></i>
                    </div>
                    <span class="font-medium text-gray-800 text-sm">Mon profil</span>
                    <i class="fas fa-chevron-right ml-auto text-gray-400 text-xs"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection