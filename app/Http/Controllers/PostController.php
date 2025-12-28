<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Contracts\View\View;



class PostController extends Controller
{

    public function index():View
    {
        // - Sólo se verán 5 posts ordenados por página:
        $posts = Post::latest()->paginate(5);

        // - Retornamos index pasando la var. "$posts":
        return view('posts.index', compact('posts'));
    }



    // - Método para sacar llevarnos a la vista "create.blade.php":
    public function create():View
    {
        return view('posts.create');
    }



    // - Método para guardar un nuevo post:
    public function store(Request $request, Post $post)
    {
        // - Validaciones:
        $request->validate([
            'titulo' => 'required|max:255',
            'contenido' => 'required'
        ]);

        // - Se crea un nuevo post en la BDD:
        Post::create($request->all());

        // - En este caso guardamos el nombre del post que se pone en el campo para crear 
        // el nuevo post (en la BDD aún no está):
        $tituloForCreated = request()->input('titulo');


        // - Redirigimos a index con mensaje de éxito:
        return redirect()->route('posts.index')->with('success', "Post (\"$tituloForCreated\") creado exitosamente");
    }


    
    // - Método para sacar llevarnos a la vista "show.blade.php":
    public function show(Post $post):View
    {
        return view('posts.show', compact('post'));
    }


    
    // - Método para sacar llevarnos a la vista "edit.blade.php":
    public function edit(Post $post):View
    {
        return view('posts.edit', compact('post'));
    }


    
    // - Método para actualizar posts:
    public function update(Request $request, Post $post)
    {
        // - Guardamos el nombre del post que va a ser actualizado:
        $tituloForUpdate = $post->titulo;

        // - Otra validación:
        $request->validate([
            'titulo' => 'required|max:255',
            'contenido' => 'required'
        ]);

        // - Actualizar los capos del post:
        $post->update($request->all());

        return redirect()->route('posts.index')->with('success', "Post (\"$tituloForUpdate\") actualizado exitosamente");
    }


    
    // - Método para destruir posts:
    public function destroy(Post $post)
    {
        // - Guardamos el nombre del título que será eliminado:
        $tituloForDelete = $post->titulo;

        // - Eliminamos post:
        $post->delete();

        // - Redirigimos a la página de inicio con mensaje de feedback:
        return redirect()->route('posts.index')->with('success', "Post (\"$tituloForDelete\") eliminado exitosamente");
    }
}
