<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_service', function (Blueprint $table) {
            $table->foreignId('rental_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->decimal('price', 10, 2);
            $table->primary(['rental_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_service');
    }
};
