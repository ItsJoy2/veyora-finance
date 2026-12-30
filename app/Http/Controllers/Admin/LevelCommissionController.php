<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LevelCommission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LevelCommissionController extends Controller
{
    public function index(): View
    {
        $levels = LevelCommission::query()
            ->orderBy('level')
            ->paginate(15);

        return view('admin.pages.level-commissions.index', compact('levels'));
    }

    public function create(): View
    {
        return view('admin.pages.level-commissions.form', [
            'levelCommission' => new LevelCommission(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'level' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
                'unique:level_commissions,level',
            ],
            'level_name' => ['required', 'string', 'max:100'],
            'min_invest' => ['required', 'numeric', 'min:0'],
            'direct_referral' => ['required', 'integer', 'min:0'],
            'commission' => ['required', 'numeric', 'gt:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        LevelCommission::create([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.level-commissions.index')
            ->with('success', 'Level commission created successfully.');
    }

    public function edit(LevelCommission $levelCommission): View
    {
        return view('admin.pages.level-commissions.form', compact('levelCommission'));
    }

    public function update(
        Request $request,
        LevelCommission $levelCommission
    ): RedirectResponse {
        $validated = $request->validate([
            'level' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
                Rule::unique('level_commissions', 'level')
                    ->ignore($levelCommission->id),
            ],
            'level_name' => ['required', 'string', 'max:100'],
            'min_invest' => ['required', 'numeric', 'min:0'],
            'direct_referral' => ['required', 'integer', 'min:0'],
            'commission' => ['required', 'numeric', 'gt:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $levelCommission->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.level-commissions.index')
            ->with('success', 'Level commission updated successfully.');
    }

    public function destroy(LevelCommission $levelCommission): RedirectResponse
    {
        $levelCommission->delete();

        return redirect()
            ->route('admin.level-commissions.index')
            ->with('success', 'Level commission deleted successfully.');
    }
}