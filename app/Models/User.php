<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class User extends model
{
    public function profile(){
        return $this->hasMany(Profile::class);
    }
}
