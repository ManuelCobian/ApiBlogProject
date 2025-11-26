<?php

use App\Models\Task;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/prueba', function () {
    /*$task = new Task();
    $task->body = "Prueba de tarea";
    $task->user_id = 1;
    $task->save();
    return $task;*/
    $data = [
        'body' => "Prueba de Tarea 2",
        'user_id' => 1,
        'paid' => true
    ];
    $task = Task::create($data);
    return $task;
});
