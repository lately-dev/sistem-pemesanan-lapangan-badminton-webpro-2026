<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operating_hours', function (Blueprint $table) {
            $table->id();

            $table->unsignedTinyInteger('day_of_week');
            $table->time('open_time');
            $table->time('close_time');

            $table->boolean('is_open')->default(true);

            $table->timestamps();

            $table->unique('day_of_week');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operating_hours');
    }
};
