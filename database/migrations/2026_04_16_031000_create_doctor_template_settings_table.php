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
        Schema::create('doctor_template_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade')->unique();
            $table->string('about_label')->nullable();
            $table->string('about_heading')->nullable();
            $table->string('services_label')->nullable();
            $table->string('services_heading')->nullable();
            $table->string('team_heading')->nullable();
            $table->string('testimonials_label')->nullable();
            $table->string('testimonials_heading')->nullable();
            $table->string('timings_heading')->nullable();
            $table->string('gallery_label')->nullable();
            $table->string('gallery_heading')->nullable();
            $table->string('faq_label')->nullable();
            $table->string('faq_heading')->nullable();
            $table->string('contact_label')->nullable();
            $table->string('contact_heading')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_template_settings');
    }
};
