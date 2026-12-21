<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitorLogRequest;
use App\Models\VisitorLog;
use Illuminate\Http\Request;

class VisitorLogController extends Controller
{
    public function index(Request $request)
    {
        $search = (string) $request->query('q', '');

        $logs = VisitorLog::query()
            ->search($search)
            ->latest('visit_date')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('visitor_logs.index', compact('logs', 'search'));
    }

    public function create()
    {
        return view('visitor_logs.create');
    }

    public function store(StoreVisitorLogRequest $request)
    {
        $log = VisitorLog::create($request->validated());

        return redirect()
            ->route('visitor-logs.create')
            ->with('success', "Terima kasih, kunjungan atas nama {$log->visitor_name} telah tercatat.");
    }
}