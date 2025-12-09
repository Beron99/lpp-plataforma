<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Audiobook;
use Illuminate\Http\Request;

class AudiobookController extends Controller
{
    public function index()
    {
        $audiobooks = Audiobook::paginate(10);
        return view('admin.audiobook.index', compact('audiobooks'));
    }

    public function create()
    {
        return view('admin.audiobook.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required',
            'autor' => 'required',
            'narrador' => 'required',
            'capa' => 'required|url',
            'descricao' => 'nullable',
        ]);
        
        $data['arquivo_audio'] = 'demo.mp3';
        $data['status'] = 'ativo';
        $data['duracao'] = '01:00:00';
        $data['duracao_segundos'] = 3600;
        
        Audiobook::create($data);

        return redirect()->route('admin.audiobooks.index')->with('success', 'Audiobook criado com sucesso!');
    }

    public function edit(Audiobook $audiobook)
    {
        return view('admin.audiobook.edit', compact('audiobook'));
    }

    public function update(Request $request, Audiobook $audiobook)
    {
        $data = $request->validate([
            'titulo' => 'required',
            'autor' => 'required',
            'narrador' => 'required',
            'capa' => 'required|url',
            'descricao' => 'nullable',
        ]);
        
        $audiobook->update($data);
        
        return redirect()->route('admin.audiobooks.index')->with('success', 'Audiobook atualizado com sucesso!');
    }

    public function destroy(Audiobook $audiobook)
    {
        $audiobook->delete();
        return redirect()->route('admin.audiobooks.index')->with('success', 'Audiobook removido com sucesso!');
    }
}
