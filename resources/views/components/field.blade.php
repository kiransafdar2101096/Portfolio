@props(['name', 'label', 'value' => '', 'type' => 'text', 'required' => false])
@php($typed = $type === 'password' ? '' : old($name, $value))
<div class="field">
  <label for="{{ $name }}">{{ $label }}</label>
@if ($type === 'textarea' || $type === 'heading')
  <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $type === 'heading' ? 3 : 4 }}" @required($required)>{{ "\n".$typed }}</textarea>
  @if ($type === 'heading')
  <small>Press Enter for a new line. Put *stars* around words for the pink italic style.</small>
  @endif
@elseif ($type === 'image' || $type === 'pdf')
  @if ($value && $type === 'image')
  <img class="thumb" src="{{ asset($value) }}" alt="Current image">
  @elseif ($value)
  <a href="{{ asset($value) }}" target="_blank">Open current file</a>
  @endif
  <input id="{{ $name }}" name="{{ $name }}" type="file" accept="{{ $type === 'image' ? 'image/jpeg,image/png,image/webp' : 'application/pdf' }}" @required($required && ! $value)>
  <small>{{ $type === 'image' ? 'JPG, PNG or WebP' : 'PDF' }}, up to 5 MB.{{ $value ? ' Leave empty to keep the current one.' : '' }}</small>
@else
  <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $typed }}" @required($required) {{ $attributes }}>
@endif
</div>
