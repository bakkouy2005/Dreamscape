@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Item Catalog</h1>
    <table class="min-w-full bg-white border border-gray-200">
        <thead>
            <tr>
                <th class="px-4 py-2">Name</th>
                <th class="px-4 py-2">Type</th>
                <th class="px-4 py-2">Rarity</th>
                <th class="px-4 py-2">Required Level</th>
                <th class="px-4 py-2">Power</th>
                <th class="px-4 py-2">Speed</th>
                <th class="px-4 py-2">Durability</th>
                <th class="px-4 py-2">Magic Properties</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td class="border px-4 py-2">{{ $item->name }}</td>
                    <td class="border px-4 py-2">{{ $item->type }}</td>
                    <td class="border px-4 py-2">{{ $item->rarity }}</td>
                    <td class="border px-4 py-2">{{ $item->required_level }}</td>
                    <td class="border px-4 py-2">{{ $item->power }}</td>
                    <td class="border px-4 py-2">{{ $item->speed }}</td>
                    <td class="border px-4 py-2">{{ $item->durability }}</td>
                    <td class="border px-4 py-2">{{ $item->magic_properties }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
