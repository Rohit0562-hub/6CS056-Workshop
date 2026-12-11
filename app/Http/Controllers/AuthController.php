<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {

        $user = User::create($request->validate($this->rules(), [
            'name.regex' => 'Name may contain letters and spaces only.',
            'password.regex' => 'Password must contain at least one special character.',
        ]));

        return redirect()->route('login')->with('success', "User {$user->name} registered successfully");
    }

    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => ['required', 'string', 'min:8', 'regex:/[^A-Za-z0-9\s]/'],
        ]);

        if (Auth::attempt($credentials)) {
            
            $request->session()->regenerate();

            return redirect()->route('courses.index')->with('success', "Logged in successfully");
        }

        
        return back()->withErrors([
            'email' => 'Invalid email or password',
        ])->onlyInput('email');

    }

    public function logout(Request $request) {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', "Logged out successfully");
    }

    private function rules(): array {
        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z]+(?: +[A-Za-z]+)*$/'],
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'string', 'min:8', 'regex:/[^A-Za-z0-9\s]/', 'confirmed'],
        ];
    }
}
