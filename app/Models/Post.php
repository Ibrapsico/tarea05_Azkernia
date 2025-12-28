<?php

namespace App\Models;

// - Importamos la clase base Model para poder usar ORM:
use Illuminate\Database\Eloquent\Model;

// - Importamos el trait para el rellenado en masa de posts inventados:
use Illuminate\Database\Eloquent\Factories\HasFactory;



// - Creamos la clase Post heredada de la clase padre Model:
class Post extends Model
{
    // - Incluimos aquí el código del trait para crear posts inventados:
    use HasFactory;

    // - Definimos los campos que se pueden asignar en masa:
    protected $fillable = ['titulo', 'contenido'];

    
    
    // - Definimos la relación en la BDD (un post podrá tener muchos comentarios):
    public function comments() {
        return $this->hasMany(Comment::class);
    }
}
