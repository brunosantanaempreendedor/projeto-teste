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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'employer')) {
                $table->string('employer')->nullable()->after('department');
            }

            if (!Schema::hasColumn('users', 'post')) {
                $table->string('post')->nullable()->after('employer');
            }

            if (!Schema::hasColumn('users', 'post_date')) {
                $table->date('post_date')->nullable()->after('post');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['post_date', 'post', 'employer'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

