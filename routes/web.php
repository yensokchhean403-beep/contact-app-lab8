<?php

use App\Services\Data;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('contacts.index');
});

Route::get('/contacts', function (Request $request) {
    $allContacts = collect(Data::$contacts_data ?? []);
    $companies_data = Data::$companies_data ?? [];
    $companyId = $request->query('company_id');

    $data = $companyId
        ? $allContacts->where('company_id', $companyId)->all()
        : $allContacts->all();

    return view('contacts.index', compact('data', 'companies_data', 'companyId'));
})->name('contacts.index');

Route::get('/contacts/create', function () {
    return view('contacts.create');
})->name('contacts.create');

Route::get('/contacts/{id}', function ($id) {
    $contactsData = Data::$contacts_data ?? [];
    abort_if(!array_key_exists($id, $contactsData), 404, 'Contact not found.');
    $data = $contactsData[$id];

    return view('contacts.show', compact('data'));
})->name('contacts.show');