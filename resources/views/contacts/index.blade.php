@extends('layouts.main')

@section('title', 'All Contacts')

@section('content')
    <main class="mx-auto max-w-6xl px-6 py-8">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-semibold">All Contacts</h1>
            <a href="{{ route('contacts.create') }}" class="rounded bg-green-700 px-4 py-2 text-sm text-white hover:bg-green-800">
                Add New Contact
            </a>
        </div>

        <div class="rounded border border-gray-200 bg-white">
            <div class="p-5">
                @include('contacts._company-filter')

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="border-b p-3">#</th>
                                <th class="border-b p-3">Name</th>
                                <th class="border-b p-3">Gender</th>
                                <th class="border-b p-3">Email</th>
                                <th class="border-b p-3">Phone</th>
                                <th class="border-b p-3">Company</th>
                                <th class="border-b p-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @each('contacts._contact', $data, 'contact', 'contacts._empty')
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
@endsection