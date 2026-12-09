<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referrers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 50)->default('agence'); // agence, guide, chauffeur, rabatteur, partenaire
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->decimal('default_commission_rate', 5, 2)->default(10.00); // Ex: 10.00 %
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('referral_commissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('referrer_id')->index();
            $table->string('source_type', 50)->default('reservation'); // reservation, conference, manual
            $table->unsignedBigInteger('source_id')->nullable()->index();
            $table->string('reference_label'); // Ex: RES-00012 (Chambre 104)
            $table->decimal('base_amount', 12, 2); // Montant de la prestation
            $table->decimal('commission_rate', 5, 2); // Taux appliqué (%)
            $table->decimal('commission_amount', 12, 2); // Montant dû à l'apporteur
            $table->string('status', 30)->default('pending'); // pending, paid, cancelled
            $table->string('payment_method', 50)->nullable();
            $table->string('expense_voucher')->nullable(); // Lien vers le bon de dépense DEP-...
            $table->timestamp('paid_at')->nullable();
            $table->unsignedBigInteger('paid_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_commissions');
        Schema::dropIfExists('referrers');
    }
};
