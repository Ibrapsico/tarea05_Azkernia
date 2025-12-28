<?php

namespace App\Models;

// - Importamos la clase base Model para poder usar ORM:
use Illuminate\Database\Eloquent\Model;

// - Importamos el trait para el rellenado en masa de posts inventados:
use Illuminate\Database\Eloquent\Factories\HasFactory;


// - Creamos la clase Comment heredada de la clase padre Model:
class Comment extends Model
{
    // - Incluimos aquí el código del trait para crear comentarios inventados (para la tarea, ésta no la
    // vamos a usar, lo crearemos a mano):
    use HasFactory;

    // - Los campos que se podrán rellenar:
    protected $fillable = ['autor', 'contenido', 'post_id'];

    // - Definimos relación en la BDD (un comentario pertenecerá a un post):
    public function post() {
        return $this->belongsTo(Post::class);
    }
}
