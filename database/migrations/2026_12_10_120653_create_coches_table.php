<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('coches', function (Blueprint $table) {
            $table->id();
            $table->string('marca');
            $table->string('modelo');
            $table->integer('anio');
            $table->decimal('precio', 12, 2);
            $table->integer('kilometros');
            $table->timestamps();
        });

        DB::table('coches')->insert([
            [
                'marca' => 'Toyota',
                'modelo' => 'Corolla Hybrid',
                'anio' => 2022,
                'precio' => 21450.00,
                'kilometros' => 38500,
            ],
            [
                'marca' => 'Seat',
                'modelo' => 'Leon FR',
                'anio' => 2021,
                'precio' => 18990.00,
                'kilometros' => 47200,
            ],
            [
                'marca' => 'Volkswagen',
                'modelo' => 'Golf GTI',
                'anio' => 2023,
                'precio' => 34900.00,
                'kilometros' => 24100,
            ],
            [
                'marca' => 'Renault',
                'modelo' => 'Clio TCe',
                'anio' => 2020,
                'precio' => 13950.00,
                'kilometros' => 61500,
            ],
            [
                'marca' => 'BMW',
                'modelo' => 'Serie 3 320d',
                'anio' => 2019,
                'precio' => 27600.00,
                'kilometros' => 79800,
            ],
            [
                'marca' => 'Tesla',
                'modelo' => 'Model 3 Long Range',
                'anio' => 2024,
                'precio' => 39900.00,
                'kilometros' => 12600,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coches');
    }
};
