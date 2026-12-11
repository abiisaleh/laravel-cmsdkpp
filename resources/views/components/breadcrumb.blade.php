@props(['items' => []])

<nav aria-label="Breadcrumb" class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
    <ol class="flex flex-wrap items-center gap-2 text-xs text-charcoal/55">
        <li>
            <a href="{{ route('home') }}" class="font-semibold text-forest-emerald hover:text-leaf focus:outline-none focus:ring-2 focus:ring-ochre">
                Beranda
            </a>
        </li>
        @foreach ($items as $item)
            <li aria-hidden="true">/</li>
            <li>
                @if (! empty($item['href']))
                    <a href="{{ $item['href'] }}" class="font-semibold text-forest-emerald hover:text-leaf focus:outline-none focus:ring-2 focus:ring-ochre">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span aria-current="page" class="font-semibold text-charcoal">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
