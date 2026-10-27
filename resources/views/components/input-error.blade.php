@props(['messages', 'id' => null, 'bootstrap' => false])

@php
    // Laravel's $errors->get('key') returns an array.
// This ensures we get the first string message regardless of input type.
$message = is_array($messages) ? $messages[0] ?? null : $messages;

$errorClass = $bootstrap ? 'invalid-feedback text-danger d-block mb-2' : 'text-red-600 text-sm mt-1 block';
@endphp

@if ($message)
    <small id="{{ $id }}" {{ $attributes->merge(['class' => $errorClass]) }}>
        {{ $message }}
    </small>
@endif
