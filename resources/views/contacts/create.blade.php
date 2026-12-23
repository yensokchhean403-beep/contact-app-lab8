​@extends('layouts.main')

@section('content')
<main class="mx-auto max-w-3xl px-6 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">Add New Contact</h1>
        <a href="{{ route('contacts.index') }}" class="text-sm text-cyan-700 underline">Back to List</a>
    </div>

    <form action="#" method="POST" class="space-y-4 border border-gray-200 p-6 rounded">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Gender</label>
            <select name="gender" class="w-full border border-gray-300 rounded px-3 py-2">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Phone</label>
            <input type="text" name="phone" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Company</label>
            <input type="text" name="company" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>
        <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded">Save</button>
    </form>
</main>
@endsection