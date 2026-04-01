<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

    Route::get('/posts/{id}', function ($id) {
        $posts = [
            ['id' => $id, 'title' => 'First Post', 'content' => 'This is the first post.'],
            ['id' => $id, 'title' => 'Second Post', 'content' => 'This is the second post.'],
            ['id' => $id, 'title' => 'Third Post', 'content' => 'This is the third post.'],
        ];  
        return view('posts.index', compact('posts'));
    })->where('id', '[0-9]+');

    Route::get('/posts', function () {
        $posts = [
            ['id' => 1, 'title' => 'First Post', 'content' => 'This is the first post.'],
            ['id' => 2, 'title' => 'Second Post', 'content' => 'This is the second post.'],
            ['id' => 3, 'title' => 'Third Post', 'content' => 'This is the third post.'],
        ]; 
        return view('posts.allPosts', compact('posts'));
    });

