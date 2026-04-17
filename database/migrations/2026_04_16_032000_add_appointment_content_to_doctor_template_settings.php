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
        Schema::table('doctor_template_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('doctor_template_settings', 'appointment_label')) {
                $table->string('appointment_label')->nullable()->after('contact_heading');
            }
            if (!Schema::hasColumn('doctor_template_settings', 'appointment_heading')) {
                $table->string('appointment_heading')->nullable()->after('appointment_label');
            }
            if (!Schema::hasColumn('doctor_template_settings', 'appointment_description')) {
                $table->text('appointment_description')->nullable()->after('appointment_heading');
            }
            if (!Schema::hasColumn('doctor_template_settings', 'appointment_point_1')) {
                $table->string('appointment_point_1')->nullable()->after('appointment_description');
            }
            if (!Schema::hasColumn('doctor_template_settings', 'appointment_point_2')) {
                $table->string('appointment_point_2')->nullable()->after('appointment_point_1');
            }
            if (!Schema::hasColumn('doctor_template_settings', 'appointment_point_3')) {
                $table->string('appointment_point_3')->nullable()->after('appointment_point_2');
            }
            if (!Schema::hasColumn('doctor_template_settings', 'appointment_submit_text')) {
                $table->string('appointment_submit_text')->nullable()->after('appointment_point_3');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('doctor_template_settings', function (Blueprint $table) {
            foreach ([
                'appointment_label',
                'appointment_heading',
                'appointment_description',
                'appointment_point_1',
                'appointment_point_2',
                'appointment_point_3',
                'appointment_submit_text',
            ] as $column) {
                if (Schema::hasColumn('doctor_template_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
