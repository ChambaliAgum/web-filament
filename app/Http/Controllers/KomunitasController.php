<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KomunitasController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'deskripsi' => 'nullable',
    ]);

    Komunitas::create([
        'user_id' => auth()->id(),
        'nama' => $request->nama,
        'deskripsi' => $request->deskripsi,
    ]);

    return redirect('/admin');
}

}
