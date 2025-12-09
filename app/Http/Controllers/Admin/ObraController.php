<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obra;
use Illuminate\Http\Request;

class ObraController extends Controller
{
    public function index()
    {
        $obras = Obra::paginate(10);
        return view('admin.obra.index', compact('obras'));
    }

    public function create()
    {
        return view('admin.obra.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required',
            'artista' => 'required',
            'imagem' => 'required|url',
            'descricao' => 'nullable',
            'ano' => 'nullable|integer',
            'tecnica' => 'nullable',
        ]);
        
        $data['status'] = 'ativo';
        
        Obra::create($data);

        return redirect()->route('admin.obras.index')->with('success', 'Obra criada com sucesso!');
    }

    public function edit(Obra $obra)
    {
        return view('admin.obra.edit', compact('obra'));
    }

    public function update(Request $request, Obra $obra)
    {
        $data = $request->validate([
            'titulo' => 'required',
            'artista' => 'required',
            'imagem' => 'required|url',
            'descricao' => 'nullable',
            'ano' => 'nullable|integer',
            'tecnica' => 'nullable',
        ]);
        
        $obra->update($data);
        
        return redirect()->route('admin.obras.index')->with('success', 'Obra atualizada com sucesso!');
    }

    public function destroy(Obra $obra)
    {
        $obra->delete();
        return redirect()->route('admin.obras.index')->with('success', 'Obra removida com sucesso!');
    }
}
