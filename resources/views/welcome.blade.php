<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">

        <nav class="bg-white shadow-sm">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
                <span class="text-xl font-bold text-gray-800">{{ config('app.name', 'Meu Blog') }}</span>

                <div class="flex items-center gap-4">
    @if (Route::has('login'))
        @auth
            <span class="text-sm text-gray-600">
                Olá, <strong>{{ auth()->user()->name }}</strong>
            </span>
            <a href="{{ url('/dashboard') }}"
               class="text-sm font-semibold text-gray-700 hover:text-gray-900">
                Dashboard
            </a>
        @else
                            <a href="{{ route('login') }}"
                               class="text-sm font-semibold text-gray-700 hover:text-gray-900">
                                Entrar
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                                    Criar conta
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-24 text-center">
                <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 tracking-tight">
                    Compartilhe suas ideias
                </h1>
                <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                    Um espaço simples para criar, organizar e publicar seus posts.
                    Crie sua conta gratuita e comece a escrever hoje mesmo.
                </p>

                <div class="mt-8 flex items-center justify-center gap-4">
                    @auth
                        <a href="{{ route('posts.index') }}"
                           class="inline-flex items-center px-6 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-gray-700 transition">
                            Ver posts
                        </a>
                        <a href="{{ url('/dashboard') }}"
                           class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-md font-semibold text-sm text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                            Meu painel
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-6 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-gray-700 transition">
                            Criar conta grátis
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-md font-semibold text-sm text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                            Já tenho conta
                        </a>
                    @endauth
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pb-24">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-semibold text-gray-900">Crie posts</h3>
                    <p class="mt-2 text-sm text-gray-600">Escreva e publique conteúdo em poucos cliques.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-semibold text-gray-900">Edite quando quiser</h3>
                    <p class="mt-2 text-sm text-gray-600">Só você pode editar ou excluir os seus próprios posts.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-semibold text-gray-900">Veja tudo em um lugar</h3>
                    <p class="mt-2 text-sm text-gray-600">Lista organizada com todos os posts da comunidade.</p>
                </div>
            </div>
        </main>

    </body>
</html>