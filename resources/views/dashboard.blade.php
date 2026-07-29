<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Painel
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white p-6 shadow-sm rounded-lg">
                <h3 class="text-lg font-semibold text-gray-900">
                    Olá, {{ auth()->user()->name }} 👋
                </h3>
                <p class="text-gray-600 mt-1">
                    Você tem <strong>{{ $totalPosts }}</strong>
                    {{ $totalPosts === 1 ? 'post publicado' : 'posts publicados' }}.
                </p>

                <div class="mt-4 flex gap-3">
                    <a href="{{ route('posts.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                        + Novo post
                    </a>
                    <a href="{{ route('posts.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                        Ver todos os posts
                    </a>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b">
                    <h3 class="font-semibold text-gray-900">Seus últimos posts</h3>
                </div>

                <div class="divide-y">
                    @forelse ($posts as $post)
                        <div class="p-6 flex justify-between items-center">
                            <div>
                                <p class="font-medium text-gray-900">{{ $post->titulo }}</p>
                                <p class="text-sm text-gray-400">{{ $post->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="flex gap-3 shrink-0 ml-4">
                                <a href="{{ route('posts.show', $post->id) }}" class="text-sm text-blue-600 hover:underline">Ver</a>
                                <a href="{{ route('posts.edit', $post->id) }}" class="text-sm text-yellow-600 hover:underline">Editar</a>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-gray-500">
                            Você ainda não criou nenhum post.
                            <a href="{{ route('posts.create') }}" class="text-blue-600 hover:underline">Criar o primeiro</a>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>