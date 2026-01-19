<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;
use App\Models\Image;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    //creamos un constructor
    public function __construct()
    {
        $this->middleware('auth'); //este middleware se cre automatico por laravel
        //para saber si el usuario esta identificado o no
        
    }
    public function like($image_id)
    {
    $user = auth()->user();
    

    // Verifica si ya existe el like
    $existing = Like::where('user_id', $user->id)
                    ->where('image_id', $image_id)
                    ->first();

    if ($existing) {
        return response()->json(['message' => 'Ya diste like']);
    }

    $like = new Like();
    $like->user_id = $user->id;
    $like->image_id = $image_id;
    $like->save();

    return response()->json(['message' => 'Like registrado']);
    }
 

    public function dislike($image_id){
         //recoger los datos del usuario y la imagen
        $user = Auth::user();
         //condicion para ver si ya existe el like y no duplicarlo
        $like = Like::where('user_id', $user->id)
            ->where('image_id', $image_id)
            ->first(); //me permite sacar un solo objeto de la base de datos
        
            if($like){//si existe un like
                 //elimnamos like
                 $like->delete();
                 return response()->json([
                    'like' => $like, //me devuelve el objeto que he borrado vacio
                    'message' => 'has dado dislike correctamente'
                 ]);
            }else{ //si el objeto no existe

                  return response()->json([
                    'message' => 'ya existe un like'
                 ]);

            }
        
    }
    public function detail($id){
        $image= Image::find($id);
        return view('image.detail',[
            'image' =>$image
        ]);
    }
}
