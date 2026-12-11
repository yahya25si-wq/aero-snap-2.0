<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $query = Subscription::with(['user', 'plan', 'transaction']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                })
                ->orWhereHas('plan', function ($planQuery) use ($search) {
                    $planQuery->where('name', 'like', '%' . $search . '%');
                });
            });
        }

        $totalSubscriptions = Subscription::count();

        $activeSubscriptions = Subscription::where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            })
            ->count();

        $expiredSubscriptions = Subscription::where(function ($q) {
            $q->where('status', '!=', 'active')
                ->orWhere(function ($subQuery) {
                    $subQuery->whereNotNull('ends_at')
                        ->where('ends_at', '<=', now());
                });
            })
            ->count();

        $subscriptions = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.subscriptions.index', compact(
            'subscriptions',
            'totalSubscriptions',
            'activeSubscriptions',
            'expiredSubscriptions',
            'search'
        ));
    }
}
