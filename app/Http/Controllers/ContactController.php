<?php

namespace App\Http\Controllers;

use App\Services\Data;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $allContacts = Data::$contacts_data;
        $companies_data = Data::$companies_data;
        $companyId = $request->query('company_id');

        $data = $companyId
            ? array_filter($allContacts, fn ($contact) => (string) ($contact['company_id'] ?? '') === (string) $companyId)
            : $allContacts;

        return view('contacts.index', compact('data', 'companies_data', 'companyId'));
    }

    public function create(): View
    {
        return view('contacts.create');
    }

    public function show(string $id): View
    {
        $contactsData = Data::$contacts_data;

        abort_if(!isset($contactsData[$id]), 404, 'Contact not found.');

        $data = $contactsData[$id];

        return view('contacts.show', compact('data'));
    }
}