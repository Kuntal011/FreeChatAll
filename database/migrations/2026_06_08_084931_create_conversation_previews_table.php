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
        Schema::create('conversation_previews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade'); // owner (current user)
            $table->foreignId('group_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade');
            $table->foreignId('conversation_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade');

            $table->enum('type', ['user', 'group', 'bot'])->default('user'); // user | group

            $table->foreignId('last_read_message_id')
                ->nullable()
                ->constrained('messages')
                ->nullOnDelete();
            $table->integer('unread_count')->default(0);
            $table->boolean('is_muted')->default(false);

            $table->timestamps();

            $table->index(['user_id', 'type']);
            $table->unique(['user_id', 'group_id']);
            $table->unique(['user_id', 'conversation_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversation_previews');
    }
};
