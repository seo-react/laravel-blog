<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $post->titulo }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-lg">
                <p class="text-gray-700 whitespace-pre-line">{{ $post->conteudo }}</p>
                <p class="text-sm text-gray-400 mt-4">Por: {{ $post->user->name ?? 'Sem autor' }}</p>

                <div class="mt-6 flex gap-4">
                    @can('update', $post)
    <a href="{{ route('posts.edit', $post->id) }}"
       class="text-sm text-yellow-600 hover:underline">Editar</a>
@endcan
                    <a href="{{ route('posts.index') }}" class="text-sm text-gray-600 hover:underline">Voltar</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>