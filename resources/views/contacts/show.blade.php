​@extends('layouts.main')

@section('content')
<main class="mx-auto max-w-3xl px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Contact Details</h1>
        <a href="{{ route('contacts.index') }}" class="text-sm text-cyan-700 underline">Back to List</a>
    </div>

    <div class="border border-gray-200 rounded p-6 space-y-2 text-sm">
        <p><strong>Name:</strong> {{ $data['name'] }}</p>
        <p><strong>Gender:</strong> {{ $data['gender'] }}</p>
        <p><strong>Email:</strong> {{ $data['email'] }}</p>
        <p><strong>Phone:</strong> {{ $data['phone'] }}</p>
        <p><strong>Company:</strong> {{ $data['company'] }}</p>
    </div>
</main>
@endsection