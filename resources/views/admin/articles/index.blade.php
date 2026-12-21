@extends('admin.layout', ['title' => 'Journal'])

@section('content')
<div class="top"><div><h1>Journal</h1><p>Stories on the Journal page. The newest published story is featured on the homepage.</p></div><a class="btn" href="{{ route('admin.articles.create') }}">+ New story</a></div>
<div class="tw"><table class="t"><thead><tr><th>Story</th><th>Kicker</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody>
@forelse ($articles as $a)
  <tr>
    <td><a class="rowlink" href="{{ route('admin.articles.edit', $a) }}">{{ $a->title }}</a><br><span class="mono muted">/journal/{{ $a->slug }}</span></td>
    <td>{{ $a->kicker }}</td>
    <td>{{ $a->dateLabel() }}</td>
    <td>@if ($a->is_published)<span class="bdg on">Published</span>@else<span class="bdg off">Draft</span>@endif</td>
    <td class="num"><a class="btn ghost sm" href="{{ route('journal.show', $a) }}" target="_blank" rel="noopener">View ↗</a></td>
  </tr>
@empty
  <tr><td colspan="5" class="empty">No stories yet.</td></tr>
@endforelse
</tbody></table></div>
{{ $articles->links('admin.partials.pagination') }}
@endsection
