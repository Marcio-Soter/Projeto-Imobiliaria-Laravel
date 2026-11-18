<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversaMensagem extends Model
{
    protected $table = 'conversa_mensagens';

    protected $fillable = ['conversa_id', 'autor', 'texto'];

    public function conversa()
    {
        return $this->belongsTo(Conversa::class);
    }
}
