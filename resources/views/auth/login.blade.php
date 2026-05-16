@extends('layouts.app')
@section('title', 'Connexion')
@section('content')

<div class="min-h-screen flex" style="background: linear-gradient(160deg, #FFFDF0 0%, #FFF9C4 50%, #FFEAA7 100%);">

    {{-- ══════ Panneau gauche décoratif ══════ --}}
    <div class="hidden lg:flex lg:w-1/2 items-center justify-center p-12 relative overflow-hidden"
         style="background: linear-gradient(145deg, #F5C518 0%, #F9A825 50%, #FFD700 100%);">

        {{-- Cercles décoratifs --}}
        <div class="absolute top-0 right-0 w-80 h-80 bg-white/10 rounded-full -translate-y-1/3 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-60 h-60 bg-white/10 rounded-full translate-y-1/3 -translate-x-1/3"></div>
        <div class="absolute top-1/2 left-1/2 w-32 h-32 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>

        <div class="relative text-center text-gray-900 z-10 max-w-sm">
            {{-- Logo --}}
            <div class="w-28 h-28 bg-white rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-2xl">
                <i class="fas fa-heartbeat text-yellow-500 text-6xl"></i>
            </div>
            <h1 class="text-5xl font-black mb-3 tracking-tight">SantéExpress</h1>
            <p class="text-gray-800 text-lg font-semibold mb-10">Votre santé, notre priorité</p>

            {{-- Features --}}
            <div class="space-y-3 text-left">
                @foreach([
                    ['icon' => 'calendar-check', 'text' => 'Prenez RDV en quelques clics'],
                    ['icon' => 'user-md',         'text' => 'Des médecins qualifiés'],
                    ['icon' => 'comments',         'text' => 'Messagerie directe sécurisée'],
                    ['icon' => 'robot',            'text' => 'Assistant IA intégré'],
                    ['icon' => 'star',             'text' => 'Système d\'avis et notations'],
                ] as $f)
                <div class="flex items-center gap-3 bg-white/30 backdrop-blur-sm rounded-2xl px-4 py-3">
                    <div class="w-8 h-8 bg-white/50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-{{ $f['icon'] }} text-gray-800 text-sm"></i>
                    </div>
                    <span class="text-gray-900 font-semibold text-sm">{{ $f['text'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ══════ Panneau droit — Formulaire ══════ --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-12">
        <div class="w-full max-w-md">

            {{-- Logo mobile uniquement --}}
            <div class="lg:hidden text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl shadow-lg mb-3"
                     style="background: linear-gradient(135deg,#F5C518,#F9A825)">
                    <i class="fas fa-heartbeat text-gray-900 text-3xl"></i>
                </div>
                <h1 class="text-2xl font-black text-gray-800">SantéExpress</h1>
            </div>

            {{-- Card formulaire --}}
            <div class="bg-white rounded-3xl shadow-2xl p-8 border border-yellow-100">

                <div class="mb-7">
                  
                    <p class="text-gray-500 text-sm mt-1">Connectez-vous à votre espace santé</p>
                </div>

                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-2xl p-4 mb-6">
                    @foreach($errors->all() as $e)
                        <p class="text-red-600 text-sm flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i>{{ $e }}
                        </p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Adresse email
                        </label>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center">
                                <i class="fas fa-envelope text-yellow-400"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   autocomplete="email"
                                   class="w-full pl-11 pr-4 py-3.5 border-2 border-gray-100 rounded-2xl
                                          text-sm bg-gray-50 focus:bg-white transition font-medium"
                                   placeholder="votre@email.com">
                        </div>
                    </div>

                    {{-- Mot de passe --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Mot de passe
                        </label>
                        <div class="relative" x-data="{ show: false }">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2">
                                <i class="fas fa-lock text-yellow-400"></i>
                            </div>
                            <input :type="show ? 'text' : 'password'"
                                   name="password" required
                                   class="w-full pl-11 pr-12 py-3.5 border-2 border-gray-100 rounded-2xl
                                          text-sm bg-gray-50 focus:bg-white transition font-medium"
                                   placeholder="••••••••">
                            <button type="button" @click="show = !show"
                                    class="absolute right-4 top-1/2 -translate-y-1/2
                                           text-gray-400 hover:text-yellow-500 transition">
                                <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer select-none">
                            <input type="checkbox" name="remember"
                                   class="w-4 h-4 rounded accent-yellow-400">
                            <span>Se souvenir de moi</span>
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="btn-primary w-full py-3.5 rounded-2xl text-base shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Se connecter
                    </button>
                </form>

                {{-- Divider --}}
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-100"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="bg-white px-4 text-xs text-gray-400 font-medium">ou</span>
                    </div>
                </div>

                <p class="text-center text-gray-500 text-sm">
                    Pas encore de compte ?
                    <a href="{{ route('register') }}"
                       class="text-yellow-600 font-black hover:text-yellow-700 hover:underline ml-1 transition">
                        S'inscrire gratuitement →
                    </a>
                </p>
            </div>

            {{-- Comptes démo --}}
            <div class="mt-5 p-4 bg-white/80 backdrop-blur border border-yellow-200 rounded-2xl shadow-sm">
                <p class="font-black text-gray-700 text-xs mb-3 flex items-center gap-2">
                    <span class="w-5 h-5 gradient-bg rounded-full flex items-center justify-center text-gray-900">
                        <i class="fas fa-flask text-xs"></i>
                    </span>
                  {{-- Comptes démo --}}
<div class="mt-5 p-4 bg-white/80 backdrop-blur border border-yellow-200 rounded-2xl shadow-sm">
    <p class="font-black text-gray-700 text-xs mb-3 flex items-center gap-2">
        <span class="w-5 h-5 gradient-bg rounded-full flex items-center justify-center text-gray-900">
            <i class="fas fa-flask text-xs"></i>
        </span>
        Comptes de démonstration
    </p>
    <div class="space-y-2 text-xs">
        <div class="flex items-center justify-between bg-yellow-50 rounded-xl px-3 py-2 gap-2">
            <span class="text-gray-500 font-semibold shrink-0">👨‍⚕️ Médecin</span>
            <span class="font-mono text-yellow-700 font-bold">francia@mediconnect.com</span>
            <span class="font-mono text-gray-500 shrink-0">Doctor123!</span>
        </div>
        <div class="flex items-center justify-between bg-amber-50 rounded-xl px-3 py-2 gap-2">
            <span class="text-gray-500 font-semibold shrink-0">🧑 Patient</span>
            <span class="font-mono text-yellow-700 font-bold">patient1@mediconnect.com</span>
            <span class="font-mono text-gray-500 shrink-0">Patient123!</span>
        </div>
    </div>
</div>

        </div>
    </div>
</div>

@endsection