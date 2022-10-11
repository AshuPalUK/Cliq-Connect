<?php

use App\Http\Controllers\Api\AnswerController;
use App\Http\Controllers\Api\InterestController;
use App\Http\Controllers\Api\SignInController;
use App\Http\Controllers\Api\SignUpController;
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

Route::post('user/sign-in', [SignInController::class, 'login']);
Route::post('user/sign-up', [SignUpController::class, 'register']);

Route::get('questions', [QuestionController::class, 'index']);
Route::post('save-answers', [QuestionController::class, 'saveAnswers']);
Route::get('fetch-user-answers', [AnswerController::class, 'fetchUserAnswers']);

Route::get('interests', [InterestController::class, 'index']);
Route::post('save-user-interest', [InterestController::class, 'saveUserInterest']);
