@extends('layouts.app')

@section('title', 'Mes Rendez-vous')
@section('page-title', 'Gestion des rendez-vous')

@section('content')
{{-- Filtres --}}
<div class="bg-white rounded-2xl shadow-sm border p-5 mb-6">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Statut</label>
            <select name="status" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none text-sm">
                <option value="">Tous</option>
                @foreach(['pending' => 'En attente', 'accepted' => 'Accepté', 'completed' => 'Terminé', 'rejected' => 'Refusé', 'cancelled' => 'Annulé'] as $val => $label)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Date</label>
            <input type="date" name="date" value="{{ request('date') }}"
                   class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-sky-400 outline-none text-sm">
        </div>
        <button type="submit" class="gradient-bg text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition">
            <i class="fas fa-filter mr-2"></i>Filtrer
        </button>
        <a href="{{ route('doctor.appointments') }}" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-600 hover:bg-gray-50 transition">
            Réinitialiser
        </a>
    </form>
</div>

{{-- Liste --}}
<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    @foreach(['Patient', 'Date', 'Motif', 'Frais', 'Statut', 'Actions'] as $h)
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($appointments as $apt)
                <tr class="hover:bg-gray-50 transition" x-data="{ open: false }">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $apt->patient->avatar_url }}" class="w-10 h-10 rounded-full object-cover border">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $apt->patient->full_name }}</p>
                                <p class="text-xs text-gray-400">{{ $apt->patient->phone }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-medium text-gray-800">{{ $apt->appointment_date->format('d/m/Y') }}</p>
                        <p class="text-xs text-gray-400">{{ $apt->appointment_date->format('H:i') }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">{{ $apt->reason ?? '—' }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $apt->fee ? $apt->fee.' MAD' : '—' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($apt->status === 'pending')   bg-yellow-100 text-yellow-700
                            @elseif($apt->status === 'accepted') bg-blue-100 text-blue-700
                            @elseif($apt->status === 'completed') bg-green-100 text-green-700
                            @elseif($apt->status === 'rejected') bg-red-100 text-red-700
                            @else bg-gray-100 text-gray-600 @endif">
                            {{ ucfirst($apt->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            @if($apt->isPending())
                            <form method="POST" action="{{ route('doctor.appointments.update', $apt) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="accepted">
                                <button class="px-3 py-1.5 bg-blue-500 text-white rounded-lg text-xs font-semibold hover:bg-blue-600 transition">
                                    <i class="fas fa-check mr-1"></i>Accepter
                                </button>
                            </form>
                            <form method="POST" action="{{ route('doctor.appointments.update', $apt) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button class="px-3 py-1.5 bg-red-500 text-white rounded-lg text-xs font-semibold hover:bg-red-600 transition">
                                    <i class="fas fa-times mr-1"></i>Refuser
                                </button>
                            </form>
                            @elseif($apt->isAccepted())
                            <button @click="open = !open"
                                    class="px-3 py-1.5 bg-green-500 text-white rounded-lg text-xs font-semibold hover:bg-green-600 transition">
                                <i class="fas fa-flag-checkered mr-1"></i>Terminer
                            </button>
                            @endif

                            @if($apt->notes)
                            <button @click="open = !open" class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-lg text-xs hover:bg-gray-200 transition">
                                <i class="fas fa-notes-medical"></i>
                            </button>
                            @endif
                        </div>

                        {{-- Panel notes --}}
                        <div x-show="open" x-transition class="mt-3">
                            <form method="POST" action="{{ route('doctor.appointments.update', $apt) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <textarea name="notes" rows="2" placeholder="Notes de consultation..."
                                          class="w-full px-3 py-2 border rounded-lg text-xs mb-2 focus:ring-2 focus:ring-green-400 outline-none">{{ $apt->notes }}</textarea>
                                <button class="px-4 py-1.5 bg-green-500 text-white rounded-lg text-xs font-semibold hover:bg-green-600 transition w-full">
                                    Confirmer termination
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                        <i class="fas fa-calendar-times text-5xl mb-4"></i>
                        <p>Aucun rendez-vous trouvé</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">{{ $appointments->withQueryString()->links() }}</div>
</div>
@endsection