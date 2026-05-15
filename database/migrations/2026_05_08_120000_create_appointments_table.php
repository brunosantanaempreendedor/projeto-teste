<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();

            $table->string('user_profissional_id');
            $table->string('user_requested_id');
            $table->string('user_request_id');

            $table->text('reason')->nullable();
            $table->date('date');
            $table->time('time');

            $table->timestamps();

            $table->index('user_profissional_id');
            $table->index('user_requested_id');
            $table->index('user_request_id');
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
