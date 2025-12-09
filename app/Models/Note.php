<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
  use HasFactory;
  protected $fillable = [
    'title', 
    'content', 
    'note_date', 
    'category_id', 
    'user_id'
  ];

  protected $casts = [
    'note_date' => 'date',
  ];

  public function user() {
    return $this->belongsTo(User::class);
  }

  public function category() {
      return $this->belongsTo(Category::class);
  }
  
  public function tags() {
      return $this->belongsToMany(Tag::class);
  }
}
