<x-layout>
    <x-slot:tittle>{{ $tittle }}</x-slot:tittle>
    <article>
        <a href="/post/{{ $post['id'] }}" class="hover:underline">
            <h2 class="mb-1 text-3xl tracking-tight font-bold text-gray">{{ $post['tittle'] }}</h2>
        </a>
        <div>
            <a >{{ $post['author'] }}</a> 
        </div>
        <p class=" font-light">{{ ($post['body']) }}</p>
        <a href="/posts" class="font-medium text-blue-500 hover:underline">&laquo: read more</a>

    </article>
</x-layout>