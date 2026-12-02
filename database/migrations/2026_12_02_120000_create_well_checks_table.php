<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('well_checks', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->boolean('slept_ok')->default(false);
            $table->boolean('moved')->default(false);
            $table->string('kind_act');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('well_checks');
    }
};
