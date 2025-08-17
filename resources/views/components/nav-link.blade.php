

@props([
    'href',
    'current' => false,      // Untuk menentukan apakah link sedang aktif
    'underline' => false,     // Opsional: untuk menambahkan garis bawah (border-b)
])

@php
    // Base style untuk semua link
    $classes = 'block md:inline-flex items-center px-3 py-2 text-sm font-medium transition duration-150 ease-in-out ';

    // Tambahkan gaya berdasarkan kondisi aktif
    if ($current) {
        $classes .= 'bg-gray-900 text-white ';


    } else {
        $classes .= 'text-gray-300 hover:bg-gray-700 hover:text-white ';
    }

    // Opsional: jika ingin gaya underline
    if ($underline) {
        $classes .= $current
            ? 'border-b-2 border-indigo-400 '
            : 'border-b-2 border-transparent hover:border-gray-300 ';
    }
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => trim($classes)]) }}>
    {{ $slot }}
</a>
