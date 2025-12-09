<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membro;
use App\Models\Plano;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MembroController extends Controller
{
    public function index()
    {
        $membros = Membro::with('plano')->paginate(10);
        return view('admin.membro.index', compact('membros'));
    }

    public function create()
    {
        $planos = Plano::where('status', 'ativo')->get();
        return view('admin.membro.create', compact('planos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required',
            'email' => 'required|email|unique:membros',
            'telefone' => 'required',
            'plano_id' => 'required|exists:planos,id',
            'senha' => 'required|min:6',
        ]);
        
        $data['senha'] = Hash::make($data['senha']);
        $data['status'] = 'ativo';
        $data['data_compra'] = now();
        
        Membro::create($data);

        return redirect()->route('admin.membros.index')->with('success', 'Membro criado com sucesso!');
    }

    public function show(Membro $membro)
    {
        $membro->load('plano');
        return view('admin.membro.show', compact('membro'));
    }

    public function edit(Membro $membro)
    {
        $planos = Plano::where('status', 'ativo')->get();
        return view('admin.membro.edit', compact('membro', 'planos'));
    }

    public function update(Request $request, Membro $membro)
    {
        $data = $request->validate([
            'nome' => 'required',
            'email' => 'required|email|unique:membros,email,' . $membro->id,
            'telefone' => 'required',
            'plano_id' => 'required|exists:planos,id',
            'status' => 'required|in:ativo,inativo,pendente',
        ]);
        
        if ($request->filled('senha')) {
            $data['senha'] = Hash::make($request->senha);
        }
        
        $membro->update($data);
        
        return redirect()->route('admin.membros.index')->with('success', 'Membro atualizado com sucesso!');
    }

    public function destroy(Membro $membro)
    {
        $membro->delete();
        return redirect()->route('admin.membros.index')->with('success', 'Membro removido com sucesso!');
    }
}
