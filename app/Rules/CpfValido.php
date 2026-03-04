<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CpfValido implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        if (strlen($value) !== 11) {
            $fail('O CPF deve conter 11 dígitos.');

            return;
        }

        if (preg_match('/^(\d)\1{10}$/', $value)) {
            $fail('O CPF informado é inválido.');

            return;
        }

        $digito1 = $this->calcularDigitoVerificador($value, 9, 10);
        if ((int) $value[9] !== $digito1) {
            $fail('O CPF informado é inválido.');

            return;
        }

        $digito2 = $this->calcularDigitoVerificador($value, 10, 11);
        if ((int) $value[10] !== $digito2) {
            $fail('O CPF informado é inválido.');

            return;
        }
    }

    private function calcularDigitoVerificador(string $value, int $quantidadeDigitos, int $pesoInicial): int
    {
        $soma = 0;
        for ($i = 0; $i < $quantidadeDigitos; $i++) {
            $soma += (int) $value[$i] * ($pesoInicial - $i);
        }
        $resto = $soma % 11;

        return $resto < 2 ? 0 : 11 - $resto;
    }
}
