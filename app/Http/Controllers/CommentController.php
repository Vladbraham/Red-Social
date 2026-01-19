<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;    
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{


  public function __construct()
  {
    $this->middleware('auth'); //este middleware hace q el resto de metodos sean privados
  }
  
  public function save(Request $request)
  {
   //validacion 
   
 $request->validate([
    'image_id' => 'required|integer',
    'content' => 'required|string'
]);

   //recoger los datos
   $user= Auth::user();
   $image_id=$request->input('image_id');
   $content = $request->input('content');
   //asignar los valores a mi nuevo objeto a guardar
   $comment= new Comment();
   $comment->user_id=$user->id;
   $comment->image_id=$image_id;
   $comment->content=$content;
   //guardamos en la base de datos
   $comment->save();
   //redirecionamos
   
  return response()->json([
    'message' => 'Comentario guardado correctamente',
    'comment' => $comment->load('user'),
    'comments_count' => $comment->image->comments()->count()
]);
  }
 public function destroy($id)
{
    $comment = Comment::findOrFail($id);
    $image = $comment->image;

    // Verifica si el usuario es el autor del comentario o el autor de la imagen
    if ($comment->user_id !== auth()->id() && $image->user_id !== auth()->id()) {
        return response()->json(['error' => 'No autorizado'], 403);
    }

    $comment->delete();

    $comments_count = Comment::where('image_id', $comment->image_id)->count();

    return response()->json(['success' => true, 'comments_count' => $comments_count]);
}



}
