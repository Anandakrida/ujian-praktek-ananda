<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['tittle' => 'home'  ]);
});

Route::get('posts', function () {
    return view('posts', ['tittle' => 'blog','posts' =>[
        [
            'id' => 1,
            'slug' => 'artikel1',
            'tittle' => 'judul-artikel',
            'author' => 'ananda krida',
            'body' => 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Amet optio cum harum iste expedita commodi, facere modi. Earum veritatis modi sunt odio. Doloremque pariatur quidem, accusamus ipsa temporibus consequuntur voluptatum?'
        ],
        [
            'id' => 1,
            'slug' => 'artikel1',
            'tittle' => 'judul-artikel',
            'author' => 'ananda krida',
            'body' => 'LLorem ipsum dolor sit amet consectetur adipisicing elit. Laudantium itaque, minima eos reiciendis exercitationem sequi earum nihil provident excepturi! Consequuntur expedita magni assumenda! Expedita, error deleniti facilis laboriosam saepe quas.Lorem ipsum dolor sit amet consectetur adipisicing elit. Laudantium itaque, minima eos reiciendis exercitationem sequi earum nihil provident excepturi! Consequuntur expedita magni assumenda! Expedita, error deleniti facilis laboriosam saepe quas.'
        ]
    ] ]);
});
route ::get('/posts/{slug}', function($slug) {
    $post = [
        [
            'id' => 1,
            'slug' => 'artikel1',
            'tittle' => 'judul-artikel1',
            'author' => 'ananda krida',
            'body' => 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Amet optio cum harum iste expedita commodi, facere modi. Earum veritatis modi sunt odio. Doloremque pariatur quidem, accusamus ipsa temporibus consequuntur voluptatum?'
        ],
        [
            'id' => 2,
            'slug' => 'artikel2',
            'tittle' => 'judul-artikel1',
            'author' => 'ananda krida',
            'body' => 'LLorem ipsum dolor sit amet consectetur adipisicing elit. Laudantium itaque, minima eos reiciendis exercitationem sequi earum nihil provident excepturi! Consequuntur expedita magni assumenda! Expedita, error deleniti facilis laboriosam saepe quas.Lorem ipsum dolor sit amet consectetur adipisicing elit. Laudantium itaque, minima eos reiciendis exercitationem sequi earum nihil provident excepturi! Consequuntur expedita magni assumenda! Expedita, error deleniti facilis laboriosam saepe quas.'
        ]
    ];
    $post = Arr::first($post, function($post) use ($slug) {
        return $post['slug'] == $slug;

    });
    return view ('post', ['tittle' => 'single post', 'post' =>$post]);
});

Route::get('kontak', function () {
    return view('kontak', ['tittle' => 'kontak']);
});

Route::get('tentang', function () {
    return view('tentang', ['tittle' => 'tentang']);
});
