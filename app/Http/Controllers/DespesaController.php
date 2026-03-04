<?php

namespace App\Http\Controllers;

use App\Models\Despesa;
use App\Services\CambioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DespesaController extends Controller
{
    public const MOEDAS_SUPORTADAS = ['USD', 'EUR', 'GBP', 'CHF', 'JPY', 'CAD', 'AUD'];

    public function __construct(
        private CambioService $cambioService
    ) {
    }

    public function index(): View
    {
        $despesas = auth()->user()
            ->despesas()
            ->orderByDesc('created_at')
            ->get();

        return view('conversao', [
            'despesas' => $despesas,
            'moedas' => self::MOEDAS_SUPORTADAS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'valor_original' => ['required', 'numeric', 'min:0.0001'],
            'moeda_original' => ['required', 'string', 'size:3', 'in:' . implode(',', self::MOEDAS_SUPORTADAS)],
        ], [
            'valor_original.required' => 'Informe o valor da despesa.',
            'valor_original.min' => 'O valor deve ser maior que zero.',
            'moeda_original.in' => 'Moeda não suportada.',
        ]);

        $valorOriginal = (string) $validated['valor_original'];
        $moedaOriginal = strtoupper($validated['moeda_original']);
        $cotacao = $this->cambioService->obterCotacaoParaBrl($moedaOriginal);

        if ($cotacao !== null) {
            $valorReal = bcmul($valorOriginal, (string) $cotacao, 4);
            Despesa::create([
                'user_id' => auth()->id(),
                'valor_original' => $valorOriginal,
                'moeda_original' => $moedaOriginal,
                'cotacao' => $cotacao,
                'valor_real' => $valorReal,
                'status' => Despesa::STATUS_CONVERTIDA,
            ]);

            return redirect()->route('conversao')->with('success', 'Despesa registrada e convertida para BRL com sucesso.');
        }

        Despesa::create([
            'user_id' => auth()->id(),
            'valor_original' => $valorOriginal,
            'moeda_original' => $moedaOriginal,
            'cotacao' => null,
            'valor_real' => null,
            'status' => Despesa::STATUS_PENDENTE,
        ]);

        return redirect()->route('conversao')->with('warning', 'Despesa registrada; a conversão ficará pendente devido a falha temporária na API de câmbio.');
    }
}
