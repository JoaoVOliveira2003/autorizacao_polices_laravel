<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class MainController extends Controller
{
    //pega todos os posts e seus autores
    public function index()
    {
        $posts = Post::with('user')->get();
        return view('home', compact('posts'));
    }

    public function updatePost($id)
    {
        $post = Post::find($id);

        if (Auth::user()->can('update', $post)) {
            echo ' pode';
        } else {
            echo 'n pode';
        }
    }

    public function deletePost($id)
    {
        $post = Post::find($id);

        if (Auth::user()->can('delete', $post)) {
            echo ' pode';
        } else {
            echo 'n pode';
        }
    }


    public function createPost()
    {
        $response = Gate::inspect('create', Post::class);

        if ($response->allowed()) {
            echo 'pode criar ';
        } else {
            echo $response->message();
        }
    }
}
