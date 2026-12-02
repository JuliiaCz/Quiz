<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;
use App\Http\Middleware\CheckPlayerName;

Route::get('/', function () {
    return view('start');
});

Route::middleware([CheckPlayerName::class])->group(function () {
    Route::get('/kategorie', [QuizController::class, 'kategorie']);
    Route::get('/quiz/bajki', [QuizController::class, 'bajki']);
    Route::get('/quiz/kraj', [QuizController::class, 'kraj']);
    Route::get('/quiz/marki', [QuizController::class, 'marki']);
    Route::post('/quiz/bajki/odpowiedz', [QuizController::class, 'sprawdzBajke']);
    Route::post('/quiz/bajki/nastepne', [QuizController::class, 'nastepnaBajka']);
    Route::post('/quiz/bajki/nowa', [QuizController::class, 'nowaGraBajki']);
    Route::post('/quiz/marki/odpowiedz', [QuizController::class, 'sprawdzMarke']);
    Route::post('/quiz/marki/nastepne', [QuizController::class, 'nastepnaMarka']);
    Route::post('/quiz/marki/nowa', [QuizController::class, 'nowaGraMarki']);
    Route::post('/quiz/kraj/odpowiedz', [QuizController::class, 'sprawdzKraj']);
    Route::post('/quiz/kraj/nastepne', [QuizController::class, 'nastepnyKraj']);
    Route::post('/quiz/kraj/nowa', [QuizController::class, 'nowaGraKraje']);
});

Route::post('/gracz', [QuizController::class, 'zapiszGracza']);