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
        Schema::create('dossiers', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('pdf_path');              // bv. storage url of asset url
            $t->string('thumb_path')->nullable();// klein logo/beeld
            $t->text('excerpt')->nullable();     // korte beschrijving
            $t->string('source')->nullable();    // bv. 'Netwerk tegen Armoede'
            $t->date('published_at')->nullable();
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dossiers');
    }
};
