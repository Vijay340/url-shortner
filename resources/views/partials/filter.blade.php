{{-- Date-interval filter + CSV download.
     Props: $action (GET target for the filter), $period, $downloadUrl --}}
<div class="flex items-center gap-2 d-flex">
    <form method="GET" action="{{ $action }}" class="flex items-center gap-2">
        <select name="period" onchange="this.form.submit()"
                class="border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
            @foreach (\App\Support\PeriodFilter::OPTIONS as $key => $label)
                <option value="{{ $key }}" @selected($period === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <noscript>
            <button type="submit" class="text-sm bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-md">Filter</button>
        </noscript>
    </form>
    <a href="{{ $downloadUrl }}"
       class="btn btn-primary rounded-md">
        Download
    </a>
</div>