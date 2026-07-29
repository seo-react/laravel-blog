<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Posts
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4 flex justify-end">
                <a href="{{ route('posts.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 transition">
                    + Novo Post
                </a>
            </div>

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg divide-y">
                @forelse ($posts as $post)
                    <div class="p-6 flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">{{ $post->titulo }}</h3>
                            <p class="text-gray-600 mt-1">{{ Str::limit($post->conteudo, 120) }}</p>
                            <p class="text-sm text-gray-400 mt-2">Por: {{ $post->user->name ?? 'Sem autor' }}</p>
                        </div>

                        <div class="flex gap-2 shrink-0 ml-4">
    <a href="{{ route('posts.show', $post->id) }}"
       class="text-sm text-blue-600 hover:underline">Ver</a>

    @can('update', $post)
        <a href="{{ route('posts.edit', $post->id) }}"
           class="text-sm text-yellow-600 hover:underline">Editar</a>
    @endcan

    @can('delete', $post)
        <form method="POST" action="{{ route('posts.destroy', $post->id) }}"
              onsubmit="return confirm('Tem certeza que deseja excluir este post?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm text-red-600 hover:underline">Excluir</button>
        </form>
    @endcan
</div>
                    </div>
                @empty
                    <div class="p-6 text-gray-500 text-center">
                        Nenhum post cadastrado ainda.
                    </div>
                @endforelse
                <div class="mt-6">
    {{ $posts->links() }}
</div>
            </div>
        </div>
    </div>
</x-app-layout>