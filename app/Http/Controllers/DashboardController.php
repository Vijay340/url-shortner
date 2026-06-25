<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\ShortUrl;
use App\Support\PeriodFilter;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
       //$user = $request->user();

        // $period = $request->get('period', 'today');

        // $shortUrlQuery = ShortUrl::query()->visibleTo($user);

        // // Simple filter
        // if ($period == 'today') {
        //      $shortUrlQuery->whereDate('created_at', today());
        // } elseif ($period == 'week') {
        //     $shortUrlQuery->where('created_at', '>=', now()->startOfWeek());
        // } elseif ($period == 'month') {
        //     $shortUrlQuery->whereMonth('created_at', now()->month);
        // }


        $user = $request->user();
        $period = PeriodFilter::normalize($request->query('period'));
//dd($period);
        // Role-scoped + period-filtered short URLs. We fetch a small preview
        // plus the total count so the view can render "Showing X of total Y".
        $shortUrlQuery = PeriodFilter::apply(
            ShortUrl::query()->visibleTo($user),
            $period
        );
//dd($shortUrlQuery);
        $shortUrlsTotal = $shortUrlQuery->count();
//dd($shortUrlsTotal);
        $shortUrls = $shortUrlQuery
        ->with(['user', 'client'])
        ->latest()
        ->limit(5)
        ->get();

       //dd($shortUrls);
        $companies = null;
        $companiesTotal = 0;

        if ($user->isSuperAdmin()) {
        $companiesTotal = client::count();
       // dd($companiesTotal);
        $companies = client::withCount(['users', 'shortUrls'])
            ->withSum('shortUrls', 'hits')
            ->latest()
            ->paginate(5);
        }
//dd($companies);
        $teamMembers = null;
        $teamMembersTotal = 0;

        if ($user->isAdmin()) {
           // dd($user->company_id);
            //dd($user);
        $teamMembersTotal = $user->client->users()->count();

        $teamMembers = $user->client->users()
            ->withCount('shortUrls')
            ->withSum('shortUrls', 'hits')
            ->latest()
            ->paginate(5);
           // dd($teamMembers);

        }

        return view('dashboard.index', compact(
                'user',
                'period',
                'shortUrls',
                'shortUrlsTotal',
                'companies',
                'companiesTotal',
                'teamMembers',
                'teamMembersTotal'
        ));

    }
}
