<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex('projects_status_dates_index');
            $table->index('status', 'projects_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex('projects_status_index');

            $table->index(
                ['status', 'start_date', 'end_date'],
                'projects_status_dates_index'
            );
        });
    }
};
