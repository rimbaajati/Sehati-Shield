<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /**
     * Jejak audit kini menjadi tab "Log Aktivitas" pada halaman Pengaturan.
     * Rute lama dipertahankan sebagai pengalihan agar tautan/bookmark lama tidak rusak.
     */
    public function index(Request $request): RedirectResponse
    {
        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Log Aktivitas sekarang ada di tab Pengaturan.');
    }
}
