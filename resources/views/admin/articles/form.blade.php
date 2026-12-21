@extends('admin.layout', ['title' => $article->exists ? $article->title : 'New story'])

@php $v = fn ($k) => old($k, $article->$k); @endphp

@section('content')
<div class="crumb"><a href="{{ route('admin.articles.index') }}">Journal</a> / {{ $article->exists ? 'Edit' : 'New' }}</div>
<div class="top"><h1>{{ $article->exists ? $article->title : 'New story' }}</h1>@if ($article->exists)<a class="btn ghost" href="{{ route('journal.show', $article) }}" target="_blank" rel="noopener">View ↗</a>@endif</div>

<form method="post" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" class="form">
  @csrf @if ($article->exists) @method('PUT') @endif
  <div class="card"><div class="fg">
    <label class="fld w">Title<input name="title" value="{{ $v('title') }}" required data-slug-src>@error('title')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld">URL<input name="slug" value="{{ $v('slug') }}" required data-slug>@error('slug')<span class="err">{{ $message }}</span>@else<span class="hint">/journal/…</span>@enderror</label>
    <label class="fld">Kicker<input name="kicker" value="{{ $v('kicker') }}" required placeholder="Ride report, Culture, Tech…">@error('kicker')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld w">Excerpt<textarea name="excerpt" required style="min-height:80px">{{ $v('excerpt') }}</textarea><span class="hint">Shown on cards and on the homepage.</span>@error('excerpt')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld w">Story<textarea name="body" required style="min-height:340px">{{ $v('body') }}</textarea><span class="hint">Plain text. Leave an empty line between paragraphs.</span>@error('body')<span class="err">{{ $message }}</span>@enderror</label>
  </div></div>
  <div class="sticky"><div class="card">
    <label class="fld">Date<input type="date" name="published_on" value="{{ old('published_on', $article->published_on?->format('Y-m-d')) }}" required>@error('published_on')<span class="err">{{ $message }}</span>@enderror</label>
    <label class="fld" style="margin-top:12px">Illustration<select name="scene">@foreach (\App\Models\Article::SCENES as $k => $l)<option value="{{ $k }}" @selected($v('scene') === $k)>{{ $l }}</option>@endforeach</select><span class="hint">Also picks the products shown under the story.</span></label>
    @if ($article->exists)<div class="preview" style="aspect-ratio:16/10;margin-top:12px">{!! scene($article->scene) !!}</div>@endif
    <label class="chk" style="margin-top:12px"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published))> Published</label>
    <button class="btn" style="width:100%;margin-top:14px">{{ $article->exists ? 'Save story' : 'Create story' }}</button>
  </div></div>
</form>
@if ($article->exists)
<form method="post" action="{{ route('admin.articles.destroy', $article) }}" data-confirm="Delete this story?" style="margin-top:16px">@csrf @method('DELETE')<button class="btn danger">Delete story</button></form>
@endif
@endsection

@push('scripts')@include('admin.partials.slug-script')@endpush
