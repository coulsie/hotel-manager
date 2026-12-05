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
        if (!Schema::hasTable('issued_tickets')) {
            Schema::create('issued_tickets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('billing_id')->constrained('billings')->onDelete('cascade');
                $table->foreignId('event_ticket_id')->constrained('event_tickets')->onDelete('cascade');
                $table->string('ticket_code')->unique();
                $table->string('holder_name');
                $table->string('holder_phone');
                $table->string('holder_email')->nullable();
                $table->timestamp('scanned_at')->nullable();
                $table->timestamps();
            });
        }
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issued_tickets');
    }
};
