<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response; //para imagenes
use App\Models\Image; //en la clase image cree el namespace aca lo invoco para poder usar ese modelo
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Support\Facades\Storage; //para las imagenes
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;


class ImageController extends Controller
{

  public function __construct()
  {
    $this->middleware('auth'); //este middleware hace q el resto de metodos sean privados
  }

  public function create()
  {
    return view('image.create');
  }

  public function save(Request $request)
  { //$request es cuando recibo de formularios de post

    //Validación
    $validate = $this->validate($request, [ //este validate lo saqe de RegisterController autoHecho por laravel
      'description' => 'required',
      'image_path'  => 'required|image' //|image q solo sea una imagen lo controla laravel

    ]);

    // Recoger datos
    $image_path = $request->file('image_path');
    $description = $request->input('description');

    // Asignar valores nuevo objeto
    $user = Auth::user(); //OBTENGO AL USUARIO LOGEADO
    $image = new Image(); //obtengo el objeto imagen
    $image->user_id = $user->id; //seteo al id del logeado al user_id de la clase Image (modelo)
    $image->description = $description; //seteo la descripcion

    // Subir fichero
    if ($image_path) {
      $image_path_name = time() . $image_path->getClientOriginalName(); //time() me saca el tiempo el dia y la hora en unix q es irrepetible getClientOriginalName obtengo el nombre original cuando lo sube el usuario y lo hago unico
      Storage::disk('images')->put($image_path_name, File::get($image_path)); //File::get con eso obtengo la imagen y con put la guardo en disk('images') en este caso
      $image->image_path = $image_path_name; //seteo la imagen
    }

    $image->save(); //esto me lo guarda a la tabla de la base de datos save()esta echo por laravel y me ahorro de hacer input value etc..

    return redirect()->route('dashboard')->with([ //lo redirecciono y creo una session q se va a ver una sola vez
      'message' => 'La foto ha sido subida correctamente!!'
    ]);
  }

  public function getImage($filename)
  {
    $file = Storage::disk('images')->get($filename);
    return new Response($file, 200); //Response lo saqe de use Illuminate\Http\Response
  }

  public function detail($id)
  {
    $image = Image::with('user', 'likes', 'comments.user')->findOrFail($id);
    $image->likes_count = $image->likes->count();
    $image->comments_count = $image->comments ? $image->comments->count() : 0;

    return Inertia::render('Image/detail', [
      'image' => $image
    ]);
  }
  public function edit($id)
  {
    $user = Auth::user(); //obtengo al usuario logeado
    $image = Image::find($id); //obtengo la imagen del id q me llega

    if ($user && $image && $image->user->id == $user->id) { //si estoy identificado y existe algo en $image y el id de la imagen tiene el mismo id de usuario q el id del logeado
      return Inertia::render('Image/Edit', [
        'image' => $image
      ]);
    }
  }

public function update(Request $request, $id)
{
  try {
    $request->validate([
      'description' => 'required',
      'image_path'  => 'nullable|image|max:2048',
    ]);

    $image = Image::findOrFail($id);

    if (Auth::id() !== $image->user_id) {
      abort(403);
    }

    $image->description = $request->description;

    if ($request->hasFile('image_path')) {
      if ($image->image_path) {
        Storage::disk('images')->delete($image->image_path);
      }

      $imageFile = $request->file('image_path');
      $image_path_name = time() . $imageFile->getClientOriginalName();

      Storage::disk('images')->putFileAs('', $imageFile, $image_path_name);
      $image->image_path = $image_path_name;
    }

    $image->save();

    return redirect()->route('image.detail', ['id' => $image->id])
      ->with(['message' => 'Imagen actualizada con éxito']);
  } catch (\Throwable $e) {
    dd($e->getMessage());
  }
}




  public function delete($id)
  {

    //para borrar la imagen hay q borrar sus comentarios los likes y todo o sea q necesito borrar de otras tablas tambien
    $user = Auth::user(); //obtengo al usuario logeado
    $image = Image::find($id); //obtengo la imagen del id q me llega
    $comments = Comment::where('image_id', $id)->get(); //obtengo el o los comentarios q sean image_id igual a id
    $likes = Like::where('image_id', $id)->get(); //y los likes

    if ($user && $image && $image->user->id == $user->id) { //si estoy identificado y soy el que creo la imagen

      // Eliminar comentarios
      if ($comments && count($comments) >= 1) { //si hay algo
        foreach ($comments as $comment) {
          $comment->delete(); //borro todos los comentarios
        }
      }

      // Eliminar los likes
      if ($likes && count($likes) >= 1) { //si hay algo
        foreach ($likes as $like) {
          $like->delete(); //borro todos los likes
        }
      }

      // Eliminar ficheros de imagen
      Storage::disk('images')->delete($image->image_path); //elimino la imagen de la carpeta y de la tabla images

      // Eliminar registro imagen
      $image->delete();

      $message = array('message' => 'La imagen se ha borrado correctamente.'); //creo el mensaje
    } else {
      $message = array('message' => 'La imagen no se ha borrado.'); //creo el mensaje
    }

    return redirect()->route('home')->with($message); //redirecciono a home q es la de inicio y con el mensaje
  }
public function destroy($id)
{
    $image = Image::findOrFail($id);

    if (auth()->id() !== $image->user_id) {
        abort(403, 'No autorizado');
    }

    // Eliminar archivo físico si existe en el disco 'images'
    if (Storage::disk('images')->exists($image->image_path)) {
        Storage::disk('images')->delete($image->image_path);
    }

    // Eliminar comentarios y likes relacionados
    Comment::where('image_id', $id)->delete();
    Like::where('image_id', $id)->delete();

    // Eliminar imagen de la base de datos
    $image->delete();

    return response()->json(['message' => 'Imagen eliminada']);
}




}
