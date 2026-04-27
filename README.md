# Sistema de Reservas - Hotel Pet

## Objetivo do Projeto

Este projeto é um sistema de reservas para um hotel dedicado a pets. Ele permite aos usuários gerenciar reservas de hospedagem para animais de estimação, incluindo funcionalidades como criação, edição, cancelamento e visualização de reservas. O sistema visa facilitar a administração de hotéis pet, garantindo uma experiência eficiente tanto para proprietários quanto para tutores de animais.

## Arquitetura e Stack

O projeto utiliza uma arquitetura baseada em API RESTful, desenvolvida com o framework Laravel (PHP). A estrutura segue o padrão MVC (Model-View-Controller) do Laravel.

### Stack Tecnológica:
- **Backend**: Laravel 11 (PHP 8.1+)
- **Banco de Dados**: MySQL (via migrations do Laravel)
- **Autenticação**: Laravel Sanctum para APIs
- **Frontend Build**: Vite (para assets JavaScript/CSS)
- **Testes**: PHPUnit
- **Outros**: Composer para dependências PHP, NPM para dependências frontend

### Estrutura do Projeto:
- `app/Models/`: Modelos Eloquent (User, Reservation)
- `app/Http/Controllers/`: Controladores da API
- `database/migrations/`: Migrations para criação de tabelas
- `routes/api.php`: Definição das rotas da API
- `tests/`: Testes unitários e de feature

## Acesso e Execução do Código

### Pré-requisitos:
- PHP 8.1 ou superior
- Composer
- Node.js e NPM
- MySQL ou outro banco compatível
- Git

### Instalação e Execução:

1. **Clone o repositório:**
   ```bash
   git clone <url-do-repositorio>
   cd sistema-reserva-hotel-pet-backend
   ```

2. **Instale as dependências PHP:**
   ```bash
   composer install
   ```

3. **Instale as dependências frontend:**
   ```bash
   npm install
   ```

4. **Configure o ambiente:**
   - Copie o arquivo `.env.example` para `.env`
   - Configure as variáveis de ambiente, especialmente as do banco de dados (DB_*)

5. **Execute as migrations:**
   ```bash
   php artisan migrate
   ```

6. **Inicie o servidor:**
   ```bash
   php artisan serve
   ```

7. **Para desenvolvimento frontend (opcional):**
   ```bash
   npm run dev
   ```

O servidor estará disponível em `http://localhost:8000`.

