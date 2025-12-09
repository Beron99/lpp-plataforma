<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\ProgressoLeitura;
use App\Models\ProgressoAudio;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    /**
     * Salvar progresso de leitura do ebook
     */
    public function saveEbookProgress(Request $request)
    {
        $data = $request->validate([
            'ebook_id' => 'required|exists:ebooks,id',
            'cfi' => 'nullable|string',
            'percentual' => 'required|numeric|min:0|max:100',
            'capitulo_atual' => 'nullable|integer',
            'pagina_atual' => 'nullable|integer',
        ]);
        
        $membro = auth('membro')->user();
        
        ProgressoLeitura::updateOrCreate(
            [
                'membro_id' => $membro->id,
                'ebook_id' => $data['ebook_id'],
            ],
            [
                'cfi' => $data['cfi'] ?? null,
                'percentual' => $data['percentual'],
                'capitulo_atual' => $data['capitulo_atual'] ?? null,
                'pagina_atual' => $data['pagina_atual'] ?? null,
                'ultimo_acesso' => now(),
            ]
        );
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Obter progresso de leitura do ebook
     */
    public function getEbookProgress(int $ebookId)
    {
        $membro = auth('membro')->user();
        
        $progresso = ProgressoLeitura::where('membro_id', $membro->id)
            ->where('ebook_id', $ebookId)
            ->first();
            
        return response()->json($progresso ?? ['percentual' => 0]);
    }
    
    /**
     * Salvar progresso de áudio do audiobook
     */
    public function saveAudioProgress(Request $request)
    {
        $data = $request->validate([
            'audiobook_id' => 'required|exists:audiobooks,id',
            'tempo_atual' => 'required|integer|min:0',
            'capitulo_atual' => 'nullable|integer',
            'percentual' => 'required|numeric|min:0|max:100',
        ]);
        
        $membro = auth('membro')->user();
        
        ProgressoAudio::updateOrCreate(
            [
                'membro_id' => $membro->id,
                'audiobook_id' => $data['audiobook_id'],
            ],
            [
                'tempo_atual' => $data['tempo_atual'],
                'capitulo_atual' => $data['capitulo_atual'] ?? null,
                'percentual' => $data['percentual'],
                'ultimo_acesso' => now(),
            ]
        );
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Obter progresso de áudio do audiobook
     */
    public function getAudioProgress(int $audiobookId)
    {
        $membro = auth('membro')->user();
        
        $progresso = ProgressoAudio::where('membro_id', $membro->id)
            ->where('audiobook_id', $audiobookId)
            ->first();
            
        return response()->json($progresso ?? ['tempo_atual' => 0, 'percentual' => 0]);
    }
}
