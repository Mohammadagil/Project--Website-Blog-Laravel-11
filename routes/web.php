<?php

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});

Route::get('/about', function () {
    return view('about', ['title' => 'About', 'nama' => 'Mohammad Agil',]);
});

Route::get('/posts', function () {
    // $posts = Post::with(['author', 'category'])->latest()->get(); //dengan with 'author' dan 'category' tidak lagi lazyloading tetapi egerloading
    //menampilkan ata dari yang terbaru menggunakan 'latest' tapi jika tidak menggunakan 'all'

    return view('posts', ['title' => 'Blog', 'posts' => Post::filter(request(['search', 'category', 'author']))->latest()->paginate(9)->withQueryString()]);
});

Route::get('/posts/{post:slug}', function(Post $post){
   
    // $post = Post::find($slug);

    return view('post', ['title' => 'Single Post', 'post' => $post]);
});

Route::get('/authors/{user:username}', function(User $user){
    // $posts = $user->posts->load('category', 'author');
   
    return view('posts', ['title' => count($user->posts) . ' Articles by ' . $user->name, 'posts' => $user->posts]);
    //load untuk agar menjadi lazyegerloading untuk relasi yang ipanggil dari parent
});

Route::get('/categories/{category:slug}', function(Category $category){
    //$posts = $category->posts->load('category', 'author');

    return view('posts', ['title' => 'Articles in : ' . $category->name, 'posts' => $category->posts]);
    //load untuk agar menjadi lazyegerloading untuk relasi yang ipanggil dari parent
});

Route::get('/contact', function () {
    return view('contact', ['title' => 'contact']);
});