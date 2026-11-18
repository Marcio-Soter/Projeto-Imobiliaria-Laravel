<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('conversa_mensagens', function (Blueprint $table) {
        $table->id();
        $table->foreignId('conversa_id')->constrained('conversas')->cascadeOnDelete();
        $table->enum('autor', ['cliente', 'ia', 'atendente']);
        $table->text('texto');
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversa_mensagems');
    }
};
