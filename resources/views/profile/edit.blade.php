@extends('layouts.app')

@section('title', 'Mon Profil')
@section('page-title', 'Mon profil')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Photo & Info rapide --}}
    <div class="bg-white rounded-2xl shadow-sm border p-6 text-center">
        <div class="relative inline-block mb-4">
            <img src="{{ $user->avatar_url }}" class="w-28 h-28 rounded-2xl object-cover border-4 border-sky-100 shadow">
        </div>
        <h2 class="text-xl font-bold text-gray-800">{{ $user->full_name }}</h2>
        <p class="text-sky-600 font-medium">{{ $user->isDoctor() ? 'Médecin - '.$user->specialization : 'Patient' }}</p>
        <p class="text-gray-400 text-sm mt-1">{{ $user->email }}</p>
        <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold
            {{ $user->isDoctor() ? 'bg-purple-100 text-purple-700' : 'bg-sky-100 text-sky-700' }}">
            {{ $user->isDoctor() ? 'Médecin' : 'Patient' }}
        </span>
    </div>

    <div class="lg:col-span-2 space-y-6">
        {{-- Modifier infos --}}
        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <h3 class="font-bold text-gray-800 mb-5"><i class="fas fa-user-edit text-sky-500 mr-2"></i>Modifier mes informations</h3>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PUT')

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Prénom</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nom</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Téléphone</label>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ville</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none">
                </div>

                @if($user->isDoctor())
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Spécialisation</label>
                        <input type="text" name="specialization" value="{{ old('specialization', $user->specialization) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Frais (MAD)</label>
                        <input type="number" name="consultation_fee" value="{{ old('consultation_fee', $user->consultation_fee) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Biographie</label>
                    <textarea name="biography" rows="4"
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none resize-none">{{ old('biography', $user->biography) }}</textarea>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Photo de profil</label>
                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-sky-50 file:text-sky-700 text-sm">
                </div>

                <button type="submit" class="gradient-bg text-white px-6 py-3 rounded-xl font-bold hover:opacity-90 transition shadow">
                    <i class="fas fa-save mr-2"></i>Sauvegarder
                </button>
            </form>
        </div>

        {{-- Changer mot de passe --}}
        <div class="bg-white rounded-2xl shadow-sm border p-6">
            <h3 class="font-bold text-gray-800 mb-5"><i class="fas fa-lock text-red-500 mr-2"></i>Changer le mot de passe</h3>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe actuel</label>
                    <input type="password" name="current_password" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-400 outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nouveau</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-400 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Confirmer</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none">
                    </div>
                </div>

                <button type="submit" class="bg-red-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-red-600 transition shadow">
                    <i class="fas fa-key mr-2"></i>Changer le mot de passe
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
