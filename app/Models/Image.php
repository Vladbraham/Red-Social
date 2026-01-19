<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;
    protected $appends = ['comments_count'];
    protected $table = 'images'; //le indico cual va a aser la tabla que va a corresponder a este modelo desde la base de datos
    public function comments()
    {
        return $this->hasMany('App\Models\Comment')->orderBy('id', 'desc');
    }
    //relacion One To Many
    public function likes()
    {
        return $this->hasMany('App\Models\Like');
    }
    //Relacion de Muchos a Uno
    //Aca cuando se llama a este metodo, la relacion es el id con el user_id 
    //relacion One To Many
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }
    

    public function getCommentsCountAttribute()
    {
        return $this->comments()->count();
    }
}
