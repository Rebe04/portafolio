<?php

use App\Http\Controllers\Admin\ContactInfoController;
use App\Http\Controllers\Admin\ContactRequestController;
use App\Http\Controllers\Admin\EmailAccountController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\PostCategoryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ResourceCategoryController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::get('', [HomeController::class, 'index'])->name('admin.index');
Route::resource('skills', SkillController::class)->names('admin.skills');
Route::resource('posts', PostController::class)->names('admin.posts');
Route::resource('resources', ResourceController::class)->names('admin.resources');
Route::resource('service-categories', ServiceCategoryController::class)->names('admin.service-categories');
Route::resource('post-categories', PostCategoryController::class)->names('admin.post-categories');
Route::resource('resource-categories', ResourceCategoryController::class)->names('admin.resource-categories');
Route::resource('testimonials', TestimonialController::class)->names('admin.testimonials');
Route::resource('contact-requests', ContactRequestController::class)->except('create', 'store', 'edit', 'update')->names('admin.contact-requests');
Route::resource('contact-infos', ContactInfoController::class)->except('destroy')->names('admin.contact-infos');
Route::resource('tags', TagController::class)->names('admin.tags');
Route::resource('services', ServiceController::class)->names('admin.services');
Route::resource('jobs', JobController::class)->names('admin.jobs');
Route::get('jobs/{job}/images-upload', [JobController::class, 'imagesUpload'] )->name('admin.jobs.images-upload');
Route::post('jobs/{job}/files', [JobController::class, 'files'] )->name('admin.jobs.files');
Route::get('job-create-success', function(){
    return redirect()->route('admin.jobs.index')->with('info', 'Trabajo creado con éxito');
})->name('admin.jobs.job-create-success');
Route::resource('email-accounts', EmailAccountController::class)->except('update', 'show', 'edit')->names('admin.email-accounts');
