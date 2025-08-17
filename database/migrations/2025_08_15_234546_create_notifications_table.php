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
      Schema::create('notifications', function (Blueprint $table) {
            $table->id(); // auto-increment primary key
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Recipient
            $table->string('type'); // E.g., 'new_comment', 'new_post'
            $table->string('title')->nullable();
            $table->json('message'); // JSON for flexibility
            $table->string('related_entity_type')->nullable(); // Polymorphic type
            $table->unsignedBigInteger('related_entity_id')->nullable(); // Polymorphic ID
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
