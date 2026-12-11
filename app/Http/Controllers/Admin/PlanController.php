<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    /**
     * Menampilkan seluruh paket.
     */
    public function index()
    {
        $plans = Plan::latest()->get();

        return view('admin.plans.index', compact('plans'));
    }

    /**
     * Menyimpan paket baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => [
                'required',
                'string',
                'max:255',
                Rule::unique('plans', 'name'),
            ],
            'price'         => [
                'required',
                'numeric',
                'min:0',
            ],
            'duration_days' => [
                'nullable',
                'integer',
                'min:1',
            ],
            'features'      => [
                'nullable',
                'string',
            ],
            'tier'          => [
                'nullable',
                Rule::in(['free', 'pro', 'premium']),
            ],
        ]);

        $features = collect(
            preg_split('/\r\n|\r|\n/', $validated['features'] ?? '')
        )
            ->map(fn($feature) => trim($feature))
            ->filter()
            ->values()
            ->all();

        Plan::create([
            'name'          => $validated['name'],
            'price'         => $validated['price'],
            'duration_days' => $validated['duration_days'] ?? null,
            'features'      => $features,
            'tier'          => $validated['tier'] ?? ($validated['price'] > 0 ? 'pro' : 'free'),
            'is_active'     => true,
        ]);

        return redirect()
            ->route('admin.plans.index')
            ->with('success', 'Paket baru berhasil ditambahkan!');
    }

    /**
     * Memperbarui paket yang sudah ada.
     */
    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name'          => [
                'required',
                'string',
                'max:255',
                Rule::unique('plans', 'name')->ignore($plan->id),
            ],
            'price'         => [
                'required',
                'numeric',
                'min:0',
            ],
            'duration_days' => [
                'nullable',
                'integer',
                'min:1',
            ],
            'features'      => [
                'nullable',
                'string',
            ],
            'tier'          => [
                'nullable',
                Rule::in(['free', 'pro', 'premium']),
            ],
        ]);

        $features = collect(
            preg_split('/\r\n|\r|\n/', $validated['features'] ?? '')
        )
            ->map(fn($feature) => trim($feature))
            ->filter()
            ->values()
            ->all();

        $plan->update([
            'name'          => $validated['name'],
            'price'         => $validated['price'],
            'duration_days' => $validated['duration_days'] ?? null,
            'features'      => $features,
            'tier'          => $validated['tier'] ?? $plan->tier,
        ]);

        return redirect()
            ->route('admin.plans.index')
            ->with('success', 'Paket berhasil diperbarui!');
    }
    public function toggle(Plan $plan)
    {
        $plan->update([
            'is_active' => ! $plan->is_active,
        ]);

        $status = $plan->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.plans.index')
            ->with('success', "Paket {$plan->name} berhasil {$status}!");
    }
}
