<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Addition;

Route::get('/', function () {
    $history = Addition::latest()->take(5)->get();
    return view('welcome', ['history' => $history]);
});

Route::post('/add', function (Request $request) {
    $n1 = (float) $request->input('n1');
    $n2 = (float) $request->input('n2');
    $result = $n1 + $n2;

    // Save to DB
    $addition = new Addition();
    $addition->n1 = $n1;
    $addition->n2 = $n2;
    $addition->result = $result;
    $addition->save();

    $history = Addition::latest()->take(5)->get();

    return view('welcome', [
        'result' => $result,
        'n1' => $n1,
        'n2' => $n2,
        'history' => $history
    ]);
});