<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lost_and_founds', function (Blueprint $table) {
            $table->engine = 'MyISAM';
            $table->id();
            $table->string('ticket_number', 50)->unique(); // Ex: OT-20261212-001 ou BAG-20261212-001
            $table->string('record_type', 20)->default('lost_item'); // lost_item (Objet trouvé) ou luggage (Consigne bagages)
            $table->string('item_name'); // Description courte : iPhone 15, Valise Samsonite noire, Sac à dos...
            $table->text('description')->nullable(); // Détails, contenu, marque, couleur
            $table->integer('baggage_count')->default(1); // Nombre de bagages (pour consigne)
            $table->string('location_found')->nullable(); // Chambre 104, Lobby, Restaurant, Bagagerie...
            $table->unsignedBigInteger('room_id')->nullable()->index();
            $table->unsignedBigInteger('customer_id')->nullable()->index();
            $table->string('guest_name')->nullable();
            $table->string('guest_phone', 50)->nullable();
            $table->string('guest_email', 191)->nullable();
            $table->string('found_by')->nullable(); // Nom de la femme de chambre ou réceptionniste
            $table->string('photo_path')->nullable();
            $table->string('status', 20)->default('stored'); // stored (Conservé/En consigne), returned (Restitué), donated (Remis aux autorités/donné)
            $table->timestamp('found_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->string('returned_to_name')->nullable();
            $table->string('returned_to_id_card')->nullable();
            $table->unsignedBigInteger('handled_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lost_and_founds');
    }
};
