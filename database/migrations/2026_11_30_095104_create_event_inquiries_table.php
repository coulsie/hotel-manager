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
    Schema::create('event_inquiries', function (Blueprint $table) {
        $table->id();
        $table->string('space_type', 100); // Salle de Séminaire, Coworking, Salle de Spectacle
        $table->date('event_date');
        $table->integer('guests_count')->default(20);
        $table->string('full_name', 191);
        $table->string('phone', 191);
        $table->string('email', 255)->nullable();
        $table->string('company_name', 191)->nullable();
        $table->text('details')->nullable();
        $table->string('status', 50)->default('pending'); // pending, contacted, confirmed, cancelled
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_inquiries');
    }
};
