<?php

use App\Models\Idea;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $ideas = Idea::query()
        ->when(request('status'),function ($query, $status) {
            $query->where('status',$status);
        })->get();

    return view('ideas', [
        'ideas' => $ideas,
    ]);
});

Route::post('/ideas', function (Request $req) {
    $idea = $req->idea;
    Idea::create([
        'description' => $idea,
        'status' => 'new',
    ]);

    return redirect('/');
});

Route::view('/about', 'about', [
    'greeting' => 'Helloooooooo!',
    'person' => request('name', 'def'),
]);
