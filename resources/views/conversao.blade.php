@extends('layout')

@section('title', 'Registro de Despesas')

@section('content')
<div class="min-h-screen p-4 md:p-6">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-semibold text-gray-800 mb-6">Registro de despesas com conversão</h1>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session('warning'))
            <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded text-amber-800 text-sm">
                {{ session('warning') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-lg font-medium text-gray-800 mb-4">Nova despesa</h2>
            <form action="{{ route('despesas.store') }}" method="POST" class="flex flex-wrap items-end gap-4">
                @csrf
                <div class="flex-1 min-w-[120px]">
                    <label for="valor_original" class="block text-sm font-medium text-gray-700 mb-1">Valor</label>
                    <input type="number" name="valor_original" id="valor_original" value="{{ old('valor_original') }}"
                        step="0.01" min="0" placeholder="0,00" required
                        class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div class="w-32">
                    <label for="moeda_original" class="block text-sm font-medium text-gray-700 mb-1">Moeda</label>
                    <select name="moeda_original" id="moeda_original" required
                        class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach ($moedas as $moeda)
                            <option value="{{ $moeda }}" @selected(old('moeda_original') === $moeda)>{{ $moeda }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white font-medium rounded hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Registrar despesa
                </button>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <h2 class="text-lg font-medium text-gray-800 p-4 border-b border-gray-200">Suas despesas</h2>
            @if ($despesas->isEmpty())
                <p class="p-4 text-gray-500 text-sm">Nenhuma despesa registrada ainda.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Valor original</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Moeda</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cotação</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Valor em BRL</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($despesas as $despesa)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-800">{{ number_format((float) $despesa->valor_original, 2, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-800">{{ $despesa->moeda_original }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        @if ($despesa->cotacao !== null)
                                            {{ number_format((float) $despesa->cotacao, 4, ',', '.') }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        @if ($despesa->valor_real !== null)
                                            R$ {{ number_format((float) $despesa->valor_real, 2, ',', '.') }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if ($despesa->status === \App\Models\Despesa::STATUS_CONVERTIDA)
                                            <span class="text-green-600">Convertida</span>
                                        @else
                                            <span class="text-amber-600">Pendente</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $despesa->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
