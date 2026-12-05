@if ($paginator->hasPages())
    <nav class="paginasi">
        @if ($paginator->onFirstPage())
            <span class="halaman nonaktif">« Sebelumnya</span>
        @else
            <a class="halaman" href="{{ $paginator->previousPageUrl() }}">« Sebelumnya</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="halaman nonaktif">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="halaman aktif">{{ $page }}</span>
                    @else
                        <a class="halaman" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="halaman" href="{{ $paginator->nextPageUrl() }}">Berikutnya »</a>
        @else
            <span class="halaman nonaktif">Berikutnya »</span>
        @endif
    </nav>
@endif