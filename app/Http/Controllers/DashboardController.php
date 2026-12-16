<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Document;
use App\Models\Unit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'stats' => [
                'documents' => Document::count(),
                'published' => Document::where('status', 'published')->count(),
                'categories' => Category::count(),
                'units' => Unit::count(),
            ],
            'recentDocuments' => Document::with(['category', 'unit', 'uploader'])->latest()->limit(8)->get(),
            'activities' => AuditLog::with('user')->latest()->limit(6)->get(),
        ]);
    }
}
