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
        Schema::table('client_settings', function (Blueprint $table) {
            $table->string('consult_title')->nullable()->after('cta_text');
            $table->text('consult_text')->nullable()->after('consult_title');
            $table->string('consult_image_1')->nullable()->after('consult_text');
            $table->string('consult_image_2')->nullable()->after('consult_image_1');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('client_settings', function (Blueprint $table) {
            $table->dropColumn(['consult_title', 'consult_text', 'consult_image_1', 'consult_image_2']);
        });
    }
};
