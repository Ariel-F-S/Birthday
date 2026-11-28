<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    $recipient = $request->query('to', 'Armelle'); 
    return view('birthday', compact('recipient'));
});