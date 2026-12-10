@props(['padding' => true])
<section {{ $attributes->class(['df-panel min-w-0 rounded-xl border border-hairline bg-surface', 'p-5' => $padding]) }}>{{ $slot }}</section>
