<x-layout>
    <x-slot:tittle>{{ $tittle }}</x-slot:tittle>
    @foreach ($posts as $post)
    <article>
        <a href="/post/{{ $post['id'] }}" class="hover:underline">
            <h2 class="mb-1 text-3xl tracking-tight font-bold text-gray">{{ $post['tittle'] }}</h2>
        </a>
        <div>
            <a >{{ $post['author'] }}</a> 
        </div>
        <p class=" font-light">{{ Str::limit($post['body'], 100) }}</p>
        <a href="/posts/{{ $post['slug'] }}" class="font-medium text-blue-500 hover:underline">read more &raquo</a>

    </article>
    @endforeach
</x-layout>