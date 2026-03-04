@extends('layout')

@section('title', 'Entrar / Cadastro')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md overflow-hidden" data-initial-tab="{{ ($errors->has('name') || $errors->has('email') || $errors->has('cep') || $errors->has('rua')) ? 'cadastro' : 'entrar' }}">
        <div class="border-b border-gray-200">
            <nav class="flex" role="tablist">
                <button type="button" id="tab-entrar" role="tab" aria-selected="true" aria-controls="panel-entrar" data-tab="entrar"
                    class="flex-1 px-4 py-3 text-sm font-medium text-center border-b-2 border-indigo-600 bg-gray-50 text-indigo-600">
                    Entrar
                </button>
                <button type="button" id="tab-cadastro" role="tab" aria-selected="false" aria-controls="panel-cadastro" data-tab="cadastro"
                    class="flex-1 px-4 py-3 text-sm font-medium text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    Cadastro
                </button>
            </nav>
        </div>

        <div class="p-6">
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div id="panel-entrar" role="tabpanel" aria-labelledby="tab-entrar" class="tab-panel">
                <p class="text-sm text-gray-600 mb-4">Entre com seu CPF e senha para acessar sua conta.</p>
                <form id="form-login" action="{{ route('login.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="login_cpf" class="block text-sm font-medium text-gray-700 mb-1">CPF</label>
                        <input type="text" name="cpf" id="login_cpf" value="{{ old('cpf') }}" maxlength="14" placeholder="000.000.000-00"
                            class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="login_password" class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                        <input type="password" name="password" id="login_password"
                            class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white font-medium py-2 px-4 rounded hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Entrar
                    </button>
                </form>
            </div>

            <div id="panel-cadastro" role="tabpanel" aria-labelledby="tab-cadastro" class="tab-panel hidden">
                <p class="text-sm text-gray-600 mb-4">Preencha os dados abaixo para criar sua conta.</p>
                <form id="form-cadastro" action="{{ route('cadastro.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nome</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                        <input type="password" name="password" id="password" required
                            class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmar senha</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="cpf" class="block text-sm font-medium text-gray-700 mb-1">CPF</label>
                        <input type="text" name="cpf" id="cpf" value="{{ old('cpf') }}" maxlength="14" placeholder="000.000.000-00" required
                            class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="cep" class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
                        <input type="text" name="cep" id="cep" value="{{ old('cep') }}" maxlength="9" placeholder="00000-000" required
                            class="w-full rounded border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <p id="cep-erro" class="mt-1 text-sm text-red-600 hidden">CEP não encontrado ou inválido.</p>
                    </div>

                    <div>
                        <label for="rua" class="block text-sm font-medium text-gray-700 mb-1">Rua</label>
                        <input type="text" name="rua" id="rua" value="{{ old('rua') }}" readonly required
                            class="w-full rounded border border-gray-200 bg-gray-50 px-3 py-2">
                    </div>

                    <div>
                        <label for="bairro" class="block text-sm font-medium text-gray-700 mb-1">Bairro</label>
                        <input type="text" name="bairro" id="bairro" value="{{ old('bairro') }}" readonly required
                            class="w-full rounded border border-gray-200 bg-gray-50 px-3 py-2">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="cidade" class="block text-sm font-medium text-gray-700 mb-1">Cidade</label>
                            <input type="text" name="cidade" id="cidade" value="{{ old('cidade') }}" readonly required
                                class="w-full rounded border border-gray-200 bg-gray-50 px-3 py-2">
                        </div>
                        <div>
                            <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                            <input type="text" name="estado" id="estado" value="{{ old('estado') }}" readonly required maxlength="2"
                                class="w-full rounded border border-gray-200 bg-gray-50 px-3 py-2">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white font-medium py-2 px-4 rounded hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Cadastrar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const tabEntrar = document.getElementById('tab-entrar');
    const tabCadastro = document.getElementById('tab-cadastro');
    const panelEntrar = document.getElementById('panel-entrar');
    const panelCadastro = document.getElementById('panel-cadastro');

    function setActiveTab(tab) {
        const isEntrar = tab === 'entrar';
        tabEntrar.setAttribute('aria-selected', isEntrar ? 'true' : 'false');
        tabCadastro.setAttribute('aria-selected', isEntrar ? 'false' : 'true');
        tabEntrar.classList.toggle('border-indigo-600', isEntrar);
        tabEntrar.classList.toggle('bg-gray-50', isEntrar);
        tabEntrar.classList.toggle('text-indigo-600', isEntrar);
        tabEntrar.classList.toggle('border-transparent', !isEntrar);
        tabEntrar.classList.toggle('text-gray-500', !isEntrar);
        tabCadastro.classList.toggle('border-indigo-600', !isEntrar);
        tabCadastro.classList.toggle('bg-gray-50', !isEntrar);
        tabCadastro.classList.toggle('text-indigo-600', !isEntrar);
        tabCadastro.classList.toggle('border-transparent', isEntrar);
        tabCadastro.classList.toggle('text-gray-500', isEntrar);
        panelEntrar.classList.toggle('hidden', !isEntrar);
        panelCadastro.classList.toggle('hidden', isEntrar);
    }

    tabEntrar.addEventListener('click', function () { setActiveTab('entrar'); });
    tabCadastro.addEventListener('click', function () { setActiveTab('cadastro'); });

    var container = document.querySelector('[data-initial-tab]');
    if (container && container.getAttribute('data-initial-tab') === 'cadastro') {
        setActiveTab('cadastro');
    }

    const cepInput = document.getElementById('cep');
    const cepErro = document.getElementById('cep-erro');
    const ruaInput = document.getElementById('rua');
    const bairroInput = document.getElementById('bairro');
    const cidadeInput = document.getElementById('cidade');
    const estadoInput = document.getElementById('estado');

    function apenasDigitos(str) {
        return (str || '').replace(/\D/g, '');
    }

    function limparEndereco() {
        ruaInput.value = '';
        bairroInput.value = '';
        cidadeInput.value = '';
        estadoInput.value = '';
        cepErro.classList.add('hidden');
    }

    function preencherEndereco(data) {
        ruaInput.value = data.logradouro || '';
        bairroInput.value = data.bairro || '';
        cidadeInput.value = data.localidade || '';
        estadoInput.value = data.uf || '';
        cepErro.classList.add('hidden');
    }

    function buscarCep() {
        const cep = apenasDigitos(cepInput.value);
        if (cep.length !== 8) {
            limparEndereco();
            return;
        }

        fetch('https://viacep.com.br/ws/' + cep + '/json/')
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.erro === true) {
                    limparEndereco();
                    cepErro.classList.remove('hidden');
                } else {
                    preencherEndereco(data);
                }
            })
            .catch(function () {
                limparEndereco();
                cepErro.classList.remove('hidden');
            });
    }

    cepInput.addEventListener('blur', buscarCep);
    cepInput.addEventListener('input', function () {
        var v = apenasDigitos(this.value);
        if (v.length > 8) v = v.slice(0, 8);
        this.value = v.length > 5 ? v.replace(/(\d{5})(\d{0,3})/, '$1-$2') : v;
        if (v.length === 8) {
            buscarCep();
        } else if (v.length < 8) {
            limparEndereco();
        }
    });

    const loginCpf = document.getElementById('login_cpf');
    if (loginCpf) {
        loginCpf.addEventListener('input', function () {
            let v = apenasDigitos(this.value);
            if (v.length > 11) v = v.slice(0, 11);
            this.value = v.replace(/(\d{3})(\d{3})(\d{3})(\d{0,2})/, function (_, a, b, c, d) {
                return (a + (b ? '.' + b : '') + (c ? '.' + c : '') + (d ? '-' + d : ''));
            });
        });
    }

    const cadastroCpf = document.getElementById('cpf');
    if (cadastroCpf) {
        cadastroCpf.addEventListener('input', function () {
            let v = apenasDigitos(this.value);
            if (v.length > 11) v = v.slice(0, 11);
            this.value = v.replace(/(\d{3})(\d{3})(\d{3})(\d{0,2})/, function (_, a, b, c, d) {
                return (a + (b ? '.' + b : '') + (c ? '.' + c : '') + (d ? '-' + d : ''));
            });
        });
    }
})();
</script>
@endpush
@endsection
