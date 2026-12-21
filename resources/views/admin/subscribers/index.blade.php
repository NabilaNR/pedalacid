@extends('admin.layout', ['title' => 'Newsletter'])

@section('content')
<div class="top"><div><h1>Newsletter</h1><p>{{ $subscribers->total() }} subscribers from the “Join the early group” form.</p></div><a class="btn" href="{{ route('admin.subscribers.export') }}">Export CSV</a></div>
<div class="tw"><table class="t" style="min-width:480px"><thead><tr><th>Email</th><th>Subscribed</th><th></th></tr></thead><tbody>
@forelse ($subscribers as $s)
  <tr><td>{{ $s->email }}</td><td>{{ $s->created_at->format('j M Y, H:i') }}</td>
    <td class="num"><form class="inline" method="post" action="{{ route('admin.subscribers.destroy', $s) }}" data-confirm="Remove {{ $s->email }} from the list?">@csrf @method('DELETE')<button class="btn danger sm">Remove</button></form></td></tr>
@empty
  <tr><td colspan="3" class="empty">No subscribers yet.</td></tr>
@endforelse
</tbody></table></div>
{{ $subscribers->links('admin.partials.pagination') }}
@endsection
