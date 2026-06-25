{{-- "Showing X of total Y" with an optional View All button.
     Props: $shown, $total, $viewAllUrl (optional) --}}
<div class="mt-4 flex items-center justify-between text-sm text-gray-500">
    <span>Showing {{ $shown }} of total {{ $total }}</span>
    @if (!empty($viewAllUrl ?? null))
        <a href="{{ $viewAllUrl }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-3 py-1 rounded-md">
            View All
        </a>
    @endif
</div>