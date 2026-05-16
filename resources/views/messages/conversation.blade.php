@extends('layouts.app')

@section('title', 'Conversation')
@section('page-title', 'Conversation avec '.$user->full_name)

@section('content')
<div class="bg-white rounded-2xl shadow-sm border flex flex-col h-[70vh]">
    {{-- Header --}}
    <div class="p-4 border-b flex items-center gap-3 bg-gray-50 rounded-t-2xl">
        <a href="{{ route('messages.index') }}" class="text-gray-400 hover:text-gray-600 mr-1">
            <i class="fas fa-arrow-left"></i>
        </a>
        <img src="{{ $user->avatar_url }}" class="w-10 h-10 rounded-xl object-cover border-2 border-sky-200">
        <div>
            <p class="font-semibold text-gray-800">{{ $user->isDoctor() ? 'Dr. ' : '' }}{{ $user->full_name }}</p>
            <p class="text-xs text-gray-400">{{ $user->isDoctor() ? $user->specialization : 'Patient' }}</p>
        </div>
    </div>

    {{-- Messages --}}
    <div class="flex-1 overflow-y-auto p-6 space-y-4" id="chatBox">
        @forelse($messages as $msg)
        @php $isMine = $msg->sender_id === auth()->id(); @endphp
        <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
            @if(!$isMine)
            <img src="{{ $msg->sender->avatar_url }}" class="w-8 h-8 rounded-full object-cover mr-2 self-end">
            @endif
            <div class="max-w-xs lg:max-w-md">
                <div class="px-4 py-3 rounded-2xl text-sm shadow-sm
                    {{ $isMine ? 'gradient-bg text-white rounded-br-none' : 'bg-gray-100 text-gray-800 rounded-bl-none' }}">
                    {{ $msg->body }}
                </div>
                <p class="text-xs text-gray-400 mt-1 {{ $isMine ? 'text-right' : '' }}">
                    {{ $msg->created_at->format('d/m H:i') }}
                </p>
            </div>
        </div>
        @empty
        <div class="text-center text-gray-400 py-8">
            <i class="fas fa-comment-dots text-5xl mb-3"></i>
            <p>Démarrez la conversation !</p>
        </div>
        @endforelse
    </div>

    {{-- Input --}}
    <div class="p-4 border-t bg-gray-50 rounded-b-2xl">
        <form method="POST" action="{{ route('messages.send', $user) }}" class="flex gap-3">
            @csrf
            <input type="text" name="body" placeholder="Écrire un message..." required
                   class="flex-1 px-5 py-3 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-sky-400 outline-none text-sm">
            <button type="submit" class="gradient-bg text-white px-6 py-3 rounded-2xl font-semibold hover:opacity-90 transition shadow">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const chatBox = document.getElementById('chatBox');
    chatBox.scrollTop = chatBox.scrollHeight;
</script>
@endpush
@endsection