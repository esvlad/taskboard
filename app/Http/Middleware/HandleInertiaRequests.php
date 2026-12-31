<?php

namespace App\Http\Middleware;

use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'locale' => app()->getLocale(),
            'translations' => $this->translations(),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'sidebarProjects' => $user
                ? Project::query()
                    ->orderBy('id')
                    ->get()
                    ->map(fn (Project $project): array => [
                        'id' => $project->id,
                        'name' => $project->name,
                        'url' => route('projects.show', $project),
                    ])
                    ->all()
                : [],
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'login' => $user->login,
                    'email' => $user->email ?? '',
                    'last_name' => $user->last_name,
                    'first_name' => $user->first_name,
                    'patronymic' => $user->patronymic,
                    'contact' => $user->contact,
                    'role' => $user->role?->value,
                    'status' => $user->status?->value,
                    'full_name' => trim($user->last_name.' '.$user->first_name.' '.$user->patronymic),
                    'last_seen_at' => $user->last_seen_at?->toIso8601String(),
                ] : null,
            ],
        ];
    }

    /**
     * Загружает все файлы переводов текущей локали.
     *
     * @return array<string, array<string, mixed>>
     */
    private function translations(): array
    {
        $directory = lang_path(app()->getLocale());

        if (! is_dir($directory)) {
            return [];
        }

        $translations = [];

        foreach (glob($directory.'/*.php') ?: [] as $file) {
            $translations[pathinfo($file, PATHINFO_FILENAME)] = require $file;
        }

        return $translations;
    }
}
