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
        Schema::table('clients', function (Blueprint $table) {
            if (!Schema::hasColumn('clients', 'is_admin')) {
                $table->boolean('is_admin')->default(0)->after('remember_token');
            }
            if (!Schema::hasColumn('clients', 'parent_id')) {
                $table->foreignId('parent_id')->nullable()->after('is_admin')->constrained('clients')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (Schema::hasColumn('clients', 'parent_id')) {
                $table->dropConstrainedForeignId('parent_id');
            }
            if (Schema::hasColumn('clients', 'is_admin')) {
                $table->dropColumn('is_admin');
            }
        });
    }
};
