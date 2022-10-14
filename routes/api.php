<?php

use App\Http\Controllers\Api\AnswerController;
use App\Http\Controllers\Api\InterestController;
use App\Http\Controllers\Api\PreferenceController;
use App\Http\Controllers\Api\SignInController;
use App\Http\Controllers\Api\SignUpController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\TwilioController;
use App\Http\Controllers\Api\UserController;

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

//Twilio
Route::post('mobile/sendOTP', [UserController::class, 'create']);
Route::post('mobile/verify', [UserController::class, 'verify']);

Route::middleware('auth:api')->group(function () {
    //Question
    Route::post('questions', [QuestionController::class, 'index']);
    Route::post('save-answers', [QuestionController::class, 'saveAnswers']);
    Route::post('fetch-user-answers', [AnswerController::class, 'fetchUserAnswers']);

    //Interest
    Route::post('interests', [InterestController::class, 'index']);
    Route::post('save-user-interest', [InterestController::class, 'saveUserInterest']);

    //User preference
    Route::get('user-preference', [PreferenceController::class, 'index']);
    Route::post('save-user-preference', [PreferenceController::class, 'saveUserPreference']);
});
