<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanAccess
{
    /**
     * Handle an incoming request.
     * Verifica se o membro tem acesso ao tipo de conteúdo
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $contentType): Response
    {
        $membro = auth('membro')->user();
        
        if (!$membro) {
            return redirect()->route('login');
        }
        
        // Verificar se membro está ativo
        if ($membro->status !== 'ativo') {
            return redirect()->route('member.home')->with('error', 'Seu acesso está inativo.');
        }
        
        // Verificar se o plano do membro permite acesso ao tipo de conteúdo
        $plano = $membro->plano;
        
        if (!$plano) {
            return redirect()->route('member.home')->with('error', 'Nenhum plano associado.');
        }
        
        $acessos = $plano->acesso ?? [];
        
        if (!in_array($contentType, $acessos)) {
            return redirect()->route('member.home')->with('error', 'Seu plano não inclui acesso a este conteúdo.');
        }

        return $next($request);
    }
}
