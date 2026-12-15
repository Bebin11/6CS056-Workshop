<x-shell>
<div class="row">
<h1>{{ ucfirst($list) }}</h1>
<a class="action" href="/{{ $list }}/create">Add {{ Str::singular($list) }}</a>
</div>
@forelse($records as $item)
<article class="row">
<div><strong>{{ $item->name }}</strong><br>{{ $item->email ?? $item->difficulty }}</div>
<a href="/{{ $list }}/{{ $item->id }}">Details</a>
<a href="/{{ $list }}/{{ $item->id }}/edit">Edit</a>
</article>
@empty
<p>No records yet.</p>
@endforelse
@if($list === 'students')
<div class="row" id="pages">
@if($records->previousPageUrl())<a href="{{ $records->previousPageUrl() }}">Previous</a>@endif
<span>Page {{ $records->currentPage() }} of {{ $records->lastPage() }}</span>
@if($records->nextPageUrl())<a href="{{ $records->nextPageUrl() }}">Next</a>@endif
</div>
@endif
</x-shell>
