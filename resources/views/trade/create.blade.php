@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 text-gray-200 flex flex-col items-center justify-center p-8">
    <div class="w-full max-w-lg bg-gray-800 rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-white mb-6 flex items-center gap-2">
            <i class="fa-solid fa-handshake text-green-400"></i>
            Create Trade Request
        </h1>
        <form method="POST" action="{{ route('trade.store') }}" class="space-y-6">
            @csrf
            <div>
                <label for="receiver_id" class="block font-semibold text-gray-300 mb-2">
                    <i class="fa-solid fa-user text-blue-400 mr-1"></i> Receiver
                </label>
                <select name="receiver_id" id="receiver_id" class="bg-gray-700 border border-gray-600 rounded px-4 py-2 w-full focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Select user...</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
                <input type="text" placeholder="Type user name or email..." class="mt-2 bg-gray-700 border border-gray-600 rounded px-4 py-2 w-full" oninput="filterDropdown(this, 'receiver_id')">
            </div>
            <script>
            function filterDropdown(input, selectId) {
                const filter = input.value.toLowerCase();
                const select = document.getElementById(selectId);
                for (let i = 0; i < select.options.length; i++) {
                    const option = select.options[i];
                    option.style.display = option.text.toLowerCase().includes(filter) ? '' : 'none';
                }
            }
            </script>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded shadow transition flex items-center gap-2 w-full justify-center">
                <i class="fa-solid fa-paper-plane"></i> Send Trade Request
            </button>
        </form>
    </div>
</div>
@endsection
