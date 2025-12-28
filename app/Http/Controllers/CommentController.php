<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;



class CommentController extends Controller
{

    // - Definimos la función store para guardar comentarios:
    public function store(Request $request, Post $post)
    {
        // - Var. para validación de campos de comentarios. Los dos campos son obligatorios, el autor pouede tener
        // máximo 255 caracteres, el contenido debe ser un string con mínimo 5 caracteres:
        $validated = $request->validate([
            'autor' => 'required|max:255',
            'contenido' => 'required|string|min:5'
        ]);

        // - Creamos el comentario asociado al post (usando la relación que creamos en el modelo):
        $post->comments()->create($validated);

        // - Redirigimos al post con mensaje de feedback:
        return redirect()->route('posts.show', $post)->with('success', 'Comentario añadido correctamente');
    }


}