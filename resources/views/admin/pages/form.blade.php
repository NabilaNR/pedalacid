@extends('admin.layout', ['title' => $page->exists ? $page->title : 'New page'])

@section('content')
<div class="crumb"><a href="{{ route('admin.pages.index') }}">Help pages</a> / {{ $page->exists ? 'Edit' : 'New' }}</div>
<div class="top"><h1>{{ $page->exists ? $page->title : 'New page' }}</h1>@if ($page->exists)<a class="btn ghost" href="{{ route('info', $page) }}" target="_blank" rel="noopener">View ↗</a>@endif</div>

<form method="post" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" class="form">
  @csrf @if ($page->exists) @method('PUT') @endif
  <div class="card"><div class="fg">
    <label class="fld">Title<input name="title" value="{{ old('title', $page->title) }}" required data-slug-src>@error('title')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld">Menu label<input name="nav_label" value="{{ old('nav_label', $page->nav_label) }}" required maxlength="40">@error('nav_label')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld w">Content (HTML)<textarea class="code" name="body" required>{{ old('body', $page->body) }}</textarea>
      <span class="hint">Use &lt;p&gt;, &lt;h3&gt;, &lt;br&gt; and links. For FAQ questions: &lt;details class="ac"&gt;&lt;summary&gt;Question&lt;/summary&gt;&lt;div class="acb"&gt;Answer&lt;/div&gt;&lt;/details&gt;. Shipping amounts: {free_shipping}, {shipping_reg}, {shipping_exp}.@if ($page->key === 'size') The size tables are added below this text automatically.@endif</span>
      @error('body')<span class="err">{{ $message }}</span>@enderror</label>
  </div></div>
  <div class="sticky"><div class="card">
    @if ($page->exists && $page->isCore())
      <div class="fld">Address<span class="mono">/info/{{ $page->key }}</span><span class="hint">Linked from the footer, so the address is fixed.</span></div>
    @else
      <label class="fld">Address<input name="key" value="{{ old('key', $page->key) }}" required data-slug>@error('key')<span class="err">{{ $message }}</span>@else<span class="hint">/info/…</span>@enderror</label>
    @endif
    <label class="fld" style="margin-top:12px">Menu order<input type="number" name="position" min="0" value="{{ old('position', $page->position) }}"></label>
    <button class="btn" style="width:100%;margin-top:14px">{{ $page->exists ? 'Save page' : 'Create page' }}</button>
  </div></div>
</form>
@if ($page->exists && ! $page->isCore())
<form method="post" action="{{ route('admin.pages.destroy', $page) }}" data-confirm="Delete this page?" style="margin-top:16px">@csrf @method('DELETE')<button class="btn danger">Delete page</button></form>
@endif
@endsection

@push('scripts')@include('admin.partials.slug-script')@endpush
