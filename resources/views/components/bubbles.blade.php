{{-- Baris gelembung jawaban sebagai ornamen. $filled = opsi yang diisi (A-D) --}}
@props(['no' => null, 'filled' => null, 'tone' => 'ink'])
<div aria-hidden="true" {{ $attributes->merge(['class' => 'pointer-events-none flex items-center gap-2 font-mono text-[10px]']) }}>
    @if ($no)
        <span class="w-5 text-right opacity-50">{{ $no }}.</span>
    @endif
    @foreach (['A', 'B', 'C', 'D'] as $opsi)
        <span @class([
            'grid size-6 place-items-center rounded-full border-2',
            'border-accent bg-accent text-paper' => $filled === $opsi,
            'border-ink/20 text-ink/40' => $filled !== $opsi && $tone !== 'paper',
            'border-paper/30 text-paper/50' => $filled !== $opsi && $tone === 'paper',
        ])>{{ $opsi }}</span>
    @endforeach
</div>
