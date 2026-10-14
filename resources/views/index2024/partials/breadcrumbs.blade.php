@if (!$breadcrumbs->isEmpty())

    <nav class="b-breadcrumbs">
        @foreach ($breadcrumbs as $breadcrumb)

            @if(is_null($breadcrumb->url) || $loop->last)

                <span class="b-breadcrumbs__item b-breadcrumbs__item_current">
                    <span>{{ $breadcrumb->title }}</span>
                </span>

            @else

                <a class="b-breadcrumbs__item" href="{{ $breadcrumb->url }}">
                    <span>{{ $breadcrumb->title }}</span>
                </a>

            @endif

        @endforeach
    </nav>

    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbs->values()->map(function ($breadcrumb, $index) {
            return [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $breadcrumb->title,
                'item' => $breadcrumb->url
                    ? url($breadcrumb->url)
                    : url()->current(),
            ];
        })->toArray(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>

@endif