<?php

namespace App\Http\Controllers;


use App\Models\post; 
use Illuminate\Http\Request;

class postController extends Controller
{
    public function index()
    {
        $posts = post::with('user')->latest()->get();
        
        // ↙️ 7iyed had la ligne wla dir liha // f lewwel kima kda:
        // dd($posts); 

        return view('feed', compact('posts'));
    }

    public function store(Request $request)
{
    // 1. Validation dyal l-kteba
    $request->validate([
        'content' => 'required|max:500',
    ]);

    // 2. Enregistrement f la base de données
    // Ghadi n-7tto user_id = 1 b m-waqtin hit baqi ma-drnach l-Auth
    post::create([
        'user_id' => 1, 
        'content' => $request->content,
    ]);

    // 3. Rje3 l l-feed b message s7i7
    return redirect()->route('feed')->with('success', 'Post publié avec succès!');
}
}