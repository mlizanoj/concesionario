<?php

use App\Models\Coche;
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

Route::get('/nivel1/coches/insertar', function () {
    $filas = DB::insert(
        'INSERT INTO coches (marca, modelo, anio, precio, kilometros, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
        ['Hyundai', 'Kona N', 2023, 32000.00, 18500]
    );

    return response()->json([
        'mensaje' => $filas ? 'Coche insertado correctamente' : 'No se pudo insertar el coche',
        'filas_afectadas' => $filas ? 1 : 0,
    ]);
});

Route::get('/nivel1/coches/actualizar/{id}/{valor}', function (int $id, float $valor) {
    $filas = DB::update(
        'UPDATE coches SET precio = ?, updated_at = NOW() WHERE id = ?',
        [$valor, $id]
    );

    return response()->json([
        'mensaje' => $filas === 1 ? 'Coche actualizado correctamente' : 'Coche no encontrado',
        'filas_afectadas' => $filas,
    ]);
});

Route::get('/nivel1/coches/eliminar/{id}', function (int $id) {
    $filas = DB::delete(
        'DELETE FROM coches WHERE id = ?',
        [$id]
    );

    return response()->json([
        'mensaje' => $filas === 1 ? 'Coche eliminado correctamente' : 'Coche no encontrado',
        'filas_afectadas' => $filas,
    ]);
});

Route::get('/nivel1/coches/{id}', function (int $id) {
    $coche = DB::select('SELECT * FROM coches WHERE id = ?', [$id]);

    return response()->json($coche);
});

Route::get('/nivel2/coches', function () {
    $coches = DB::table('coches')->get();

    return response()->json($coches);
});

Route::get('/nivel2/coches/filtro/{valor}', function (string $valor) {
    $coches = DB::table('coches')
        ->where('marca', $valor)
        ->get();

    return response()->json($coches);
});

Route::get('/nivel2/stats', function () {
    $stats = DB::table('coches')
        ->selectRaw('COUNT(*) AS count, AVG(precio) AS avg, MAX(precio) AS max, MIN(precio) AS min')
        ->first();

    return response()->json([
        'count' => (int) $stats->count,
        'avg' => (float) $stats->avg,
        'max' => (float) $stats->max,
        'min' => (float) $stats->min,
    ]);
});

Route::get('/nivel2/coches/buscar/{texto}', function (string $texto) {
    $coches = DB::table('coches')
        ->where('modelo', 'LIKE', '%'.$texto.'%')
        ->get();

    return response()->json($coches);
});

Route::get('/nivel2/coches/insertar', function () {
    $filas = DB::table('coches')->insert([
        'marca' => 'Kia',
        'modelo' => 'Ceed GT',
        'anio' => 2022,
        'precio' => 23850.00,
        'kilometros' => 33200,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'mensaje' => $filas ? 'Coche insertado correctamente' : 'No se pudo insertar el coche',
        'filas_afectadas' => $filas ? 1 : 0,
    ]);
});

Route::get('/nivel2/coches/actualizar/{id}/{valor}', function (int $id, float $valor) {
    $filas = DB::table('coches')
        ->where('id', $id)
        ->update([
            'precio' => $valor,
            'updated_at' => now(),
        ]);

    return response()->json([
        'mensaje' => $filas === 1 ? 'Coche actualizado correctamente' : 'Coche no encontrado',
        'filas_afectadas' => $filas,
    ]);
});

Route::get('/nivel2/coches/eliminar/{id}', function (int $id) {
    $filas = DB::table('coches')
        ->where('id', $id)
        ->delete();

    return response()->json([
        'mensaje' => $filas === 1 ? 'Coche eliminado correctamente' : 'Coche no encontrado',
        'filas_afectadas' => $filas,
    ]);
});

Route::get('/nivel2/coches/{id}', function (int $id) {
    $coche = DB::table('coches')
        ->where('id', $id)
        ->first();

    return response()->json($coche);
});

Route::get('/nivel3/coches', function () {
    return response()->json(Coche::all());
});

Route::get('/nivel3/coches/filtro/{valor}', function (string $valor) {
    $coches = Coche::where('marca', $valor)->get();

    return response()->json($coches);
});

Route::get('/nivel3/coches/insertar', function () {
    $coche = Coche::create([
        'marca' => 'Mazda',
        'modelo' => 'MX-5 Miata',
        'anio' => 2023,
        'precio' => 28500.00,
        'kilometros' => 14500,
    ]);

    return response()->json([
        'mensaje' => 'Coche insertado correctamente',
        'coche' => $coche,
    ]);
});

Route::get('/nivel3/coches/actualizar/{id}', function (int $id) {
    $coche = Coche::find($id);

    if (! $coche) {
        return response()->json(['mensaje' => 'Coche no encontrado'], 404);
    }

    $coche->precio = 29900.00;
    $coche->save();

    return response()->json([
        'mensaje' => 'Coche actualizado correctamente',
        'coche' => $coche,
    ]);
});

Route::get('/nivel3/coches/eliminar/{id}', function (int $id) {
    $coche = Coche::find($id);

    if (! $coche) {
        return response()->json(['mensaje' => 'Coche no encontrado'], 404);
    }

    $coche->delete();

    return response()->json([
        'mensaje' => 'Coche eliminado correctamente',
        'id' => $id,
    ]);
});

Route::get('/nivel3/coches/existe/{id}', function (int $id) {
    $coche = Coche::findOrFail($id);

    return response()->json($coche);
});

Route::get('/nivel3/coches/{id}', function (int $id) {
    $coche = Coche::find($id);

    return response()->json($coche);
});
