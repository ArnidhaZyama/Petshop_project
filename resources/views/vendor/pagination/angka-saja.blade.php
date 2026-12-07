@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman">
        <div class="pagination-angka">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pagination-titik">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pagination-angka-aktif"
                                  aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a class="pagination-angka-link"
                               href="{{ $url }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>
    </nav>
@endif