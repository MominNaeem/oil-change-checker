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
        Schema::create('oil_checks', function (Blueprint $table) {
            $table->id();
            $table->integer('current_odometer');
            $table->date('last_oil_change_date');
            $table->integer('last_oil_change_odometer');
            $table->boolean('needs_oil_change');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('oil_checks');
    }
};
