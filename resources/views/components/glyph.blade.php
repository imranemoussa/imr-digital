@props(['name', 'stroke' => 1.75])
{!! \App\Support\IconLibrary::svg($name, $attributes->get('class', ''), (float) $stroke) !!}
