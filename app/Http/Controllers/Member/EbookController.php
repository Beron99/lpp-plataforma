<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use Illuminate\Http\Request;

class EbookController extends Controller
{
    public function index()
    {
        $ebooks = Ebook::where('status', 'ativo')->get();
        return view('member.ebook.index', compact('ebooks'));
    }

    public function show(Ebook $ebook)
    {
        return view('member.ebook.show', compact('ebook'));
    }

    public function player(Ebook $ebook)
    {
        return view('member.ebook.player', compact('ebook'));
    }
}
