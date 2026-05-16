@extends('layouts.app')

@section('title', 'Mes Rendez-vous')
@section('page-title', 'Mes rendez-vous')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    @foreach(['Médecin', 'Date', 'Motif', 'Frais', 'Statut', 'Actions'] as $h)
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($appointments as $apt)
                <tr class="hover:bg-gray-50 transition" x-data="{ review: false }">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $apt->doctor->avatar_url }}" class="w-10 h-10 rounded-xl object-cover border">
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">Dr. {{ $apt->doctor->full_name }}</p>
                                <p class="text-xs text-gray-400">{{ $apt->doctor->specialization }}</p>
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
                        @if($apt->notes)
                        <p class="text-xs text-gray-400 mt-1 italic">{{ Str::limit($apt->notes, 40) }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col gap-2">
                            @if(in_array($apt->status, ['pending', 'accepted']))
                            <form method="POST" action="{{ route('patient.appointments.cancel', $apt) }}">
                                @csrf @method('PATCH')
                                <button onclick="return confirm('Annuler ce rendez-vous ?')"
                                        class="px-3 py-1.5 bg-red-500 text-white rounded-lg text-xs font-semibold hover:bg-red-600 transition">
                                    <i class="fas fa-times mr-1"></i>Annuler
                                </button>
                            </form>
                            @endif

                            @if($apt->isCompleted() && !$apt->review()->exists())
                            <button @click="review = !review"
                                    class="px-3 py-1.5 bg-yellow-400 text-white rounded-lg text-xs font-semibold hover:bg-yellow-500 transition">
                                <i class="fas fa-star mr-1"></i>Laisser un avis
                            </button>

                            <div x-show="review" x-transition>
                                <form method="POST" action="{{ route('patient.review.store', $apt) }}" class="mt-2 p-3 bg-yellow-50 rounded-xl border border-yellow-100">
                                    @csrf
                                    <div class="flex gap-1 mb-2" x-data="{ rating: 0 }">
                                        @for($i = 1; $i <= 5; $i++)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="rating" value="{{ $i }}" class="sr-only" required>
                                            <i class="fas fa-star text-xl text-gray-200 hover:text-yellow-400 transition"
                                               @click="rating = {{ $i }}"
                                               :class="rating >= {{ $i }} ? 'text-yellow-400' : 'text-gray-200'"></i>
                                        </label>
                                        @endfor
                                    </div>
                                    <textarea name="comment" rows="2" placeholder="Votre commentaire..."
                                              class="w-full px-3 py-2 border rounded-lg text-xs mb-2 outline-none focus:ring-2 focus:ring-yellow-400"></textarea>
                                    <button class="w-full py-1.5 bg-yellow-500 text-white rounded-lg text-xs font-semibold hover:bg-yellow-600 transition">
                                        Publier l'avis
                                    </button>
                                </form>
                            </div>
                            @elseif($apt->isCompleted() && $apt->review()->exists())
                            <span class="text-xs text-green-600"><i class="fas fa-check-circle mr-1"></i>Avis publié</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                        <i class="fas fa-calendar-times text-5xl mb-4"></i>
                        <p>Aucun rendez-vous</p>
                        <a href="{{ route('patient.doctors') }}" class="mt-3 inline-block gradient-bg text-white px-5 py-2 rounded-xl text-sm font-semibold">
                            Prendre un RDV
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">{{ $appointments->links() }}</div>
</div>
@endsection