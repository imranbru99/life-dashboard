<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('life_pulses', function (Blueprint $table) {
            $table->id();
            $table->date('week_of')->nullable();
            $table->string('work');
            $table->string('body');
            $table->string('people');
            $table->string('money');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('life_pulses');
    }
};
