<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingsService;
use App\Support\DateFormat;
use Illuminate\View\View;

/**
 * Read-only view of the application settings that exist in Phase 1.
 * Editing and reorder-recipient management arrive with the Administration
 * screens; the values shown here come from the same service the app uses.
 */
class SettingsController extends Controller
{
    public function index(SettingsService $settings): View
    {
        return view('admin.settings', [
            'settings' => $settings->all(),
            'today' => DateFormat::format(now(), $settings->get('date_format')),
        ]);
    }
}
