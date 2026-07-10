<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // ↙️ Importation dyal HasMany

class post extends Model
{
    protected $fillable = ['user_id', 'content'];

    // Relation: Un post appartient à un seul utilisateur
    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class); 
    }

    // 🔗 HADI HEYA LI KANT NAQSAK BRO! (Un post a plusieurs commentaires)
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}