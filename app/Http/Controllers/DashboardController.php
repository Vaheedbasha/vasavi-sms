<?php

namespace App\Http\Controllers;

use App\Services\DocumentNumberService;
use App\Services\SettingsService;
use App\Support\DateFormat;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Phase 1 landing page. Stock summaries, reorder alerts and approvals arrive
 * in later phases once the underlying tables exist; nothing is faked here.
 */
class DashboardController extends Controller
{
    public function __invoke(
        Request $request,
        SettingsService $settings,
        DocumentNumberService $numbers,
    ): View {
        $user = $request->user();

        return view('dashboard', [
            'user' => $user,
            'today' => DateFormat::format(now(), $settings->get('date_format')),
            'financialYear' => $numbers->financialYear(now()),
            'timezone' => $settings->get('timezone'),
            'lastLogin' => DateFormat::format($user->last_login_at, $settings->get('date_format')),
        ]);
    }
}
