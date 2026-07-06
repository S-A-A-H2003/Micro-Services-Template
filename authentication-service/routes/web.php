<?php

use App\Events\ExampleEvent;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Route;

Route::get('/authentication', function () {
    ExampleEvent::dispatch();
    return Http::get(env('CLIENT_SERVICE_URL') . '/client');
});
