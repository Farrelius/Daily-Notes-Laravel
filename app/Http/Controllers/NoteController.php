<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class NoteController extends Controller
{
  public function show(Note $note)
  {
      if ($note->user_id !== auth()->id()) {
          abort(403, 'Akses ditolak.');
      }

      $note->load('category', 'tags'); 
      
      return view('notes.show', compact('note'));
  }

  public function edit(Note $note)
  {
      if ($note->user_id !== auth()->id()) {
          abort(403, 'Akses ditolak.');
      }

      $categories = Category::where('user_id', auth()->id())->get();
      $tags = Tag::where('user_id', auth()->id())->get();
      
      $attachedTags = $note->tags->pluck('id')->toArray();

      return view('notes.edit', compact('note', 'categories', 'tags', 'attachedTags'));
  }

  public function update(Request $request, Note $note)
  {
      if ($note->user_id !== auth()->id()) {
          abort(403, 'Akses ditolak.');
      }

      $validated = $request->validate([
          'title' => 'required',
          'content' => 'required',
          'category_id' => 'required|exists:categories,id',
          'tags' => 'nullable|array',
      ]);

      $note->update([
          'category_id' => $validated['category_id'],
          'title' => $validated['title'],
          'content' => $validated['content'],
      ]);

      $note->tags()->sync($request->tags ?? []); 

      return redirect()->route('notes.index')->with('success', 'Catatan berhasil diperbarui!');
  }

  public function index()
  {
      $notes = Note::where('user_id', auth()->id())->with('category', 'tags')->latest()->get();
      return view('notes.index', compact('notes'));
  }
  
  public function create()
  {
      $categories = Category::where('user_id', auth()->id())->get();
      $tags = Tag::where('user_id', auth()->id())->get();

      return view('notes.create', compact('categories', 'tags'));
  }
  
  public function store(Request $request)
  {
      $validated = $request->validate([
        'title' => 'required',
        'content' => 'required',
        'category_id' => 'required|exists:categories,id',
        'tags' => 'array',
      ]);
  
      $note = Note::create([
        'user_id' => auth()->id(),
        'category_id' => $validated['category_id'],
        'title' => $validated['title'],
        'content' => $validated['content'],
        'note_date' => now(),
      ]);

      if ($request->has('tags')) {
        $note->tags()->attach($request->tags);
    }
  
      return redirect()->route('notes.index')->with('success', 'Catatan berhasil dibuat dan tag terlampir!');
  }
}
