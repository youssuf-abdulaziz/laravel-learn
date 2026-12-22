<?php

use App\Models\Idea;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home');

Route::get('/ideas', function () {
    $ideas = Idea::query()
        ->when(request('status'),function ($query, $status) {
            $query->where('status',$status);
        })->get();

    return view('ideas.index', [
        'ideas' => $ideas,
    ]);
});

Route::get('/ideas/{idea}', function (Idea $idea) {
    return view('ideas.show', [
        'idea' => $idea,
    ]);
});

Route::get('/ideas/{idea}/edit', function (Idea $idea) {
    return view('ideas.edit', [
        'idea' => $idea,
    ]);
});

Route::patch('/ideas/{idea}', function (Idea $idea) {
    $idea->update([
        'description'=> request('description')
    ]);
    
    return redirect("/ideas/{$idea->id}");
});

Route::post('/ideas', function (Request $req) {
    $newIdeaDescription = $req->description;
    Idea::create([
        'description' => $newIdeaDescription,
        'status' => 'new',
    ]);

    return redirect('/ideas');
});


Route::delete('/ideas/{idea}', function (Idea $idea) {
    $idea->delete();

    return redirect('/ideas');
});

Route::view('/about', 'about', [
    'greeting' => 'Helloooooooo!',
    'person' => request('name', 'def'),
]);
