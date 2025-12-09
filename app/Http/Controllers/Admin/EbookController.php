<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use Illuminate\Http\Request;

class EbookController extends Controller
{
    public function index()
    {
        $ebooks = Ebook::paginate(10);
        return view('admin.ebook.index', compact('ebooks'));
    }

    public function create()
    {
        return view('admin.ebook.create');
    }

    public function store(Request $request)
    {
        // Simple validation
        $data = $request->validate([
            'titulo' => 'required',
            'autor' => 'required',
            'capa' => 'required|url',
            // ... add all fields
        ]);
        
        // Add defaults for demo
        $data['arquivo_epub'] = 'demo.epub';
        $data['status'] = 'ativo';
        $data['paginas'] = 100;
        $data['ano_publicacao'] = 2024;
        
        Ebook::create($data);

        return redirect()->route('admin.ebooks.index')->with('success', 'Ebook criado com sucesso!');
    }

    public function edit(Ebook $ebook)
    {
        return view('admin.ebook.edit', compact('ebook'));
    }

    public function update(Request $request, Ebook $ebook)
    {
         $data = $request->validate([
            'titulo' => 'required',
            'autor' => 'required',
            'capa' => 'required|url',
        ]);
        
        $ebook->update($data);
        
        return redirect()->route('admin.ebooks.index')->with('success', 'Ebook atualizado com sucesso!');
    }

    public function destroy(Ebook $ebook)
    {
        $ebook->delete();
        return redirect()->route('admin.ebooks.index')->with('success', 'Ebook removido com sucesso!');
    }
}
