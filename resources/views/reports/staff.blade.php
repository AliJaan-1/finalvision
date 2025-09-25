@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-xl font-bold mb-4">Staff Report</h2>
    <table class="table-auto w-full border">
        <thead>
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Name</th>
                <th class="border px-4 py-2">Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staff as $s)
                <tr>
                    <td class="border px-4 py-2">{{ $s->id }}</td>
                    <td class="border px-4 py-2">{{ $s->name }}</td>
                    <td class="border px-4 py-2">{{ $s->email }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
    