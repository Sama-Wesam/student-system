<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ViolationController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\NotificationController;

//  فحص السيرفر
Route::get('/health', fn() => ['status' => 'ok']);

//  الطلاب
Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/{id}', [StudentController::class, 'show']);
Route::post('/students', [StudentController::class, 'store']);
Route::put('/students/{id}', [StudentController::class, 'update']);
Route::delete('/students/{id}', [StudentController::class, 'destroy']);

//  الحضور/التأخير
Route::get('/attendance', [AttendanceController::class, 'index']);
Route::post('/attendance', [AttendanceController::class, 'store']);

//  المخالفات
Route::get('/violations', [ViolationController::class, 'index']);
Route::post('/violations', [ViolationController::class, 'store']);

//  الأرشيف
Route::post('/archive/{id}', [ArchiveController::class, 'archive']);
Route::post('/unarchive/{id}', [ArchiveController::class, 'unarchive']);
Route::get('/archives', [ArchiveController::class, 'index']);

//  الإشعارات (Placeholder)
Route::post('/notifications/send', [NotificationController::class, 'send']);
