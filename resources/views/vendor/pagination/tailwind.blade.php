@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center rounded-lg border border-[#E9E2D8] bg-[#F8F5EF] px-3.5 py-2 text-sm font-medium text-[#A6A196] cursor-default">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center rounded-lg border border-[#E9E2D8] bg-[#FFFDFA] px-3.5 py-2 text-sm font-medium text-[#514F48] shadow-sm transition hover:border-[#A64B2A]/40 hover:bg-[#F4EFE7] hover:text-[#A64B2A]">
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center rounded-lg border border-[#E9E2D8] bg-[#FFFDFA] px-3.5 py-2 text-sm font-medium text-[#514F48] shadow-sm transition hover:border-[#A64B2A]/40 hover:bg-[#F4EFE7] hover:text-[#A64B2A]">
                    Berikutnya
                </a>
            @else
                <span class="inline-flex items-center rounded-lg border border-[#E9E2D8] bg-[#F8F5EF] px-3.5 py-2 text-sm font-medium text-[#A6A196] cursor-default">
                    Berikutnya
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <p class="text-sm text-[#6B6960]">
                Menampilkan
                @if ($paginator->firstItem())
                    <span class="font-semibold text-[#292B27]">{{ $paginator->firstItem() }}</span>
                    –
                    <span class="font-semibold text-[#292B27]">{{ $paginator->lastItem() }}</span>
                @else
                    {{ $paginator->count() }}
                @endif
                dari
                <span class="font-semibold text-[#292B27]">{{ $paginator->total() }}</span>
                hasil
            </p>

            <span class="inline-flex -space-x-px overflow-hidden rounded-xl border border-[#E9E2D8] bg-[#FFFDFA] shadow-sm">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Sebelumnya" class="inline-flex items-center justify-center border-r border-[#E9E2D8] bg-[#F8F5EF] px-3 py-2 text-sm text-[#B8B2A6] cursor-default">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya" class="inline-flex items-center justify-center border-r border-[#E9E2D8] bg-[#FFFDFA] px-3 py-2 text-sm text-[#514F48] transition hover:bg-[#F4EFE7] hover:text-[#A64B2A]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="inline-flex items-center border-r border-[#E9E2D8] bg-[#FFFDFA] px-3.5 py-2 text-sm font-medium text-[#77766E]">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex items-center border-r border-[#A64B2A] bg-[#A64B2A] px-3.5 py-2 text-sm font-semibold text-white cursor-default">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="inline-flex items-center border-r border-[#E9E2D8] bg-[#FFFDFA] px-3.5 py-2 text-sm font-medium text-[#514F48] transition hover:bg-[#F4EFE7] hover:text-[#A64B2A]">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya" class="inline-flex items-center justify-center bg-[#FFFDFA] px-3 py-2 text-sm text-[#514F48] transition hover:bg-[#F4EFE7] hover:text-[#A64B2A]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Berikutnya" class="inline-flex items-center justify-center bg-[#F8F5EF] px-3 py-2 text-sm text-[#B8B2A6] cursor-default">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                @endif
            </span>
        </div>
    </nav>
@endif
