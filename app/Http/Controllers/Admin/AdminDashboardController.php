<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\SettingController;
use App\Models\Metric;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends SettingController
{
    /**
     * Create a new controller instance.
     */
    public function __construct(Request $request)
    {
        Inertia::share('category', 'admin');

        parent::__construct($request);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        $validated = $request->validate([
            'period' => [
                'sometimes',
                'integer',
                'in:1,2,3',
                function ($attribute, $value, $fail) {
                    if (! auth()->check()) {
                        $fail('Unauthenticated');
                    }

                    if (! auth()->user()->hasRole('admin')) {
                        $fail('Restricted access');
                    }
                },
            ],
        ]);

        $end = Carbon::today()->subDays(($validated['period'] ?? 0) * 7);
        $period = CarbonPeriod::create($end->copy()->subDays(6), $end);

        return Inertia::render('Setting/Admin/Dashboard', [
            'labels' => collect($period)
                ->map(fn ($date) => $date->format('M j')),
            'data' => Metric::getData($period) ?: collect(['Returning Players', 'New Players'])
                ->map(fn ($label) => [
                    'label' => $label,
                    'data' => collect($period)->map(fn () => 0)->all(),
                ])->all(),
            'period' => (int) $request->query('period'),
            'weeks' => collect(range(0, 3))->map(function ($offset) {
                $end = Carbon::today()->subDays($offset * 7);

                return [
                    'value' => $offset ?: null,
                    'label' => $end->copy()->subDays(6)->format('M j').' - '.$end->format('M j'),
                ];
            })->all(),
        ] + $this->metadata());
    }
}
