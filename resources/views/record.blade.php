@extends('layouts.app')

@section('content')
<section>
<a href="/{{ $list }}">All {{ $list }}</a>
@if($editing)
<h1>{{ $item->exists ? 'Edit' : 'Add' }} {{ Str::singular($list) }}</h1>
<form method="post" action="/{{ $list }}{{ $item->exists ? '/'.$item->id : '' }}">
@csrf
@if($item->exists) @method('PUT') @endif
@foreach($item::FIELDS as $key => $type)
<label for="{{ $key }}">{{ Str::headline($key) }}{{ $key === 'duration' ? ' (weeks)' : '' }}</label>
@php($value = old($key, $item->$key))
@if($type === 'select')
<select id="{{ $key }}" name="{{ $key }}">
@foreach(['Easy','Medium','Hard'] as $level)
<option @selected($value === $level)>{{ $level }}</option>
@endforeach
</select>
@elseif($type === 'textarea')
<textarea id="{{ $key }}" name="{{ $key }}">{{ $value }}</textarea>
@elseif($type === 'checkbox')
<input type="hidden" name="{{ $key }}" value="0">
<input id="{{ $key }}" name="{{ $key }}" type="checkbox" value="1" @checked($value)>
@else
<input id="{{ $key }}" type="{{ $type }}" name="{{ $key }}" value="{{ $value }}" @if($key === 'fee') step="0.01" @endif>
@endif
@endforeach
<div class="row"><button>Save</button></div>
</form>
@else
<h1>{{ $item->name }}</h1>
<dl>
@foreach($item::FIELDS as $key => $type)
<dt>{{ Str::headline($key) }}</dt>
<dd>{{ $type === 'checkbox' ? ($item->$key ? 'Yes' : 'No') : ($item->$key ?? '—') }}</dd>
@endforeach
@if($list === 'students')<dt>Age</dt><dd>{{ $item->age ?? '—' }}</dd>@endif
</dl>
<div class="row">
<a href="/{{ $list }}/{{ $item->id }}/edit">Edit</a>
<form method="post" action="/{{ $list }}/{{ $item->id }}" onsubmit="return confirm('Delete this record?')">
@csrf @method('DELETE')
<button class="danger">Delete</button>
</form>
</div>
@endif
</section>
@endsection
