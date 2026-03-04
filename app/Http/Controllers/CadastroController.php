<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Rules\CpfValido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CadastroController extends Controller
{
    public function showForm(): View
    {
        return view('login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'cep' => preg_replace('/\D/', '', (string) $request->cep),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'cpf' => ['required', 'string', new CpfValido, 'unique:users,cpf'],
            'cep' => ['required', 'string', 'size:8', 'regex:/^\d{8}$/'],
            'rua' => ['required', 'string', 'max:255'],
            'bairro' => ['required', 'string', 'max:255'],
            'cidade' => ['required', 'string', 'max:255'],
            'estado' => ['required', 'string', 'size:2'],
        ], [
            'cpf.unique' => 'Este CPF já está cadastrado no sistema.',
            'cep.size' => 'O CEP deve ter exatamente 8 dígitos.',
            'cep.regex' => 'O CEP deve conter apenas números.',
        ]);


        $cpfApenasDigitos = preg_replace('/\D/', '', $validated['cpf']);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'cpf' => $cpfApenasDigitos,
            'cep' => $validated['cep'],
            'rua' => $validated['rua'],
            'bairro' => $validated['bairro'],
            'cidade' => $validated['cidade'],
            'estado' => strtoupper($validated['estado']),
        ]);

        Auth::login($user);

        return redirect()->route('conversao');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cpf' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'cpf.required' => 'Informe o CPF.',
            'password.required' => 'Informe a senha.',
        ]);

        $cpfApenasDigitos = preg_replace('/\D/', '', $validated['cpf']);
        if (strlen($cpfApenasDigitos) !== 11) {
            return back()->withErrors(['cpf' => 'CPF inválido.'])->withInput($request->only('cpf'));
        }

        $user = User::where('cpf', $cpfApenasDigitos)->first();
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['cpf' => 'CPF ou senha incorretos.'])->withInput($request->only('cpf'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('conversao'));
    }
}
