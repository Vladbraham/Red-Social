<?php
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('home');

Route::get('/dashboard', [ProfileController::class, 'index'])
->middleware(['auth', 'verified'])
->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
//usuario
Route::middleware('auth')->group(function () {
    Route::get('/configuracion', [UserController::class, 'config'])->name('config');
});
Route::post('/user/update', [UserController::class, 'update'])->name('user.update');
Route::get('/user/avatar/{filename}', [UserController::class, 'getImage'])->name('user.avatar');

//imagen
Route::get('/image/create', function () {
    return Inertia::render('Image/Create');
})->middleware(['auth'])->name('image.create');
Route::post('/image/save', [ImageController::class, 'save'])->name('image.save');
Route::delete('/image/{id}', [ImageController::class, 'destroy'])->middleware('auth');

//index imagen 
Route::get('/uploads/images/{filename}', function ($filename) {
    $path = storage_path('app/image/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
})->name('custom.image');
Route::get('/uploads/users/{filename}', function ($filename) {
    $path = storage_path('app/users/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
});
//Likes
Route::middleware('auth')->get('/user/likes', function () {
   
    $user = Auth::user();
    $likes = \App\Models\Like::where('user_id', $user->id)->pluck('image_id');
    return response()->json($likes);
});
Route::middleware('auth')->group(function () {
    Route::post('/like/{image_id}', [LikeController::class, 'like'])->name('like.save');
});
//Dislike
Route::get('/dislike/{image_id}', [LikeController::class, 'dislike'])->name('like.dislike');
//ruta de comentarios de la imagen
Route::get('/image/{id}',[ImageController::class, 'detail'])->name('image.detail');
//postear un comentario
Route::post('/comment/save', [CommentController::class, 'save'])->name('comment.save');
//eliminar comentario
Route::delete('/comment/{id}', [CommentController::class, 'destroy'])->middleware('auth');
//editar la publicacion
Route::get('/image/{id}/edit', [ImageController::class, 'edit'])->name('image.edit');
Route::post('/image/{id}', [ImageController::class, 'update'])->name('image.update');
//eliminar imagen 
Route::delete('/image/{id}', [ImageController::class, 'destroy'])->name('image.destroy');
//ver gente
Route::get('/gente/{search?}', [UserController::class, 'index'])->name('user.index');
//ver perfil
Route::get('/perfil/{id}', [UserController::class, 'profile'])->name('user.profile');
//favcritas
Route::get('/favoritas', [UserController::class, 'favoritas'])->name('user.favoritas');



Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__.'/auth.php';
