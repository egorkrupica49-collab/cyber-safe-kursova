<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'name.required' => 'Вкажіть ім’я.',
            'name.min' => 'Ім’я повинно містити щонайменше :min символи.',
            'email.required' => 'Вкажіть електронну адресу.',
            'email.email' => 'Електронна адреса має некоректний формат.',
            'email.unique' => 'Користувач з такою адресою вже зареєстрований.',
            'password.required' => 'Вкажіть пароль.',
            'password.confirmed' => 'Паролі не збігаються.',
            'password.min' => 'Пароль повинен містити щонайменше :min символів.',
            'password.letters' => 'Пароль повинен містити хоча б одну літеру.',
            'password.numbers' => 'Пароль повинен містити хоча б одну цифру.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('cabinet')->with('success', 'Обліковий запис створено.');
    }
}
