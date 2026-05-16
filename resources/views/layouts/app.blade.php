<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SantéExpress') — Gestion de Rendez-vous</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary:   { DEFAULT: '#F5C518', dark: '#D4A017', light: '#FFF3B0' },
                        secondary: { DEFAULT: '#F9A825', dark: '#F57F17' },
                        accent:    { DEFAULT: '#FFF8DC', dark: '#FFE066' },
                    }
                }
            }
        }
    </script>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background: #FFFDF0; }

        .gradient-bg {
            background: linear-gradient(135deg, #F5C518 0%, #F9A825 60%, #FFD700 100%);
        }

        .card-hover { transition: all .3s ease; }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(245, 197, 24, 0.25);
        }

        .sidebar-link { transition: all .2s ease; border-right: 3px solid transparent; }
        .sidebar-link:hover {
            background: rgba(245, 197, 24, 0.10);
            color: #D4A017;
            border-right: 3px solid #F5C518;
        }
        .sidebar-link.active {
            background: rgba(245, 197, 24, 0.15);
            color: #B8860B;
            border-right: 3px solid #F5C518;
            font-weight: 700;
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #FFFDF0; }
        ::-webkit-scrollbar-thumb { background: #F5C518; border-radius: 3px; }

        input:focus, select:focus, textarea:focus {
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(245, 197, 24, 0.35) !important;
            border-color: #F5C518 !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, #F5C518, #F9A825);
            color: #1a1a1a;
            font-weight: 700;
            transition: all .3s;
            box-shadow: 0 4px 14px rgba(245,197,24,0.35);
        }
        .btn-primary:hover {
            opacity: 0.88;
            box-shadow: 0 8px 20px rgba(245,197,24,0.45);
            transform: translateY(-1px);
        }

        .badge-pending   { background:#FFF9C4; color:#92660A; }
        .badge-accepted  { background:#FFF3B0; color:#B8860B; }
        .badge-completed { background:#D4EDDA; color:#155724; }
        .badge-rejected  { background:#FFE4E1; color:#9B2335; }
        .badge-cancelled { background:#F5F5F5; color:#6B7280; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">

@auth
<div class="flex h-screen overflow-hidden">

    {{-- ═══════════════ SIDEBAR ═══════════════ --}}
    <aside class="w-64 bg-white shadow-xl flex flex-col flex-shrink-0 overflow-y-auto border-r border-yellow-100">

        {{-- Logo --}}
        <div class="gradient-bg p-6">
            <a href="{{ auth()->user()->isDoctor() ? route('doctor.dashboard') : route('patient.dashboard') }}"
               class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-md">
                    <i class="fas fa-heartbeat text-yellow-500 text-lg"></i>
                </div>
                <span class="text-gray-900 font-black text-xl tracking-tight">SantéExpress</span>
            </a>
        </div>

        {{-- User Info --}}
        <div class="p-4 border-b border-yellow-100 bg-yellow-50/60">
            <div class="flex items-center gap-3">
                <img src="{{ auth()->user()->avatar_url }}"
                     class="w-10 h-10 rounded-full object-cover border-2 border-yellow-300 shadow-sm">
                <div class="overflow-hidden">
                    <p class="font-bold text-gray-800 text-sm truncate">{{ auth()->user()->full_name }}</p>
                    <span class="text-xs px-2 py-0.5 rounded-full font-semibold
                        {{ auth()->user()->isDoctor()
                            ? 'bg-yellow-200 text-yellow-800'
                            : 'bg-amber-100 text-amber-700' }}">
                        {{ auth()->user()->isDoctor() ? '👨‍⚕️ Médecin' : '🧑 Patient' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 p-3 space-y-1">
            @if(auth()->user()->isDoctor())

                <a href="{{ route('doctor.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 font-medium
                   {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie w-5 text-center text-yellow-500"></i>
                    Tableau de bord
                </a>

                <a href="{{ route('doctor.appointments') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 font-medium
                   {{ request()->routeIs('doctor.appointments') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check w-5 text-center text-yellow-500"></i>
                    Rendez-vous
                    @php
                        $pendingCount = \App\Models\Appointment::where('doctor_id', auth()->id())
                            ->where('status','pending')->count();
                    @endphp
                    @if($pendingCount > 0)
                        <span class="ml-auto bg-yellow-400 text-gray-900 text-xs rounded-full px-2 py-0.5 font-bold">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('messages.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 font-medium
                   {{ request()->routeIs('messages.*') ? 'active' : '' }}">
                    <i class="fas fa-comments w-5 text-center text-yellow-500"></i>
                    Messagerie
                    @php $unread = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count(); @endphp
                    @if($unread > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5 font-bold">
                            {{ $unread }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('doctor.blocked-dates') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 font-medium
                   {{ request()->routeIs('doctor.blocked-dates') ? 'active' : '' }}">
                    <i class="fas fa-ban w-5 text-center text-yellow-500"></i>
                    Indisponibilités
                </a>

            @else

                <a href="{{ route('patient.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 font-medium
                   {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie w-5 text-center text-yellow-500"></i>
                    Tableau de bord
                </a>

                <a href="{{ route('patient.doctors') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 font-medium
                   {{ request()->routeIs('patient.doctors') ? 'active' : '' }}">
                    <i class="fas fa-user-md w-5 text-center text-yellow-500"></i>
                    Trouver un médecin
                </a>

                <a href="{{ route('patient.appointments') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 font-medium
                   {{ request()->routeIs('patient.appointments') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt w-5 text-center text-yellow-500"></i>
                    Mes rendez-vous
                </a>

                <a href="{{ route('messages.index') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 font-medium
                   {{ request()->routeIs('messages.*') ? 'active' : '' }}">
                    <i class="fas fa-comments w-5 text-center text-yellow-500"></i>
                    Messagerie
                </a>

                <a href="{{ route('patient.symptom-checker') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 font-medium
                   {{ request()->routeIs('patient.symptom-checker') ? 'active' : '' }}">
                    <i class="fas fa-robot w-5 text-center text-yellow-500"></i>
                    Assistant IA
                    <span class="ml-auto text-xs bg-gradient-to-r from-yellow-400 to-amber-500
                                 text-gray-900 px-2 py-0.5 rounded-full font-black">NEW</span>
                </a>

            @endif

            <div class="border-t border-yellow-100 pt-2 mt-2">
                <a href="{{ route('profile.edit') }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 font-medium
                   {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user-cog w-5 text-center text-yellow-500"></i>
                    Mon profil
                </a>
            </div>
        </nav>

        {{-- Logout --}}
        <div class="p-4 border-t border-yellow-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-500
                               hover:bg-red-50 font-semibold transition">
                    <i class="fas fa-sign-out-alt w-5 text-center"></i>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    {{-- ═══════════════ MAIN CONTENT ═══════════════ --}}
    <main class="flex-1 overflow-y-auto">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-yellow-100 px-8 py-4 flex items-center justify-between sticky top-0 z-10 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-1 h-7 gradient-bg rounded-full"></div>
                <h1 class="text-xl font-black text-gray-800">@yield('page-title', 'Tableau de bord')</h1>
            </div>
            <div class="flex items-center gap-3">
                <div class="px-3 py-1.5 bg-yellow-50 border border-yellow-200 rounded-xl text-sm text-yellow-800 font-semibold">
                    <i class="fas fa-calendar mr-2 text-yellow-500"></i>{{ now()->format('d/m/Y') }}
                </div>
                <img src="{{ auth()->user()->avatar_url }}"
                     class="w-9 h-9 rounded-full object-cover border-2 border-yellow-300 shadow-sm">
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="px-8 pt-4">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show"
                     x-init="setTimeout(() => show = false, 5000)"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="flex items-center gap-3 bg-yellow-50 border border-yellow-300
                            text-yellow-900 px-4 py-3 rounded-2xl mb-4 shadow-sm">
                    <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-gray-900 text-sm"></i>
                    </div>
                    <span class="font-semibold text-sm">{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-yellow-600 hover:text-yellow-800 transition">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl mb-4">
                    <div class="flex items-center gap-2 mb-1">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                        <span class="font-bold text-sm">Erreur(s) détectée(s)</span>
                    </div>
                    <ul class="list-disc list-inside text-sm space-y-0.5 ml-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="px-8 py-6">
            @yield('content')
        </div>
    </main>
</div>

@else
    @yield('content')
@endauth

@stack('scripts')
</body>
</html>