<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; //para las imagenes
use Illuminate\Support\Facades\File;
use Illuminate\Http\Response; //para poder hacer el get de imagenes
use App\Models\User;
use Inertia\Inertia;
use App\Models\Image;




class UserController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function config()
    {
        return Inertia::render('User/Config', [
            'avatarUrl' => Auth::user()->image
                ? route('user.avatar', ['filename' => Auth::user()->image])
                : null,
        ]);
    }

    public function update(Request $request)
{
    $user = Auth::user();
    $id = $user->id;

    $this->validate($request, [
        'name' => 'required|string|max:255',
        'surname' => 'required|string|max:255',
        'nick' => 'required|string|max:255|unique:users,nick,' . $id,
        'email' => 'required|string|email|max:255|unique:users,email,' . $id,
        'image_path' => 'nullable|image|max:2048',
    ]);

    // ✅ Asignar campos manualmente
    $user->name = $request->name;
    $user->surname = $request->surname;
    $user->nick = $request->nick;
    $user->email = $request->email;

    // ✅ Guardar avatar si existe
    if ($request->hasFile('image_path')) {
        $image_path = $request->file('image_path');
        $image_path_name = time() . $image_path->getClientOriginalName();
        Storage::disk('users')->put($image_path_name, File::get($image_path));
        $user->image = $image_path_name;
    }

    $user->save();

    return redirect()->back()->with('message', 'Usuario actualizado correctamente!!');
}


    public function getImage($filename)
    {
        $file = Storage::disk('users')->get($filename);
        return new Response($file, 200);
    }




    public function index($search = null)
    {
        if (!empty($search)) { //si no esta vacio
            $users = User::where('nick', 'LIKE', '%' . $search . '%') //LIKE es de sql y se usa para buscar cuando $search sea igual por % delante o por detras q el nick de la tabla
                ->orWhere('name', 'LIKE', '%' . $search . '%') //orWhere o la siguiente si pusiera andWhere seria y la siguiente
                ->orWhere('surname', 'LIKE', '%' . $search . '%')
                ->orderBy('id', 'desc')
                ->paginate(5);
        } else {
            $users = User::orderBy('id', 'desc')->paginate(5); //crea el objeto con todos los usuarios ordenados descendente con paginacion de 5
        }

        return Inertia::render('User/Index', [
            'users' => $users
        ]);
    }

public function profile($id)
{
    $user = User::findOrFail($id);
    $images = Image::where('user_id', $id)->withCount('likes', 'comments')->get();

    return Inertia::render('User/Profile', [
        'user' => $user,
        'images' => $images
    ]);
}
public function favoritas()
{
    $user = Auth::user();

    $likedImages = $user->likes()->with('image.user')->get()->pluck('image');

    return Inertia::render('User/Favoritas', [
        'images' => $likedImages
    ]);
}


}
