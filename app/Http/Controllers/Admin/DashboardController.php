<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;

class DashboardController extends Controller
{
    public function index()
    {
        $accountId = auth()->user()->account_id;

        $trainings = Training::where('account_id', $accountId)
            ->withCount([
                'enrollments',
                'enrollments as completed_count' => fn ($q) => $q->whereNotNull('completed_at')->where('passed', true),
            ])
            ->orderBy('position')
            ->orderBy('title')
            ->get();

        $totals = [
            'trainings' => $trainings->count(),
            'enrollments' => $trainings->sum('enrollments_count'),
            'completed' => $trainings->sum('completed_count'),
        ];

        return view('admin.dashboard', compact('trainings', 'totals'));
    }
}
