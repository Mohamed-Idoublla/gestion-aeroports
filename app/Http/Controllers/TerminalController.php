<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Terminal;
use App\Models\Aeroport;

class TerminalController extends Controller
{
    public function index()
    {
        $terminals = Terminal::all();
        $total = Terminal::count();
        return view('terminals.index', compact('terminals', 'total'));
    }
    public function create()
    {
        $aeroports = Aeroport::all();
        return view('terminals.create', compact('aeroports'));
    }
    public function store(Request $request)
    {
        
        $validatedData = $request->validate([
            'nom' => 'required|string|max:50',
            'aeroport_id' => 'required|exists:aeroports,id',
        ]);

        
        Terminal::create($validatedData);

        return redirect()->route('terminals.index')->with('success', 'Terminal créé avec succès.');
    }

    public function edit(Terminal $terminal)
    {
        $aeroports = Aeroport::all();
        return view('terminals.edit', compact('terminal', 'aeroports'));
    }

    public function update(Request $request, Terminal $terminal)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:50',
            'aeroport_id' => 'required|exists:aeroports,id',
        ]);

        $terminal->update($validatedData);

        return redirect()->route('terminals.index')->with('success', 'Terminal mis à jour avec succès.');
    }

    public function destroy(Terminal $terminal)
    {
        $terminal->delete();
        return redirect()->route('terminals.index')->with('success', 'Terminal supprimé avec succès.');
    }
}
