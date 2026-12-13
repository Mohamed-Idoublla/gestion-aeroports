<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Terminal extends Model
{
    protected $fillable = ['nom','aeroport_id'];
    public function aeroport(){
        return $this->belongsTo(Aeroport::class);
    }
}
