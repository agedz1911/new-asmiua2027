<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::homepage')->name('homepage');
Route::livewire('/welcome-message', 'pages::welcome-message')->name('welcome-message');
Route::livewire('/faculties', 'pages::faculties')->name('faculties');
Route::livewire('/committee', 'pages::committee')->name('committee');
Route::livewire('/important-dates', 'pages::important-dates')->name('important-dates');
Route::livewire('/registration-accommodation', 'pages::registration')->name('reg&acc');
Route::livewire('/program-at-glance', 'pages::at-glance')->name('at-glance');
Route::livewire('/program-details/{session}', 'pages::schedule')->name('schedule');
Route::livewire('/topics', 'pages::topics')->name('topics');
Route::livewire('/submission-abstract', 'pages::submission-abstract')->name('submission-abstract');
Route::livewire('/contact', 'pages::contact')->name('contact');
Route::livewire('/venue', 'pages::venue')->name('venue');
Route::livewire('/visiting', 'pages::visiting')->name('visiting');
Route::livewire('/become-sponsors', 'pages::become-sponsor')->name('become-sponsors');
Route::livewire('/sponsors', 'pages::sponsor')->name('sponsors');