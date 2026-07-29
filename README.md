# Blog em Laravel

Aplicação de blog full-stack construída com Laravel, como projeto de estudo dos fundamentos do framework: rotas, controllers, Eloquent, relacionamentos, autenticação, autorização e validação.

## Funcionalidades

- CRUD completo de posts (criar, listar, ver, editar, excluir)
- Autenticação de usuários (registro, login, logout) via Laravel Breeze
- Cada post pertence a um autor (relacionamento User → Post)
- Apenas o dono do post pode editá-lo ou excluí-lo (Laravel Policies)
- Validação de formulários via Form Requests
- Interface responsiva estilizada com Tailwind CSS

## Stack

- PHP 8.3 / Laravel 13
- SQLite
- Tailwind CSS + Alpine.js (via Laravel Breeze)
- Vite

## Como rodar localmente

```bash
git clone <url-do-seu-repo>
cd meu-projeto

composer install
npm install

cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate

npm run build
php artisan serve
```

Acesse `http://127.0.0.1:8000`, crie uma conta em `/register` e comece a criar posts.

## Estrutura do projeto

- `app/Models/Post.php` e `app/Models/User.php` — relacionamento `hasMany` / `belongsTo`
- `app/Http/Controllers/PostController.php` — CRUD de posts
- `app/Http/Requests/` — validação isolada em Form Requests
- `app/Policies/PostPolicy.php` — regra de autorização (só o dono edita/exclui)
- `resources/views/posts/` — views do CRUD
- `routes/web.php` — rotas protegidas por middleware `auth`