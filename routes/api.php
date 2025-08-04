<?php

use App\Http\Controllers\admin\AdminAuthController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\CourseController;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UploadController;
use App\Http\Middleware\AdminEnsureRoleIsValid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/sendSms', [AdminAuthController::class, 'sendSms']);
Route::middleware(AdminEnsureRoleIsValid::class)->group(function () {
    // 上传文件
    Route::post('/oss/upload', [UploadController::class, 'ossUpload']);
    // 上传视频到VOD
    Route::post('/vod/uploadVideo', UploadController::class . '@uploadVideo');
    // 课程管理
    Route::post('/admin/addCourse', [CourseController::class, 'addCourse']);
    Route::post('/admin/editCourse', [CourseController::class, 'editCourse']);
    Route::post('/admin/delCourse', [CourseController::class, 'delCourse']);
    Route::get('/admin/listCourse', [CourseController::class, 'listCourse']);
    // 课程-章节
    Route::post('/admin/addCourseChapter', [CourseController::class, 'addCourseChapter']);
    Route::post('/admin/editCourseChapter', [CourseController::class, 'editCourseChapter']);
    Route::post('/admin/delCourseChapter', [CourseController::class, 'delCourseChapter']);
    // 课程-章节-课时
    Route::post('/admin/addCourseChapterPeriod', [CourseController::class, 'addCourseChapterPeriod']);
    Route::post('/admin/editCourseChapterPeriod', [CourseController::class, 'editCourseChapterPeriod']);
    Route::post('/admin/delCourseChapterPeriod', [CourseController::class, 'delCourseChapterPeriod']);
    // banner管理
    Route::post('/admin/addBanner', [BannerController::class, 'addBanner']);
    Route::post('/admin/editBanner', [BannerController::class, 'editBanner']);
    Route::post('/admin/delBanner', [BannerController::class, 'delBanner']);
    Route::get('/admin/listBanner', [BannerController::class, 'listBanner']);
});
Route::get('/index', function () {
    return date('Y-m-d H:i:s');
});


Route::post('/login', [AuthController::class, 'login']);
Route::post('/sendLoginCode', [AuthController::class, 'sendLoginCode']);











Route::post('/upload', TestController::class . '@upload');
Route::get('/getVideo', TestController::class . '@getVideo');
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
