<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;
    protected $table='comments';

    //relacion de muchos a uno
    public  function user(){
        return $this->belongsTo('App\Models\User','user_id');
    }
    //relacion de muchos a uno
    public function image(){
        return $this->belongsTo('App\Models\Image', 'image_id');
    }
}
