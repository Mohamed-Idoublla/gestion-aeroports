<?php

namespace App\Http\Controllers;
use App\Models\Aeroport;

use Illuminate\Http\Request;

class AeroportController extends Controller
{
    public function index(){
        $aeroports = Aeroport::all();
        return $aeroports;
    }
}
