<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan;
use App\Models\Transaction;
use App\Models\Subscription;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $activePlans = Plan::where('is_active', true)->count();

        $pendingTransactions = Transaction::where('status', 'pending')->count();

        $activeSubscriptions = Subscription::where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            })
            ->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'activePlans',
            'pendingTransactions',
            'activeSubscriptions'
        ));
    }
}
