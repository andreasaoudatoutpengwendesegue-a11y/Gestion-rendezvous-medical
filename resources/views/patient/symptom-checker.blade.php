@extends('layouts.app')

@section('title', 'Assistant Symptômes IA')
@section('page-title', 'Assistant pré-consultation IA')

@section('content')
<div class="max-w-3xl mx-auto" x-data="symptomChecker()">

    {{-- Header IA --}}
    <div class="bg-white rounded-2xl shadow-sm border border-yellow-100 p-6 mb-6">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-12 h-12 gradient-bg rounded-xl flex items-center justify-center shadow-md">
                <i class="fas fa-robot text-gray-900 text-xl"></i>
            </div>
            <div>
                <h2 class="font-black text-gray-800 text-lg">Assistant IA MediConnect</h2>
                <p class="text-xs text-gray-400">Décrivez vos symptômes — je vous aide à choisir le bon spécialiste</p>
            </div>
            <span class="ml-auto px-3 py-1.5 bg-green-100 text-green-700 text-xs rounded-full font-bold flex items-center gap-1.5">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse inline-block"></span>
                En ligne
            </span>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800 flex items-center gap-2">
            <i class="fas fa-exclamation-triangle text-amber-500 flex-shrink-0"></i>
            <span>Cet outil est <strong>indicatif</strong> et ne remplace pas un avis médical professionnel.</span>
        </div>
    </div>

    {{-- Zone de chat --}}
    <div class="bg-white rounded-2xl shadow-sm border border-yellow-100 overflow-hidden flex flex-col"
         style="height: 62vh">

        {{-- Messages --}}
        <div class="flex-1 overflow-y-auto p-6 space-y-4" id="chatMessages">

            <template x-for="msg in messages" :key="msg.id">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start items-end gap-2'">

                    {{-- Avatar IA --}}
                    <template x-if="msg.role === 'assistant'">
                        <div class="w-8 h-8 gradient-bg rounded-full flex items-center justify-center flex-shrink-0 shadow">
                            <i class="fas fa-robot text-gray-900 text-xs"></i>
                        </div>
                    </template>

                    {{-- Bulle message --}}
                    <div :class="msg.role === 'user'
                                ? 'max-w-sm gradient-bg text-gray-900 rounded-2xl rounded-br-none px-4 py-3 text-sm shadow font-medium'
                                : 'max-w-md bg-gray-100 text-gray-800 rounded-2xl rounded-bl-none px-4 py-3 text-sm shadow'"
                         x-html="msg.content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>')">
                    </div>
                </div>
            </template>

            {{-- Animation chargement --}}
            <template x-if="loading">
                <div class="flex justify-start items-end gap-2">
                    <div class="w-8 h-8 gradient-bg rounded-full flex items-center justify-center flex-shrink-0 shadow">
                        <i class="fas fa-robot text-gray-900 text-xs"></i>
                    </div>
                    <div class="bg-gray-100 rounded-2xl rounded-bl-none px-5 py-4 shadow">
                        <div class="flex gap-1.5 items-center">
                            <div class="w-2 h-2 bg-yellow-400 rounded-full animate-bounce" style="animation-delay:0s"></div>
                            <div class="w-2 h-2 bg-yellow-400 rounded-full animate-bounce" style="animation-delay:.2s"></div>
                            <div class="w-2 h-2 bg-yellow-400 rounded-full animate-bounce" style="animation-delay:.4s"></div>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Input message --}}
        <div class="p-4 border-t border-yellow-100 bg-yellow-50/40">
            <form @submit.prevent="sendMessage" class="flex gap-3">
                <input
                    type="text"
                    x-model="userInput"
                    placeholder="Décrivez vos symptômes..."
                    :disabled="loading"
                    class="flex-1 px-5 py-3 border-2 border-gray-100 rounded-2xl bg-white
                           focus:border-yellow-400 outline-none text-sm font-medium
                           disabled:opacity-60 disabled:cursor-not-allowed transition"
                >
                <button
                    type="submit"
                    :disabled="loading || !userInput.trim()"
                    class="btn-primary px-6 py-3 rounded-2xl shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Bouton trouver médecin --}}
    <div x-show="showDoctorLink"
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="mt-5 p-5 bg-white border border-yellow-200 rounded-2xl flex items-center gap-4 shadow-sm">
        <div class="w-14 h-14 gradient-bg rounded-2xl flex items-center justify-center flex-shrink-0 shadow">
            <i class="fas fa-user-md text-gray-900 text-xl"></i>
        </div>
        <div class="flex-1">
            <p class="font-black text-gray-800">Prêt à consulter un spécialiste ?</p>
            <p class="text-sm text-gray-500 mt-0.5">Trouvez le médecin adapté à vos besoins sur MediConnect</p>
        </div>
        <a href="{{ route('patient.doctors') }}"
           class="btn-primary px-5 py-2.5 rounded-xl text-sm flex items-center gap-2 whitespace-nowrap">
            Trouver un médecin
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    {{-- Suggestions rapides --}}
    <div class="mt-4 bg-white rounded-2xl border border-yellow-100 p-4 shadow-sm">
        <p class="text-xs font-bold text-gray-500 mb-3 uppercase tracking-wider">
            <i class="fas fa-lightbulb text-yellow-500 mr-1"></i> Questions rapides
        </p>
        <div class="flex flex-wrap gap-2">
            @foreach([
                "J'ai mal à la tête",
                "J'ai de la fièvre",
                "J'ai mal au ventre",
                "J'ai des douleurs au dos",
                "J'ai des problèmes de vision",
                "Je me sens fatigué",
                "J'ai des démangeaisons",
                "J'ai du stress",
            ] as $suggestion)
            <button
                @click="userInput = '{{ $suggestion }}'; sendMessage()"
                class="px-3 py-1.5 bg-yellow-50 border border-yellow-200 text-yellow-800
                       rounded-xl text-xs font-semibold hover:bg-yellow-100 transition"
            >
                {{ $suggestion }}
            </button>
            @endforeach
        </div>
    </div>

</div>

@push('scripts')
<script>
function symptomChecker() {
    return {
        messages: [
            {
                id: 1,
                role: 'assistant',
                content: '👋 Bonjour ! Je suis l\'assistant IA de MediConnect.\n\nJe suis là pour vous aider à décrire vos symptômes et vous orienter vers le bon spécialiste médical.\n\nPouvez-vous me décrire ce que vous ressentez ?'
            }
        ],
        userInput: '',
        loading: false,
        showDoctorLink: false,
        msgCount: 1,

        async sendMessage() {
            const text = this.userInput.trim();
            if (!text || this.loading) return;

            this.messages.push({ id: ++this.msgCount, role: 'user', content: text });
            this.userInput = '';
            this.loading = true;
            this.$nextTick(() => this.scrollDown());

            try {
                const history = this.messages.slice(-10).map(m => ({
                    role: m.role,
                    content: m.content
                }));

                const res = await fetch('/symptom-chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ messages: history })
                });

                if (!res.ok) {
                    throw new Error('Erreur serveur : ' + res.status);
                }

                const data = await res.json();

                if (data.reply) {
                    this.messages.push({
                        id: ++this.msgCount,
                        role: 'assistant',
                        content: data.reply
                    });
                } else {
                    throw new Error('Réponse invalide');
                }

                // Afficher le bouton médecin après 2 échanges utilisateur
                if (this.messages.filter(m => m.role === 'user').length >= 2) {
                    this.showDoctorLink = true;
                }

            } catch (e) {
                console.error('Erreur IA:', e);
                this.messages.push({
                    id: ++this.msgCount,
                    role: 'assistant',
                    content: '⚠️ Une erreur s\'est produite. Vérifiez votre connexion et réessayez.'
                });
            }

            this.loading = false;
            this.$nextTick(() => this.scrollDown());
        },

        scrollDown() {
            const el = document.getElementById('chatMessages');
            if (el) el.scrollTop = el.scrollHeight;
        }
    }
}
</script>
@endpush
@endsection