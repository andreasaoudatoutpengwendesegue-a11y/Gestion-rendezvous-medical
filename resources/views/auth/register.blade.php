@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="min-h-screen gradient-bg flex items-center justify-center p-4 py-10">
    <div class="w-full max-w-2xl">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl shadow-lg mb-4">
                <i class="fas fa-heartbeat text-sky-500 text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-white">SantéExpress</h1>
            <p class="text-sky-100 mt-1">Créez votre compte</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8" x-data="{ role: '{{ old('role', 'patient') }}' }">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Inscription</h2>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                    @foreach($errors->all() as $error)
                        <p class="text-red-600 text-sm"><i class="fas fa-exclamation-circle mr-2"></i>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                {{-- Choix du rôle --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Je suis un :</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="patient" x-model="role" class="sr-only">
                            <div :class="role === 'patient' ? 'border-sky-500 bg-sky-50 ring-2 ring-sky-300' : 'border-gray-200'"
                                 class="border-2 rounded-xl p-4 text-center transition-all">
                                <i class="fas fa-user text-3xl mb-2" :class="role === 'patient' ? 'text-sky-500' : 'text-gray-400'"></i>
                                <p class="font-semibold" :class="role === 'patient' ? 'text-sky-700' : 'text-gray-600'">Patient</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="doctor" x-model="role" class="sr-only">
                            <div :class="role === 'doctor' ? 'border-purple-500 bg-purple-50 ring-2 ring-purple-300' : 'border-gray-200'"
                                 class="border-2 rounded-xl p-4 text-center transition-all">
                                <i class="fas fa-user-md text-3xl mb-2" :class="role === 'doctor' ? 'text-purple-500' : 'text-gray-400'"></i>
                                <p class="font-semibold" :class="role === 'doctor' ? 'text-purple-700' : 'text-gray-600'">Médecin</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Infos communes --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Prénom</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none"
                               placeholder="John">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nom</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none"
                               placeholder="Doe">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none"
                           placeholder="votre@email.com">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Téléphone</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none"
                           placeholder="+212 6XX XXX XXX">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none"
                               placeholder="••••••••">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Confirmer</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none"
                               placeholder="••••••••">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Photo de profil</label>
                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-sky-50 file:text-sky-700">
                    <p class="text-xs text-gray-400 mt-1">JPG/PNG, max 2MB</p>
                </div>

                {{-- Champs médecin --}}
                <div x-show="role === 'doctor'" x-transition class="space-y-4 border-t pt-4">
                    <h3 class="font-semibold text-purple-700"><i class="fas fa-stethoscope mr-2"></i>Informations médicales</h3>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Spécialisation</label>
                            <input type="text" name="specialization" value="{{ old('specialization') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-400 outline-none"
                                   placeholder="Cardiologie">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Frais (MAD)</label>
                            <input type="number" name="consultation_fee" value="{{ old('consultation_fee') }}" min="0"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-400 outline-none"
                                   placeholder="300">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ville</label>
                        <input type="text" name="city" value="{{ old('city') }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-400 outline-none"
                               placeholder="Casablanca">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Biographie</label>
                        <textarea name="biography" rows="3"
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-400 outline-none resize-none"
                                  placeholder="Décrivez votre expérience...">{{ old('biography') }}</textarea>
                    </div>
                </div>

                <button type="submit"
                        class="w-full gradient-bg text-white font-bold py-3 rounded-xl hover:opacity-90 transition-all shadow-lg">
                    <i class="fas fa-user-plus mr-2"></i> Créer mon compte
                </button>
            </form>

            <p class="text-center text-gray-600 mt-6 text-sm">
                Déjà un compte ?
                <a href="{{ route('login') }}" class="text-sky-500 font-semibold hover:underline">Se connecter</a>
            </p>
        </div>
    </div>
</div>
@endsection
