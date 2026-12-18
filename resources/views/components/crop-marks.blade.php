{{-- Tanda potong di empat sudut, seperti lembar cetak. tone: ink (latar putih) / paper (latar navy) --}}
@props(['tone' => 'ink'])
@php $c = $tone === 'paper' ? 'border-paper/40' : 'border-ink/40'; @endphp
<div aria-hidden="true" {{ $attributes->merge(['class' => 'pointer-events-none absolute inset-5']) }}>
    <span class="absolute top-0 left-0 size-5 border-t-2 border-l-2 {{ $c }}"></span>
    <span class="absolute top-0 right-0 size-5 border-t-2 border-r-2 {{ $c }}"></span>
    <span class="absolute bottom-0 left-0 size-5 border-b-2 border-l-2 {{ $c }}"></span>
    <span class="absolute right-0 bottom-0 size-5 border-r-2 border-b-2 {{ $c }}"></span>
</div>
