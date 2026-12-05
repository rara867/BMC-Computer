@extends('layouts.admin')
@section('content')
<h1>{{ $title }}</h1>
<form class="f" method="post" action="{{ route('admin.settings.update', $group) }}">@csrf @method('PUT')
@foreach($fields as $key => [$label, $textarea])
<label>{{ $label }}</label>
@if($textarea)<textarea name="{{ $key }}" rows="{{ in_array($key, ['about', 'journey', 'solusi_body'], true) ? 5 : 3 }}">{{ old($key, $values[$key] ?? '') }}</textarea>
@else<input name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}" maxlength="250">@endif
@error($key)<div class="err">{{ $message }}</div>@enderror
@endforeach
<div style="margin-top:20px"><button class="btn">Simpan Perubahan</button></div>
</form>
@endsection
