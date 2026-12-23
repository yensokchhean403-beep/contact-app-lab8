<?php

use App\Data;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('contacts.index');
});

Route::get('/contacts', function () {
    $data = Data::$contacts_data;
    return view('contacts.index')->with('data', $data);
})->name('contacts.index');

Route::get('/contacts/create', function () {
    return view('contacts.create');
})->name('contacts.create');

Route::get('/contacts/{id}', function ($id) {
    $contactsData = Data::$contacts_data;
    abort_if(!isset($contactsData[$id]), 404, 'Contact not found.');
    $data = $contactsData[$id];
    return view('contacts.show', compact('data'));
})->name('contacts.show');