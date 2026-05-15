# Sistema de Vendas - Teste Técnico DC TECNOLOGIA

## Objetivo
Projeto Laravel focado exclusivamente em vendas: autenticação, clientes, produtos, formas de pagamento, vendas com itens e parcelas, filtros e PDF.

## Tecnologias
- Laravel 13
- PHP 8.3+
- MySQL/SQL
- Bootstrap
- jQuery
- barryvdh/laravel-dompdf

## Instalação
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Configuração
Ajuste credenciais de banco no arquivo `.env`. O Laravel 13 exige PHP 8.3 ou superior.

## Login padrão
- Email: `admin@dctec.com`
- Senha: `12345678`

## Estrutura de banco
- users (vendedores)
- clients
- products
- payment_methods
- sales
- sale_items
- sale_installments

## Observações importantes
- Toda venda usa `user_id` do usuário autenticado.
- Cliente é opcional.
- Itens e parcelas são persistidos em tabelas próprias.
- Total é sempre recalculado no backend.
- Operações de venda usam `DB::transaction()`.
- Toast messages: `session('success')`, `session('warning')`, `session('danger')`.
