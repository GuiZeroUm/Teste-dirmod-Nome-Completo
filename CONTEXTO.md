# Teste 02 — Gestão de Despesas Internacionais

**Objetivo:** O usuário registra despesas em moedas estrangeiras e o sistema converte automaticamente o valor para Real (BRL) utilizando API de câmbio.

---

## 1) Cadastro de Usuário (CPF + CEP)

- Usuário informa **Nome**, **E-mail**, **CPF** e **CEP**.
- Validar CPF pelo cálculo dos dígitos verificadores.
- Bloquear cadastro se CPF inválido.
- Bloquear cadastro se CPF já existir no sistema.
- Consultar API de CEP para preencher **Rua**, **Bairro**, **Cidade** e **Estado** automaticamente.
- Bloquear cadastro se CEP for inválido ou inexistente.
- Impedir formatos incorretos (CEP com letras, tamanho inválido etc.).

---

## 2) Registro de Despesa com Conversão Automática

- Usuário informa **valor** e **moeda** (USD, EUR, etc.).
- Sistema consulta API de câmbio.
- Salvar **valor original**, **cotação utilizada** e **valor convertido em BRL**.
- Utilizar tipo **decimal** para valores monetários.

---

## 3) Privacidade e Segurança

- Usuário visualiza apenas suas próprias despesas.
- Bloquear acesso indevido a registros de terceiros.

---

## 4) Robustez do Sistema

- Tratamento de falhas das APIs.
- Tratamento de falhas internas para usuário inserir os dados corretamente no banco: permitir salvar como **pendente** ou exibir mensagem amigável.
- Impedir formatos inválidos e campos obrigatórios vazios.

---

## 5) Tecnologias

- Laravel (PHP)
- PostgreSQL
- JavaScript

---

## 6) Entrega

- Enviar link do repositório Git para: **modernizacao.ac@gmail.com**
- Assunto do e-mail: **Teste-dirmod-Nome-Completo**

---

## Decisões e linha de raciocínio

*(Seção editável — atualizar conforme o desenvolvimento.)*

- **APIs escolhidas:**  
  - CEP: (ex.: ViaCEP)  
  - Câmbio: (a definir)
- **Estrutura de tabelas (campos em português):**  
  - `users`: além dos atuais — `cpf`, `cep`, `rua`, `bairro`, `cidade`, `estado`.  
  - `despesas`: `user_id`, `valor_original`, `moeda_original`, `cotacao`, `valor_real`, `status`, timestamps.
- **Regras de negócio:**  
  - Quando considerar despesa "pendente" por falha de API de câmbio; quando exibir apenas mensagem amigável.
- **Itens implementados vs. pendentes:**  
  - Implementado: migrations para `users` (cpf, cep, rua, bairro, cidade, estado) e tabela `despesas`; model `Despesa` e relação em `User`.  
  - Pendente: validação CPF/CEP no cadastro, API CEP e câmbio, telas e fluxo de despesas.

---

## Estado atual do projeto

- **Stack:** Laravel 12, PHP 8.2, Vite/JavaScript.
- **Banco:** Configurar e usar PostgreSQL conforme requisito.
- **Migrações:** `users` estendida com `cpf`, `cep`, `rua`, `bairro`, `cidade`, `estado` (migration `2025_03_04_100000_add_cpf_cep_endereco_to_users_table.php`). Tabela `despesas` criada com campos em português (migration `2025_03_04_100001_create_despesas_table.php`). Model `App\Models\Despesa` e relação `User::despesas()`.
- **Próximos passos:** Configurar PostgreSQL, rodar `php artisan migrate`, implementar cadastro com validação CPF/CEP, APIs (CEP + câmbio) e fluxo de despesas.
