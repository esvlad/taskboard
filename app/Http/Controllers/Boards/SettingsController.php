<?php

namespace App\Http\Controllers\Boards;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Board;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function edit(Request $request, Board $board): Response
    {
        Gate::authorize('view', $board);

        $actor = $request->user();
        $canEdit = in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);

        return Inertia::render('Boards/Settings', [
            'board' => [
                'id' => $board->id,
                'name' => $board->name,
                'project_id' => $board->project_id,
            ],
            'settings' => [
                'employees_can_manage_cards' => (bool) ($board->settings['employees_can_manage_cards'] ?? true),
            ],
            'can_edit' => $canEdit,
        ]);
    }

    public function update(Request $request, Board $board): RedirectResponse
    {
        Gate::authorize('update', $board);

        $validated = $request->validate([
            'employees_can_manage_cards' => ['required', 'boolean'],
        ]);

        $settings = is_array($board->settings) ? $board->settings : [];
        $settings['employees_can_manage_cards'] = (bool) $validated['employees_can_manage_cards'];

        $board->forceFill(['settings' => $settings])->save();

        return back()->with('success', __('boards.settings_saved'));
    }
}
