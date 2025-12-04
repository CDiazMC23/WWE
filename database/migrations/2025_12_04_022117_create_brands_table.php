<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('color')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insertar las marcas por defecto
        DB::table('brands')->insert([
            ['name' => 'RAW', 'color' => '#CC0000', 'description' => 'Monday Night Raw', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'SmackDown', 'color' => '#0051CD', 'description' => 'Friday Night SmackDown', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ECW', 'color' => '#FFA500', 'description' => 'ECW', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('brands');
    }
};