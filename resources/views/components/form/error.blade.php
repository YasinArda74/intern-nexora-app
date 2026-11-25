{{-- Validation messages for a field. Wildcards work too, e.g. name="parent_slugs.*". --}}
@props(['name'])

@foreach (\Illuminate\Support\Arr::flatten($errors->get($name)) as $message)
    <p {{ $attributes->class('text-xs text-danger') }} role="alert">{{ $message }}</p>
@endforeach
