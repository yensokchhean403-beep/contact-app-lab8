@extends('layouts.main')

@section('content')
<main class="mx-auto max-w-6xl px-6 py-8">
    <h1 class="text-2xl font-semibold mb-4">All Contacts</h1>
    <table class="w-full border border-gray-200 text-left text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 border-b">#</th>
                <th class="p-3 border-b">Name</th>
                <th class="p-3 border-b">Gender</th>
                <th class="p-3 border-b">Email</th>
                <th class="p-3 border-b">Phone</th>
                <th class="p-3 border-b">Company</th>
                <th class="p-3 border-b">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $key => $contact)
            <tr>
                <td class="p-3 border-b">{{ $key }}</td>
                <td class="p-3 border-b">{{ $contact['name'] }}</td>
                <td class="p-3 border-b">{{ $contact['gender'] }}</td>
                <td class="p-3 border-b">{{ $contact['email'] }}</td>
                <td class="p-3 border-b">{{ $contact['phone'] }}</td>
                <td class="p-3 border-b">{{ $contact['company'] }}</td>
                <td class="p-3 border-b">
                    <a href="{{ route('contacts.show', ['id' => $key]) }}" class="text-cyan-700 underline">Show</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</main>
@endsection