<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0041_record', function (Blueprint $table) {
            $table->id();
            $table->string('counter_name');
            $table->string('sku_code');
            $table->string('aisle_code');
            $table->date('sold_on')->nullable();
            $table->string('location_name');
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0041_record');
    }
};
