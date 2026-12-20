<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Zadej e-mail.',
            'email.email' => 'E-mail nemá správný tvar.',
            'password.required' => 'Zadej heslo.',
        ]);

        // najde uzivatele podle emailu a overi heslo
        if (! Auth::attempt($validated)) {
            return back()
                ->withErrors(['email' => 'Špatný e-mail nebo heslo.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return $this->redirectAfterLogin();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required' => 'Zadej jméno.',
            'email.required' => 'Zadej e-mail.',
            'email.email' => 'E-mail nemá správný tvar.',
            'email.unique' => 'Tento e-mail už je zaregistrovaný.',
            'password.required' => 'Zadej heslo.',
            'password.min' => 'Heslo musí mít aspoň 8 znaků.',
            'password.confirmed' => 'Hesla se neshodují.',
        ]);

        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectAfterLogin();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // kdo ma rozdelanou sestavu, vrati se k ni
    private function redirectAfterLogin()
    {
        if (count(session('build', [])) > 0) {
            return redirect()->route('builds.index')->with('message', 'Jsi přihlášený, teď můžeš sestavu uložit.');
        }

        return redirect()->route('builds.mine');
    }
}
