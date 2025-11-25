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
        Schema::create('reservations', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->string('title')->nullable(); // bv. “Reservatie Grote Zaal - Naam”
            $t->dateTimeTz('start_at');
            $t->dateTimeTz('end_at');
            $t->string('timezone')->default('Europe/Brussels');

            // Aanvrager
            $t->string('name');
            $t->string('email');
            $t->string('phone')->nullable();

            $t->text('message')->nullable();

            // Status & sync
            $t->string('status')->default('pending'); // pending|approved|rejected|canceled|tentative
            $t->string('google_event_id')->nullable();
            $t->string('google_calendar_id')->nullable(); // vul vanuit config
            $t->timestampTz('synced_at')->nullable();

            // Optioneel (later handig)
            $t->boolean('consent_contact')->default(false);
            $t->unsignedInteger('attendees')->nullable();
            $t->unsignedInteger('estimated_price_cents')->nullable(); // voor offertes
            $t->string('source')->default('website');
            $t->ipAddress('created_by_ip')->nullable();

            $t->timestamps();
            $t->softDeletes();

            $t->index(['start_at','end_at']);
            $t->unique('google_event_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
