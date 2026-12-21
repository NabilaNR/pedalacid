@extends('admin.layout', ['title' => $product->exists ? $product->name : 'New product'])

@php
    $v = fn ($k, $d = null) => old($k, $product->$k ?? $d);
    $colors = old('colors', $product->colors ?? []);
    $sizes = old('sizes', $product->sizes ?? []);
@endphp

@section('content')
<div class="crumb"><a href="{{ route('admin.products.index') }}">Products</a> / {{ $product->exists ? 'Edit' : 'New' }}</div>
<div class="top"><h1>{{ $product->exists ? $product->name : 'New product' }}</h1>
  @if ($product->exists)<div class="actions"><a class="btn ghost" href="{{ route('product', $product) }}" target="_blank" rel="noopener">View in store ↗</a></div>@endif
</div>

<form method="post" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="form" id="pform">
  @csrf @if ($product->exists) @method('PUT') @endif
  <div>
    <div class="card"><h2>Details</h2><div class="fg">
      <label class="fld w">Name<input name="name" value="{{ $v('name') }}" required class="{{ $errors->has('name') ? 'bad' : '' }}" data-slug-src>@error('name')<span class="err">{{ $message }}</span>@enderror</label>
      <label class="fld">Product code (URL)<input name="slug" value="{{ $v('slug') }}" required pattern="[a-z0-9]+(-[a-z0-9]+)*" class="{{ $errors->has('slug') ? 'bad' : '' }}" data-slug>@error('slug')<span class="err">{{ $message }}</span>@else<span class="hint">/products/<b data-slug-out>{{ $v('slug') ?: '…' }}</b></span>@enderror</label>
      <label class="fld">Price<div class="prefix"><span>Rp</span><input name="price" type="number" min="0" step="1000" value="{{ $v('price') }}" required></div>@error('price')<span class="err">{{ $message }}</span>@enderror</label>
      <label class="fld">Category<select name="category">@foreach (config('store.categories') as $c)<option @selected($v('category') === $c)>{{ $c }}</option>@endforeach</select></label>
      <label class="fld">For<select name="gender">@foreach (config('store.genders') as $k => $l)<option value="{{ $k }}" @selected($v('gender') === $k)>{{ $l }}</option>@endforeach</select></label>
      <label class="fld">Collection<select name="collection">@foreach (config('store.collections') as $k => $c)<option value="{{ $k }}" @selected($v('collection') === $k)>{{ $c['n'] }}</option>@endforeach</select></label>
      <label class="fld">Product type<select name="type" data-preview>@foreach (config('store.types') as $k => $l)<option value="{{ $k }}" @selected($v('type') === $k)>{{ $l }}</option>@endforeach</select><span class="hint">Sets the illustration, specifications and performance ratings.</span></label>
      <label class="fld w">Description<textarea name="description" required>{{ $v('description') }}</textarea>@error('description')<span class="err">{{ $message }}</span>@enderror</label>
      <label class="fld w">Material<input name="material" value="{{ $v('material') }}" required>@error('material')<span class="err">{{ $message }}</span>@enderror</label>
    </div></div>

    <div class="card"><h2>Variants</h2>
      <div class="fld">Colours <span class="hint">The first colour is shown in listings.</span>
        <div class="opts">@foreach (config('store.colors') as $k => $c)<label><input type="checkbox" name="colors[]" value="{{ $k }}" @checked(in_array($k, $colors)) data-preview><i class="dot" style="background:{{ $c['h'] }}"></i>{{ $c['n'] }}</label>@endforeach</div>
        @error('colors')<span class="err">{{ $message }}</span>@enderror
      </div>
      <div class="fld" style="margin-top:16px">Sizes
        <div class="opts">@foreach (config('store.all_sizes') as $s)<label><input type="checkbox" name="sizes[]" value="{{ $s }}" @checked(in_array($s, $sizes))>{{ $s }}</label>@endforeach</div>
        @error('sizes')<span class="err">{{ $message }}</span>@enderror
      </div>
    </div>
  </div>

  <div class="sticky">
    <div class="card">
      <div class="preview" id="preview">@if ($product->exists){!! art($product) !!}@endif</div>
      <p class="muted" style="font-size:12.5px;margin:10px 0 0">Preview of the illustration. Save to update it.</p>
    </div>
    <div class="card"><h2>Visibility</h2>
      <label class="chk"><input type="checkbox" name="is_new" value="1" @checked(old('is_new', $product->is_new))> Label as “New”</label>
      <label class="chk"><input type="checkbox" name="is_bestseller" value="1" @checked(old('is_bestseller', $product->is_bestseller))> Label as “Best seller”</label>
      <label class="fld" style="margin-top:10px">Sort order<input name="position" type="number" min="0" value="{{ $v('position', 0) }}"><span class="hint">Lower numbers appear first.</span></label>
      <button class="btn" style="width:100%;margin-top:16px">{{ $product->exists ? 'Save product' : 'Create product' }}</button>
    </div>
  </div>
</form>

@if ($product->exists)
<form method="post" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Delete {{ $product->name }}? It disappears from the store and from wishlists. Past orders are kept." style="margin-top:16px">
  @csrf @method('DELETE')<button class="btn danger">Delete product</button>
</form>
@endif
@endsection

@push('scripts')
<script>
// Suggest a URL code from the name for new products.
const src = document.querySelector('[data-slug-src]'), slug = document.querySelector('[data-slug]'), out = document.querySelector('[data-slug-out]');
let touched = !!slug.value;
slug.addEventListener('input', () => { touched = true; if (out) out.textContent = slug.value || '…'; });
src.addEventListener('input', () => { if (touched) return; slug.value = src.value.toLowerCase().normalize('NFKD').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''); if (out) out.textContent = slug.value || '…'; });
</script>
@endpush
