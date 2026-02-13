<?php

namespace App\Http\Controllers\Government\AccessControl;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index()
    {
        $logs = AuditLog::with('user')->latest()->paginate(20);
        return view('government.access_control.audit_logs.index', compact('logs') + ['title' => 'Audit Logs']);
    }
}
