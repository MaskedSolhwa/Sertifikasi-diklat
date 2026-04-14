{{-- 
    Custom Pagination View — RS Hermina Ciputat
    Simpan ke: resources/views/vendor/pagination/tailwind.blade.php
    Ini menggantikan pagination default Laravel yang pakai Tailwind+SVG
--}}
@if ($paginator->hasPages())
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;padding:4px 0;">
    <div style="font-size:0.8rem;color:var(--gray-500);">
        Menampilkan <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
        dari <strong>{{ $paginator->total() }}</strong> data
    </div>
    <div style="display:flex;align-items:center;gap:4px;">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span style="min-width:34px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:7px;border:1px solid var(--gray-200);background:var(--gray-50);color:var(--gray-300);font-size:0.82rem;font-weight:600;">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="min-width:34px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:7px;border:1px solid var(--gray-200);background:white;color:var(--gray-600);font-size:0.82rem;font-weight:600;text-decoration:none;transition:all 0.15s;" onmouseover="this.style.background='var(--green-100)';this.style.borderColor='var(--green-400)';this.style.color='var(--green-700)'" onmouseout="this.style.background='white';this.style.borderColor='var(--gray-200)';this.style.color='var(--gray-600)'">‹</a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="min-width:34px;height:32px;display:flex;align-items:center;justify-content:center;font-size:0.82rem;color:var(--gray-400);">…</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="min-width:34px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:7px;background:var(--green-600);color:white;font-size:0.82rem;font-weight:700;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="min-width:34px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:7px;border:1px solid var(--gray-200);background:white;color:var(--gray-600);font-size:0.82rem;font-weight:600;text-decoration:none;transition:all 0.15s;" onmouseover="this.style.background='var(--green-100)';this.style.borderColor='var(--green-400)';this.style.color='var(--green-700)'" onmouseout="this.style.background='white';this.style.borderColor='var(--gray-200)';this.style.color='var(--gray-600)'">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" style="min-width:34px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:7px;border:1px solid var(--gray-200);background:white;color:var(--gray-600);font-size:0.82rem;font-weight:600;text-decoration:none;transition:all 0.15s;" onmouseover="this.style.background='var(--green-100)';this.style.borderColor='var(--green-400)';this.style.color='var(--green-700)'" onmouseout="this.style.background='white';this.style.borderColor='var(--gray-200)';this.style.color='var(--gray-600)'">›</a>
        @else
            <span style="min-width:34px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:7px;border:1px solid var(--gray-200);background:var(--gray-50);color:var(--gray-300);font-size:0.82rem;font-weight:600;">›</span>
        @endif
    </div>
</div>
@endif
