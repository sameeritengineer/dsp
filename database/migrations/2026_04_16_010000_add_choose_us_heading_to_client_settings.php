<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('client_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('client_settings', 'choose_us_heading')) {
                $table->string('choose_us_heading')->nullable()->after('choose_us_items');
            }
            if (!Schema::hasColumn('client_settings', 'choose_us_description')) {
                $table->text('choose_us_description')->nullable()->after('choose_us_heading');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('client_settings', function (Blueprint $table) {
            if (Schema::hasColumn('client_settings', 'choose_us_description')) {
                $table->dropColumn('choose_us_description');
            }
            if (Schema::hasColumn('client_settings', 'choose_us_heading')) {
                $table->dropColumn('choose_us_heading');
            }
        });
    }
};
