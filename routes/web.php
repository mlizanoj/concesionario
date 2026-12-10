<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/nivel1/coches', function () {
    $coches = DB::select('SELECT * FROM coches');

    return response()->json($coches);
});

Route::get('/nivel1/coches/filtro/{valor}', function (string $valor) {
    $coches = DB::select('SELECT * FROM coches WHERE marca = ?', [$valor]);

    return response()->json($coches);
});

Route::get('/nivel1/coches/baratos/{precio}', function (float $precio) {
    $coches = DB::select(
        'SELECT * FROM coches WHERE precio <= ? ORDER BY precio ASC',
        [$precio]
    );

    return response()->json($coches);
});

Route::get('/nivel1/coches/stats', function () {
    $stats = DB::select(
        'SELECT COUNT(*) AS total, AVG(precio) AS media FROM coches'
    )[0];

    return response()->json([
        'total' => (int) $stats->total,
        'media' => (float) $stats->media,
    ]);
});

Route::get('/nivel1/coches/{id}', function (int $id) {
    $coche = DB::select('SELECT * FROM coches WHERE id = ?', [$id]);

    return response()->json($coche);
});
