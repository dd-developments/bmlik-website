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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();

            $table->longText('content');             // hoofd-inhoud (html/markdown)
            $table->boolean('published')->default(false)->index();
            $table->timestamp('published_at')->nullable()->index();

            $table->unsignedBigInteger('views')->default(0)->index();  // anonieme view-teller
            $table->unsignedInteger('likes_count')->default(0)->index(); // anonieme like-teller

            // MEDIA: door jullie mediamanager (geen kolom vereist). Als placeholder:
            $table->string('cover_image')->nullable();

            $table->timestamps();

            $table->index(['updated_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
