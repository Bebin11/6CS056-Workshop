@extends('layouts.app')

@section('content')
<div class="row">
<h1>{{ ucfirst($list) }}</h1>
<a class="action" href="/{{ $list }}/create">Add {{ Str::singular($list) }}</a>
</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>{{ $list === 'students' ? 'Email' : 'Difficulty' }}</th>
                <th>{{ $list === 'students' ? 'Phone' : 'Weeks' }}</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="results" data-list="{{ $list }}">
        @forelse($records as $item)
            <tr data-id="{{ $item->id }}">
                <th scope="row">{{ $item->name }}</th>
                <td>{{ $list === 'students' ? $item->email : $item->difficulty }}</td>
                <td>{{ $list === 'students' ? $item->phone : $item->duration }}</td>
                <td><div class="actions">
                    <a href="{{ route($list.'.show', $item) }}">Details</a>
                    <a href="{{ route($list.'.edit', $item) }}">Edit</a>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="4">No records yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
