@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="text-center">
        <div class="w-24 h-24 bg-red-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-shield-alt text-red-500 text-4xl"></i>
        </div>
        <h1 class="text-6xl font-bold text-gray-800 mb-2">403</h1>
        <p class="text-xl text-gray-500 mb-6">Accès non autorisé</p>
        <a href="{{ url()->previous() }}" class="gradient-bg text-white px-6 py-3 rounded-xl font-semibold hover:opacity-90 transition">
            <i class="fas fa-arrow-left mr-2"></i>Retour
        </a>
    </div>
</div>
@endsection