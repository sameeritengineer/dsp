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
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->string('doctor_name');
            $table->string('specialization'); // Cardiologist, Dentist, etc.
            $table->integer('experience'); // years
            $table->string('qualification'); // e.g. MBBS, MD
            $table->text('bio')->nullable();
            $table->string('clinic_name')->nullable();
            $table->string('profile_image')->nullable(); // Doctor photo
            $table->text('about')->nullable(); // Detailed about section
            $table->timestamps();
            
            $table->unique('client_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_profiles');
    }
};
