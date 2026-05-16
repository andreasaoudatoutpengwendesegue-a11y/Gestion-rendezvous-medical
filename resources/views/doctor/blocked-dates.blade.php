@extends('layouts.app')

@section('title', 'Indisponibilités')
@section('page-title', 'Gestion des indisponibilités')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Formulaire --}}
    <div class="bg-white rounded-2xl shadow-sm border p-6">
        <h2 class="font-bold text-gray-800 mb-5"><i class="fas fa-ban text-red-500 mr-2"></i>Bloquer une date</h2>
        <form method="POST" action="{{ route('doctor.blocked-dates.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Date</label>
                <input type="date" name="blocked_date" min="{{ date('Y-m-d') }}" required
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-400 outline-none">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Raison (optionnel)</label>
                <input type="text" name="reason" placeholder="Congé, formation..."
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-400 outline-none">
            </div>
            <button type="submit" class="w-full bg-red-500 text-white py-3 rounded-xl font-semibold hover:bg-red-600 transition">
                <i class="fas fa-plus mr-2"></i>Bloquer
            </button>
        </form>
    </div>

    {{-- Liste --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border p-6">
        <h2 class="font-bold text-gray-800 mb-5"><i class="fas fa-calendar-minus text-orange-500 mr-2"></i>Dates bloquées</h2>

        @forelse($blocked as $date)
        <div class="flex items-center justify-between p-4 bg-red-50 border border-red-100 rounded-xl mb-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-ban text-red-500"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($date->blocked_date)->format('d/m/Y') }}</p>
                    @if($date->reason)
                    <p class="text-sm text-gray-500">{{ $date->reason }}</p>
                    @endif
                </div>
            </div>
            <form method="POST" action="{{ route('doctor.blocked-dates.destroy', $date) }}">
                @csrf @method('DELETE')
                <button class="p-2 bg-white border border-red-200 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>
        </div>
        @empty
        <div class="text-center py-12 text-gray-400">
            <i class="fas fa-check-circle text-5xl mb-3 text-green-300"></i>
            <p>Aucune date bloquée</p>
        </div>
        @endforelse
    </div>
</div>
@endsection