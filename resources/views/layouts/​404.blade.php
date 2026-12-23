@extends('layouts.main')

@section('content')
<main class="mx-auto max-w-2xl px-6 py-12 text-center">
    <h1 class="text-4xl font-bold mb-2">404</h1>
    <p class="text-gray-700 mb-6">{{ $exception->getMessage() ?: 'Contact not found.' }}</p>
    <a href="{{ route('contacts.index') }}" class="text-cyan-700 underline">Back to Contacts</a>
</main>
@endsection