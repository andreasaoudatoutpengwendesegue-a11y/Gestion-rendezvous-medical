@extends('layouts.app')

@section('title', 'Dashboard Médecin')
@section('page-title', 'Tableau de bord')

@section('content')
{{-- Stats --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    @php
    $statCards = [
        ['label' => 'En attente',  'value' => $stats['pending'],   'icon' => 'clock',         'color' => 'yellow'],
        ['label' => 'Acceptés',    'value' => $stats['accepted'],   'icon' => 'calendar-check', 'color' => 'blue'],
        ['label' => 'Terminés',    'value' => $stats['completed'],  'icon' => 'check-double',   'color' => 'green'],
        ['label' => 'Total',       'value' => $stats['total'],      'icon' => 'chart-bar',      'color' => 'purple'],
    ];
    $colorMap = [
        'yellow' => ['bg' => 'bg-yellow-50', 'icon' => 'bg-yellow-100 text-yellow-600', 'text' => 'text-yellow-600'],
        'blue'   => ['bg' => 'bg-blue-50',   'icon' => 'bg-blue-100 text-blue-600',     'text' => 'text-blue-600'],
        'green'  => ['bg' => 'bg-green-50',  'icon' => 'bg-green-100 text-green-600',   'text' => 'text-green-600'],
        'purple' => ['bg' => 'bg-purple-50', 'icon' => 'bg-purple-100 text-purple-600', 'text' => 'text-purple-600'],
    ];
    @endphp

    @foreach($statCards as $card)
    @php $c = $colorMap[$card['color']]; @endphp
    <div class="card-hover {{ $c['bg'] }} rounded-2xl p-6 border border-white shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">{{ $card['label'] }}</p>
                <p class="text-4xl font-bold text-gray-800 mt-1">{{ $card['value'] }}</p>
            </div>
            <div class="w-14 h-14 {{ $c['icon'] }} rounded-2xl flex items-center justify-center">
                <i class="fas fa-{{ $card['icon'] }} text-xl"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Rendez-vous du jour --}}
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-gray-800 text-lg"><i class="fas fa-calendar-day text-sky-500 mr-2"></i>Aujourd'hui</h2>
            <span class="text-sm text-gray-400">{{ now()->format('d/m/Y') }}</span>
        </div>

        @forelse($todayAppointments as $apt)
        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl mb-3 hover:bg-sky-50 transition">
            <img src="{{ $apt->patient->avatar_url }}" class="w-12 h-12 rounded-full object-cover border-2 border-sky-200">
            <div class="flex-1">
                <p class="font-semibold text-gray-800">{{ $apt->patient->full_name }}</p>
                <p class="text-sm text-gray-500">{{ $apt->appointment_date->format('H:i') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold
                {{ $apt->status === 'accepted' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                {{ ucfirst($apt->status) }}
            </span>
        </div>
        @empty
        <div class="text-center py-8 text-gray-400">
            <i class="fas fa-calendar-times text-4xl mb-3"></i>
            <p>Aucun rendez-vous aujourd'hui</p>
        </div>
        @endforelse
    </div>

    {{-- Derniers rendez-vous --}}
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-gray-800 text-lg"><i class="fas fa-history text-purple-500 mr-2"></i>Récents</h2>
            <a href="{{ route('doctor.appointments') }}" class="text-sky-500 text-sm hover:underline">Voir tout</a>
        </div>

        @forelse($recentAppointments as $apt)
        <div class="flex items-center gap-3 py-3 border-b last:border-0">
            <img src="{{ $apt->patient->avatar_url }}" class="w-10 h-10 rounded-full object-cover">
            <div class="flex-1 min-w-0">
                <p class="font-medium text-gray-800 text-sm truncate">{{ $apt->patient->full_name }}</p>
                <p class="text-xs text-gray-400">{{ $apt->appointment_date->format('d/m/Y H:i') }}</p>
            </div>
            <span class="px-2 py-1 rounded-full text-xs font-medium
                @if($apt->status === 'completed') bg-green-100 text-green-700
                @elseif($apt->status === 'accepted') bg-blue-100 text-blue-700
                @elseif($apt->status === 'pending') bg-yellow-100 text-yellow-700
                @else bg-red-100 text-red-700 @endif">
                {{ ucfirst($apt->status) }}
            </span>
        </div>
        @empty
        <p class="text-center text-gray-400 py-4">Aucun rendez-vous</p>
        @endforelse

        @if($unreadCount > 0)
        <div class="mt-4 p-3 bg-red-50 rounded-xl border border-red-100">
            <a href="{{ route('messages.index') }}" class="flex items-center gap-2 text-red-600 font-medium text-sm">
                <i class="fas fa-envelope"></i>
                {{ $unreadCount }} message(s) non lu(s)
                <i class="fas fa-arrow-right ml-auto"></i>
            </a>
        </div>
        @endif
    </div>
</div>
@endsection