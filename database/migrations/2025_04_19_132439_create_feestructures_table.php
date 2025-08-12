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
        Schema::create('feestructures', function (Blueprint $table) {
            $table->id();
            $table->foreignID('classes_id')->constrained()->onDelete('cascade');
            $table->foreignID('fee_heads_id')->constrained()->onDelete('cascade');
            $table->foreignID('academicyears_id')->constrained()->onDelete('cascade');
            $table->string('month'); // e.g., "April"
            $table->decimal('amount', 8, 2);
            $table->enum('status', ['Paid', 'Unpaid'])->default('Unpaid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feestructures');
    }
};
