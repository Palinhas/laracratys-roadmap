<?php

use App\Models\Feature;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'public-list-features')->name('list');
Route::livewire('/features/{feature}', 'public-view-feature')->name('view-feature'); //features/{feature}

Route::get(uri: 'clickup', action: function () { // clickup

    $response = Http::withHeaders(headers: [
        'Authorization' => 'pk_38346676_IWZEBXAVWDM5YDO258KY70CW9ZPIABHG',
        'accept' => 'application/json',
    ])->get(url: 'https://api.clickup.com/api/v2/list/901708324873/task');

    return $response->json();
});