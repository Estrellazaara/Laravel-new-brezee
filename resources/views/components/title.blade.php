@props([
    'text' => "Default Title",
    'size' => "2xl"
])


<h1 class="text-{{ $size }} text-blue-500">{{ $text }}</h1>
