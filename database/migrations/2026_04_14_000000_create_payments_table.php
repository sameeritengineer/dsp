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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->integer('amount'); // in paise/cents for precision
            $table->string('payment_method')->nullable(); // UPI, Cash, Bank Transfer, etc.
            $table->string('reference')->nullable(); // Transaction ID or note
            $table->text('note')->nullable(); // Additional notes
            $table->timestamp('paid_at')->nullable(); // When payment was made
            $table->timestamps();

            $table->index('client_id');
            $table->index('paid_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
