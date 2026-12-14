<?php

namespace App\Http\Controllers;
use App\Models\Aeroport;

use Illuminate\Http\Request;        


class AeroportController extends Controller
{
    public function index()
        {
            $aeroports = Aeroport::all();
            $total = Aeroport::count();
            return view('aeroports.index', compact('aeroports', 'total'));
        }

    public function create()
        {
            return view('aeroports.create');
        }

    public function store(Request $request)
        {
            $data = $request->validate([
                'nom' => 'required|string|max:100|unique:aeroports',
                'description' => 'required|string' 
            ]);

            Aeroport::create($data);

            return redirect()->route('aeroports.index')->with('success', 'Aéroport créé avec succès.');
        }

        public function edit(Aeroport $aeroport)
            {
                return view('aeroports.edit', compact('aeroport'));
            }

    public function update(Request $request, Aeroport $aeroport)
        {
            $data = $request->validate([
                'nom' => 'required|string|max:100|unique:aeroports,nom,' . $aeroport->id,
                'description' => 'required|string'
            ]);

            $aeroport->update($data);

            return redirect()->route('aeroports.index')->with('success', 'Aéroport mis à jour avec succès.');
        }

        public function destroy(Aeroport $aeroport)
        {
            if($aeroport->terminals()->exists()) {
                return redirect()->route('aeroports.index')->with('error', 'Impossible de supprimer cet aéroport car il est associé à des terminaux.');
            }else{
                $aeroport->delete();
                return redirect()->route('aeroports.index')->with('success', 'Aéroport supprimé avec succès.');
            }
        }
}
