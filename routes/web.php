<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-order', function () {

    $client = new \GuzzleHttp\Client();

    $response = $client->post(
        'http://127.0.0.1:8000/api/v1/orders',
        [
            'json' => [
                'product_id' => 1,
                'quantity' => 2
            ]
        ]
    );

    return $response->getBody()->getContents();
});