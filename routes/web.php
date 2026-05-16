<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ═══════════════ PAGE D'ACCUEIL ═══════════════
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isDoctor()
            ? redirect()->route('doctor.dashboard')
            : redirect()->route('patient.dashboard');
    }
    return redirect()->route('login');
});

// ═══════════════ AUTH ═══════════════
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ═══════════════ PROFIL (commun) ═══════════════
Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');
});

// ═══════════════ MESSAGERIE (commun) ═══════════════
Route::middleware('auth')->prefix('messages')->name('messages.')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::get('/{user}', [MessageController::class, 'conversation'])->name('conversation');
    Route::post('/{user}/send', [MessageController::class, 'send'])->name('send');
});

// ═══════════════ IA SYMPTOM CHAT (dans web.php pour éviter les problèmes CSRF/auth) ═══════════════
Route::middleware('auth')->post('/symptom-chat', function (Request $request) {
    $request->validate(['messages' => 'required|array']);

    $lastUserMsg = strtolower(
        collect($request->messages)->where('role', 'user')->last()['content'] ?? ''
    );

    $reply = match(true) {

        str_contains($lastUserMsg, 'coeur')
        || str_contains($lastUserMsg, 'palpitation')
        || str_contains($lastUserMsg, 'poitrine')
        || str_contains($lastUserMsg, 'cardiaque')
        || str_contains($lastUserMsg, 'cardio')
            => "Ces symptômes peuvent être liés au cœur. Je vous recommande de consulter un **Cardiologue** dès que possible. Avez-vous aussi des essoufflements ou des vertiges ?",

        str_contains($lastUserMsg, 'peau')
        || str_contains($lastUserMsg, 'bouton')
        || str_contains($lastUserMsg, 'rougeur')
        || str_contains($lastUserMsg, 'démangeaison')
        || str_contains($lastUserMsg, 'acné')
        || str_contains($lastUserMsg, 'tache')
            => "Ces symptômes cutanés nécessitent l'avis d'un **Dermatologue**. Depuis combien de temps avez-vous ces symptômes ? Y a-t-il eu un changement dans vos produits ou votre alimentation ?",

        str_contains($lastUserMsg, 'tête')
        || str_contains($lastUserMsg, 'tete')
        || str_contains($lastUserMsg, 'migraine')
        || str_contains($lastUserMsg, 'mal a la tête')
        || str_contains($lastUserMsg, 'mal à la tête')
        || str_contains($lastUserMsg, 'crâne')
        || str_contains($lastUserMsg, 'crane')
            => "Les maux de tête répétés peuvent avoir plusieurs causes. Un **Neurologue** pourra faire un bilan complet. Ces douleurs sont-elles pulsatiles ou constantes ? Depuis quand ?",

        str_contains($lastUserMsg, 'yeux')
        || str_contains($lastUserMsg, 'vision')
        || str_contains($lastUserMsg, 'vue')
        || str_contains($lastUserMsg, 'oeil')
        || str_contains($lastUserMsg, 'œil')
        || str_contains($lastUserMsg, 'lunette')
            => "Pour tout problème de vision, un **Ophtalmologue** est le spécialiste adapté. La baisse de vision est-elle progressive ou soudaine ?",

        str_contains($lastUserMsg, 'enfant')
        || str_contains($lastUserMsg, 'bébé')
        || str_contains($lastUserMsg, 'bebe')
        || str_contains($lastUserMsg, 'nourrisson')
        || str_contains($lastUserMsg, 'fils')
        || str_contains($lastUserMsg, 'fille')
            => "Pour la santé des enfants, un **Pédiatre** est le médecin idéal. Quel âge a l'enfant et quels sont ses symptômes exactement ?",

        str_contains($lastUserMsg, 'ventre')
        || str_contains($lastUserMsg, 'estomac')
        || str_contains($lastUserMsg, 'digestion')
        || str_contains($lastUserMsg, 'diarrhée')
        || str_contains($lastUserMsg, 'diarrhee')
        || str_contains($lastUserMsg, 'nausée')
        || str_contains($lastUserMsg, 'nausee')
        || str_contains($lastUserMsg, 'vomis')
        || str_contains($lastUserMsg, 'vomissement')
            => "Ces troubles digestifs peuvent nécessiter une consultation en **Gastroentérologie**. Les douleurs apparaissent-elles après les repas ou de façon constante ?",

        str_contains($lastUserMsg, 'dos')
        || str_contains($lastUserMsg, 'genou')
        || str_contains($lastUserMsg, 'articulation')
        || str_contains($lastUserMsg, 'colonne')
        || str_contains($lastUserMsg, 'hanche')
        || str_contains($lastUserMsg, 'fracture')
        || str_contains($lastUserMsg, 'entorse')
            => "Ces douleurs articulaires ou osseuses relèvent d'un **Orthopédiste**. La douleur est-elle apparue suite à un traumatisme ou progressivement ?",

        str_contains($lastUserMsg, 'fièvre')
        || str_contains($lastUserMsg, 'fievre')
        || str_contains($lastUserMsg, 'température')
        || str_contains($lastUserMsg, 'temperature')
        || str_contains($lastUserMsg, 'frisson')
        || str_contains($lastUserMsg, 'transpiration')
            => "La fièvre peut avoir plusieurs origines infectieuses. Un médecin en **Médecine Générale** pourra établir un diagnostic rapidement. La fièvre est à combien de degrés ?",

        str_contains($lastUserMsg, 'stress')
        || str_contains($lastUserMsg, 'anxiété')
        || str_contains($lastUserMsg, 'anxiete')
        || str_contains($lastUserMsg, 'dépression')
        || str_contains($lastUserMsg, 'depression')
        || str_contains($lastUserMsg, 'insomnie')
        || str_contains($lastUserMsg, 'sommeil')
        || str_contains($lastUserMsg, 'fatigue mentale')
            => "Ces symptômes psychologiques méritent attention. Un **Psychiatre** ou **Psychologue** pourra vous accompagner efficacement. Depuis quand ressentez-vous cela ?",

        str_contains($lastUserMsg, 'gorge')
        || str_contains($lastUserMsg, 'oreille')
        || str_contains($lastUserMsg, 'nez')
        || str_contains($lastUserMsg, 'rhume')
        || str_contains($lastUserMsg, 'toux')
        || str_contains($lastUserMsg, 'sinusite')
        || str_contains($lastUserMsg, 'enrhumé')
        || str_contains($lastUserMsg, 'enrhume')
            => "Ces symptômes ORL nécessitent une consultation chez un **ORL (Oto-Rhino-Laryngologiste)**. Avez-vous aussi de la fièvre ou des douleurs intenses ?",

        str_contains($lastUserMsg, 'diabète')
        || str_contains($lastUserMsg, 'diabete')
        || str_contains($lastUserMsg, 'thyroïde')
        || str_contains($lastUserMsg, 'thyroide')
        || str_contains($lastUserMsg, 'hormone')
        || str_contains($lastUserMsg, 'glycémie')
        || str_contains($lastUserMsg, 'glycemie')
            => "Ces symptômes peuvent être liés au système hormonal. Un **Endocrinologue** est le spécialiste adapté. Avez-vous des antécédents familiaux ?",

        str_contains($lastUserMsg, 'urine')
        || str_contains($lastUserMsg, 'rein')
        || str_contains($lastUserMsg, 'prostate')
        || str_contains($lastUserMsg, 'vessie')
        || str_contains($lastUserMsg, 'brûlure urinaire')
            => "Ces symptômes urinaires nécessitent une consultation en **Urologie**. La gêne est-elle récente ou ancienne ?",

        str_contains($lastUserMsg, 'règles')
        || str_contains($lastUserMsg, 'regles')
        || str_contains($lastUserMsg, 'grossesse')
        || str_contains($lastUserMsg, 'enceinte')
        || str_contains($lastUserMsg, 'gynéco')
        || str_contains($lastUserMsg, 'gyneco')
            => "Ces symptômes relèvent d'une consultation en **Gynécologie**. Je vous recommande de prendre rendez-vous rapidement avec un gynécologue.",

        str_contains($lastUserMsg, 'bonjour')
        || str_contains($lastUserMsg, 'salut')
        || str_contains($lastUserMsg, 'bonsoir')
        || str_contains($lastUserMsg, 'hello')
        || str_contains($lastUserMsg, 'bonne journée')
        || str_contains($lastUserMsg, 'salam')
            => "Bonjour ! 😊 Je suis votre assistant santé MediConnect. Décrivez-moi vos symptômes et j'essaierai de vous orienter vers le bon spécialiste. Où avez-vous mal ?",

        str_contains($lastUserMsg, 'merci')
        || str_contains($lastUserMsg, 'super')
        || str_contains($lastUserMsg, 'parfait')
        || str_contains($lastUserMsg, 'ok')
        || str_contains($lastUserMsg, 'bien')
            => "De rien ! 😊 N'hésitez pas à prendre rendez-vous avec un spécialiste sur MediConnect. Prenez bien soin de vous ! 🌟",

        str_contains($lastUserMsg, 'fatigue')
        || str_contains($lastUserMsg, 'épuisé')
        || str_contains($lastUserMsg, 'epuise')
        || str_contains($lastUserMsg, 'fatigué')
        || str_contains($lastUserMsg, 'faible')
            => "La fatigue persistante peut avoir de nombreuses causes (anémie, thyroïde, infection...). Un médecin en **Médecine Générale** est le meilleur point de départ. Depuis combien de temps êtes-vous fatigué ?",

        default
            => "Je comprends votre préoccupation. Pour mieux vous orienter, pouvez-vous me préciser : **où avez-vous mal exactement** et **depuis combien de temps** ? Plus vous me donnez de détails, mieux je pourrai vous conseiller. 😊",
    };

    return response()->json(['reply' => $reply]);
})->name('symptom.chat');

// ═══════════════ MÉDECIN ═══════════════
Route::middleware(['auth', 'role:doctor'])
    ->prefix('doctor')
    ->name('doctor.')
    ->group(function () {
        Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
        Route::get('/appointments', [DoctorController::class, 'appointments'])->name('appointments');
        Route::patch('/appointments/{appointment}', [DoctorController::class, 'updateAppointment'])->name('appointments.update');
        Route::get('/blocked-dates', [DoctorController::class, 'blockedDates'])->name('blocked-dates');
        Route::post('/blocked-dates', [DoctorController::class, 'storeBlockedDate'])->name('blocked-dates.store');
        Route::delete('/blocked-dates/{blockedDate}', [DoctorController::class, 'deleteBlockedDate'])->name('blocked-dates.destroy');
    });

// ═══════════════ PATIENT ═══════════════
Route::middleware(['auth', 'role:patient'])
    ->prefix('patient')
    ->name('patient.')
    ->group(function () {
        Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');
        Route::get('/doctors', [PatientController::class, 'doctors'])->name('doctors');
        Route::get('/doctors/{doctor}', [PatientController::class, 'doctorProfile'])->name('doctor-profile');
        Route::post('/doctors/{doctor}/book', [PatientController::class, 'bookAppointment'])->name('book');
        Route::get('/appointments', [PatientController::class, 'appointments'])->name('appointments');
        Route::patch('/appointments/{appointment}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');
        Route::post('/appointments/{appointment}/review', [PatientController::class, 'storeReview'])->name('review.store');
        Route::get('/symptom-checker', function () {
            return view('patient.symptom-checker');
        })->name('symptom-checker');
    });