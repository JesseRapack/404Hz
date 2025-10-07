<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;

class AlbumController extends Controller
{
    public function index()
    {
        $albuns = Album::all();
        return view('albums.index', compact('albuns'));
    }


    public function show($id)
    {
        $album = Album::with('musicas')->findOrFail($id);
        return view('album.show', compact('album'));
    }


}
