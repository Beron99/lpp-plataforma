<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Audiobook;
use Illuminate\Http\Request;

class AudiobookController extends Controller
{
    public function index()
    {
        $audiobooks = Audiobook::where('status', 'ativo')->get();
        return view('member.audiobook.index', compact('audiobooks'));
    }

    public function show(Audiobook $audiobook)
    {
        return view('member.audiobook.show', compact('audiobook'));
    }

    public function player(Audiobook $audiobook)
    {
        return view('member.audiobook.player', compact('audiobook'));
    }
}
