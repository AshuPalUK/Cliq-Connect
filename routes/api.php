<?php

use App\Http\Controllers\Api\AnswerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\QuestionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('questions', [QuestionController::class, 'index']);
Route::post('save-answers', [QuestionController::class, 'saveAnswers']);

Route::get('fetch-user-answers', [AnswerController::class, 'fetchUserAnswers']);
