<h2 id="delete-title">Delete {{ Str::singular($list) }}?</h2>
<p class="mt-3 break-words">This will permanently remove <strong>{{ $item->name }}</strong>.</p>
<form method="post" action="{{ route($list.'.destroy', $item) }}">
    @csrf
    @method('DELETE')
    <p role="alert"></p>
    <div class="row">
        <button type="button" data-cancel autofocus>Cancel</button>
        <button class="danger" type="submit">Confirm delete</button>
    </div>
</form>
