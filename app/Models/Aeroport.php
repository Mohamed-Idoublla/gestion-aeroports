<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aeroport extends Model
{
    protected $fillable = ['nom', 'description'];
    public function terminals(){
        return $this->hasMany(Terminal::class);
    }
}
