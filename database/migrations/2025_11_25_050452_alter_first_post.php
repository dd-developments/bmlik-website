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
        DB::table('posts')
            ->where('id', 1)
            ->update([
                'content' => DB::raw(
                    "REPLACE(content, '/public/images/posts', '/images/posts')"
                ),
            ]);
    }

    public function down(): void
    {
        // Revert: herstel opnieuw verkeerde pad
        DB::table('posts')
            ->where('id', 1)
            ->update([
                'content' => DB::raw(
                    "REPLACE(content, '/images/posts', '/public/images/posts')"
                ),
            ]);
    }


};
