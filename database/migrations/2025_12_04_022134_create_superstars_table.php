<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('superstars', function (Blueprint $table) {
            $table->id();
            $table->string('ring_name');
            $table->string('real_name')->nullable();
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->integer('height')->nullable()->comment('Altura en cm');
            $table->integer('weight')->nullable()->comment('Peso en kg');
            $table->string('finisher')->nullable();
            $table->text('biography')->nullable();
            $table->enum('status', ['active', 'injured', 'suspended'])->default('active');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('superstars');
    }
};