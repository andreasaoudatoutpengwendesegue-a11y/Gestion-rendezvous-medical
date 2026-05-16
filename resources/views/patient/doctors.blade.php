@extends('layouts.app')

@section('title', 'Nos Médecins')
@section('page-title', 'Trouver un médecin')

@section('content')
{{-- Recherche --}}
<div class="bg-white rounded-2xl shadow-sm border p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-semibold text-gray-600 mb-1">Recherche</label>
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom ou spécialisation..."
                       class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Spécialisation</label>
            <select name="specialization" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none text-sm">
                <option value="">Toutes</option>
                @foreach($specializations as $spec)
                    <option value="{{ $spec }}" {{ request('specialization') === $spec ? 'selected' : '' }}>{{ $spec }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Prix min (MAD)</label>
            <input type="number" name="min_fee" value="{{ request('min_fee') }}" placeholder="0"
                   class="w-28 px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Prix max (MAD)</label>
            <input type="number" name="max_fee" value="{{ request('max_fee') }}" placeholder="9999"
                   class="w-28 px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Note min</label>
            <select name="min_rating" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none text-sm">
                <option value="">Toutes</option>
                @foreach([4, 3, 2, 1] as $r)
                    <option value="{{ $r }}" {{ request('min_rating') == $r ? 'selected' : '' }}>{{ $r }}+ ⭐</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="gradient-bg text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition">
            <i class="fas fa-filter mr-2"></i>Filtrer
        </button>
        <a href="{{ route('patient.doctors') }}" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
            Reset
        </a>
    </form>
</div>

{{-- Grid médecins --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse($doctors as $doctor)
    <div class="card-hover bg-white rounded-2xl shadow-sm border overflow-hidden">
        {{-- Header coloré --}}
        <div class="gradient-bg h-24 relative">
            <img src="{{ $doctor->avatar_url }}"
                 class="w-20 h-20 rounded-2xl object-cover border-4 border-white shadow-lg absolute -bottom-10 left-6">
        </div>

        <div class="pt-12 p-6">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="font-bold text-gray-800">Dr. {{ $doctor->full_name }}</h3>
                    <p class="text-sky-600 text-sm font-medium">{{ $doctor->specialization }}</p>
                    @if($doctor->city)
                    <p class="text-gray-400 text-xs mt-0.5"><i class="fas fa-map-marker-alt mr-1"></i>{{ $doctor->city }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <div class="flex items-center gap-1 text-yellow-500">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-xs {{ $i <= $doctor->average_rating ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                        @endfor
                    </div>
                    <p class="text-xs text-gray-400">{{ $doctor->total_reviews }} avis</p>
                </div>
            </div>

            @if($doctor->biography)
            <p class="text-gray-500 text-sm mt-3 line-clamp-2">{{ $doctor->biography }}</p>
            @endif

            <div class="flex items-center justify-between mt-4 pt-4 border-t">
                <div>
                    <p class="text-xs text-gray-400">Consultation</p>
                    <p class="font-bold text-gray-800">{{ number_format($doctor->consultation_fee, 0) }} MAD</p>
                </div>
                <a href="{{ route('patient.doctor-profile', $doctor) }}"
                   class="gradient-bg text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition">
                    <i class="fas fa-calendar-plus mr-1"></i>Consulter
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-20 text-gray-400">
        <i class="fas fa-user-md text-6xl mb-4"></i>
        <p class="text-lg">Aucun médecin trouvé</p>
    </div>
    @endforelse
</div>

<div class="mt-6">{{ $doctors->withQueryString()->links() }}</div>
@endsection