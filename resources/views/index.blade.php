@extends('layouts.app')

@section('content')
<div class="row">
<h1>{{ ucfirst($list) }}</h1>
<a class="action" href="/{{ $list }}/create">Add {{ Str::singular($list) }}</a>
</div>
<label hidden for="filter">Search {{ $list }}</label>
<input hidden id="filter" type="search" data-endpoint="{{ $list === 'students' ? '/students/data' : '/courses/search' }}">
<p id="message" role="status"></p>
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
                    <button hidden class="danger" data-delete="{{ $item->id }}">Delete</button>
                </div></td>
            </tr>
        @empty
            <tr><td colspan="4">No records yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@if($list === 'students')
<div class="row" id="pages" data-page="{{ $records->currentPage() }}">
@if($records->previousPageUrl())<a href="{{ $records->previousPageUrl() }}">Previous</a>@endif
<span>Page {{ $records->currentPage() }} of {{ $records->lastPage() }}</span>
@if($records->nextPageUrl())<a href="{{ $records->nextPageUrl() }}">Next</a>@endif
</div>
@endif
<dialog id="confirmation" aria-labelledby="delete-title" class="m-auto w-96 max-w-[90vw] rounded-lg bg-white p-6 shadow-xl backdrop:bg-slate-950/50"></dialog>
@endsection

@push('scripts')
<script type="module" src="{{ asset('register.js') }}"></script>
@endpush
