@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Notifications</h1>
    <ul class="list-disc pl-6">
        @foreach ($notifications as $notification)
            <li class="mb-2">
                <span class="font-semibold">{{ $notification->notification_type }}</span>: {{ $notification->message }}
                @if (!$notification->is_read)
                    <span class="text-xs text-red-500">(New)</span>
                @endif
            </li>
        @endforeach
    </ul>
</div>
@endsection
