@extends('layouts.app')

@section('title', 'Messagerie')
@section('page-title', 'Messagerie')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
    @forelse($interlocutors as $person)
    @php
        $userId = auth()->id();
        $lastMsg = \App\Models\Message::where(function($q) use ($userId, $person) {
            $q->where('sender_id', $userId)->where('receiver_id', $person->id);
        })->orWhere(function($q) use ($userId, $person) {
            $q->where('sender_id', $person->id)->where('receiver_id', $userId);
        })->latest()->first();
        $unread = \App\Models\Message::where('sender_id', $person->id)->where('receiver_id', $userId)->where('is_read', false)->count();
    @endphp
    <a href="{{ route('messages.conversation', $person) }}"
       class="flex items-center gap-4 p-5 hover:bg-sky-50 border-b transition {{ $unread ? 'bg-sky-50/50' : '' }}">
        <div class="relative">
            <img src="{{ $person->avatar_url }}" class="w-14 h-14 rounded-2xl object-cover border-2 {{ $unread ? 'border-sky-400' : 'border-gray-200' }}">
            @if($unread)
            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">{{ $unread }}</span>
            @endif
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between">
                <p class="font-semibold text-gray-800 {{ $unread ? 'font-bold' : '' }}">
                    {{ $person->isDoctor() ? 'Dr. ' : '' }}{{ $person->full_name }}
                </p>
                @if($lastMsg)
                <span class="text-xs text-gray-400">{{ $lastMsg->created_at->diffForHumans() }}</span>
                @endif
            </div>
            <p class="text-xs text-gray-500 mt-0.5">{{ $person->isDoctor() ? $person->specialization : 'Patient' }}</p>
            @if($lastMsg)
            <p class="text-sm text-gray-500 truncate mt-1 {{ $unread ? 'font-semibold text-gray-700' : '' }}">
                {{ $lastMsg->sender_id === $userId ? 'Vous : ' : '' }}{{ Str::limit($lastMsg->body, 50) }}
            </p>
            @endif
        </div>
        <i class="fas fa-chevron-right text-gray-300"></i>
    </a>
    @empty
    <div class="text-center py-20 text-gray-400">
        <i class="fas fa-comments text-6xl mb-4"></i>
        <p>Aucune conversation</p>
        @if(auth()->user()->isPatient())
        <a href="{{ route('patient.doctors') }}" class="mt-3 inline-block gradient-bg text-white px-5 py-2 rounded-xl text-sm font-semibold">
            Contacter un médecin
        </a>
        @endif
    </div>
    @endforelse
</div>
@endsection