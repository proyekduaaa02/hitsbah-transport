<?php

namespace App\Http\Controllers;

use App\Models\InstallationService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $items = InstallationService::cachedAll();

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $needle = mb_strtolower($q);
            $items = $items->filter(fn (InstallationService $s) => str_contains(mb_strtolower((string) $s->nama), $needle));
        }

        $items = $items->values();
        $perPage = 9;
        $page = max(1, (int) $request->query('page', 1));
        $jasa = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('jasa.index', ['jasa' => $jasa]);
    }

    public function show(InstallationService $jasa): View
    {
        return view('jasa.show', [
            'jasa' => $jasa,
            'lainnya' => InstallationService::cachedAll()
                ->where('id_services', '!=', $jasa->id_services)
                ->take(3)
                ->values(),
        ]);
    }
}
