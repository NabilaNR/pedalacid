@extends('admin.layout', ['title' => 'Help pages'])

@section('content')
<div class="top"><div><h1>Help pages</h1><p>Pages under Help in the footer: about, contact, shipping, FAQ and more.</p></div><a class="btn" href="{{ route('admin.pages.create') }}">+ New page</a></div>
<div class="tw"><table class="t" style="min-width:520px"><thead><tr><th>Page</th><th>Menu label</th><th>Address</th><th class="num">Order</th><th></th></tr></thead><tbody>
@foreach ($pages as $pg)
  <tr>
    <td><a class="rowlink" href="{{ route('admin.pages.edit', $pg) }}">{{ $pg->title }}</a>@if ($pg->isCore()) <span class="bdg off" title="Linked from the footer">Footer</span>@endif</td>
    <td>{{ $pg->nav_label }}</td>
    <td class="mono muted">/info/{{ $pg->key }}</td>
    <td class="num muted">{{ $pg->position }}</td>
    <td class="num"><a class="btn ghost sm" href="{{ route('info', $pg) }}" target="_blank" rel="noopener">View ↗</a></td>
  </tr>
@endforeach
</tbody></table></div>
@endsection
