<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreShortUrlRequest;
use App\Support\PeriodFilter;

class ShortUrlController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $period = PeriodFilter::normalize($request->query('period'));

        $shortUrls = PeriodFilter::apply(
            ShortUrl::query()->visibleTo($user),
            $period
        )
            ->with(['user', 'client'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('short-urls.index', [
            'user' => $user,
            'shortUrls' => $shortUrls,
            'period' => $period,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('short-urls.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreShortUrlRequest $request)
    {
       if(auth()->user()->isSuperAdmin()){
            abort(403);
       }
       if($request->validated()){
        $validated = $request->validated();
        $user = $request->user();

        $shortUrl = ShortUrl::create([
            'code' => ShortUrl::generateUniqueCode(),
            'long_url' => $validated['long_url'],
            'company_id' => $user->company_id,
            'user_id' => $user->id,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('short_url_status', 'Short URL created: '.url('/s/'.$shortUrl->code));
       }
    }

    /**
     * Display the specified resource.
     */
    public function show(ShortUrl $shortUrl)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ShortUrl $shortUrl)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ShortUrl $shortUrl)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ShortUrl $shortUrl)
    {
        //
    }
    /**
     * Download the visible short URLs (respecting role scope and the selected
     * date interval) as a CSV file.
     */
    public function download(Request $request)
    {
       // dd('ddddaaasasasas');
        $user = $request->user();
        $period = PeriodFilter::normalize($request->query('period'));

        $query = PeriodFilter::apply(
            ShortUrl::query()->visibleTo($user),
            $period
        )->with(['user', 'client'])->latest();

        $filename = 'short-urls-'.$period.'-'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Short URL', 'Long URL', 'Hits', 'Created By', 'Company', 'Created On']);

            // Chunk to keep memory flat for large exports.
            $query->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $shortUrl) {
                    fputcsv($handle, [
                        url('/s/'.$shortUrl->code),
                        $shortUrl->long_url,
                        $shortUrl->hits,
                        $shortUrl->user?->name ?? '',
                        $shortUrl->client?->name ?? '',
                        $shortUrl->created_at->toDateTimeString(),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
    public function countHits($code){
        $shortUrl = ShortUrl::where('code', $code)->firstOrFail();

        // Atomic increment.
        $shortUrl->increment('hits');

        return redirect()->away($shortUrl->long_url);
    }
}
