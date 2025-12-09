<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        // Ambil tags milik user yang sedang login
        $tags = Tag::where('user_id', auth()->id())->latest()->get();
        return view('tags.index', compact('tags'));
    }

    public function create()
    {
        return view('tags.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
        ]);

        Tag::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
        ]);

        return redirect()->route('tags.index')->with('success', 'Tag baru berhasil ditambahkan.');
    }
}