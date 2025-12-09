<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\Audiobook;
use App\Models\Obra;
use App\Models\ProgressoLeitura;
use App\Models\ProgressoAudio;

class HomeController extends Controller
{
    public function index()
    {
        $membro = auth('membro')->user();
        
        // Conteúdos em progresso
        $progressoEbooks = ProgressoLeitura::where('membro_id', $membro->id)
            ->with('ebook')
            ->where('percentual', '<', 100)
            ->orderBy('updated_at', 'desc')
            ->take(2)
            ->get();
            
        $progressoAudiobooks = ProgressoAudio::where('membro_id', $membro->id)
            ->with('audiobook')
            ->where('percentual', '<', 100)
            ->orderBy('updated_at', 'desc')
            ->take(2)
            ->get();
        
        // Todos os conteúdos
        $ebooks = Ebook::where('status', 'ativo')->take(6)->get();
        $audiobooks = Audiobook::where('status', 'ativo')->take(6)->get();
        $obras = Obra::where('status', 'ativo')->take(6)->get();
        
        return view('member.home', compact(
            'membro',
            'progressoEbooks',
            'progressoAudiobooks',
            'ebooks',
            'audiobooks',
            'obras'
        ));
    }
}
