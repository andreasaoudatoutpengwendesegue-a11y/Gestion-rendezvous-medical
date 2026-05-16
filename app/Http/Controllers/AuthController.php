<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $rules = [
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => 'required|email|unique:users',
            'password'    => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'role'        => 'required|in:doctor,patient',
            'phone'       => 'nullable|string|max:20',
            'avatar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        if ($request->role === 'doctor') {
            $rules['specialization']    = 'required|string|max:100';
            $rules['consultation_fee']  = 'required|numeric|min:0';
            $rules['biography']         = 'required|string|max:1000';
            $rules['city']              = 'required|string|max:100';
        }

        $validated = $request->validate($rules);
        $validated['password'] = Hash::make($validated['password']);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create($validated);
        Auth::login($user);

        return redirect()->route($user->isDoctor() ? 'doctor.dashboard' : 'patient.dashboard')
            ->with('success', 'Bienvenue sur SantéExpress !');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Compte désactivé.']);
            }

            return redirect()->route($user->isDoctor() ? 'doctor.dashboard' : 'patient.dashboard');
        }

        return back()->withErrors(['email' => 'Email ou mot de passe incorrect.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
