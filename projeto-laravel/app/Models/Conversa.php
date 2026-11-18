<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversa extends Model
{
    protected $fillable = ['status', 'nome', 'telefone'];

    public function mensagens()
    {
        return $this->hasMany(ConversaMensagem::class);
    }
}
