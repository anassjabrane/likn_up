<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // ↙️ Importation s7i7a

class post extends Model
{
    protected $fillable = ['user_id', 'content'];

    // Relation: Un post appartient à un seul utilisateur
    public function user(): BelongsTo // ↙️ B capital B o T
    {
        return $this->belongsTo(User::class); // ↙️ belongsTo b lowercase 'b' o capital 'T'
    }
}