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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt', 600)->nullable();
            $table->longText('body')->nullable(); // Je kan hier ook Markdown in kwijt
            $table->string('cover_image')->nullable(); // bv. storage/app/public/... of resources/images/...
            $table->string('pdf_url')->nullable();
            $table->string('external_url')->nullable();
            $table->tinyInteger('status')->default(1); // 0=draft, 1=published
            $table->timestamp('published_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
