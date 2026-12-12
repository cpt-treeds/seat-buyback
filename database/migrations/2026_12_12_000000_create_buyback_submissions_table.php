<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('buyback_submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('location', 120);
            $table->longText('raw_items');
            $table->json('items');
            $table->json('janice_payload');
            $table->decimal('market_total', 20, 2);
            $table->decimal('offer_total', 20, 2);
            $table->decimal('percentage', 6, 2);
            $table->string('status', 24)->default('pending')->index();
            $table->string('contract_reference')->nullable();
            $table->text('admin_note')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyback_submissions');
    }
};
