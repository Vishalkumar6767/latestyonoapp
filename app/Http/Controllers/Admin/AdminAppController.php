<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAppRequest;
use App\Http\Requests\Admin\UpdateAppRequest;
use App\Services\AppService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Full-page CRUD for app listings behind the authenticated /admin panel.
 *
 * Every mutating action proxies straight to {@see AppService}; the controller
 * never touches the database or filesystem itself.
 */
class AdminAppController extends Controller
{
    public function __construct(protected AppService $appService)
    {
    }

    public function index(): View
    {
        return view('admin.apps.index', [
            'apps' => $this->appService->paginateForAdmin(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.apps.create');
    }

    public function store(StoreAppRequest $request): RedirectResponse
    {
        $this->appService->create($request->validated());

        return redirect()
            ->route('admin.apps.index')
            ->with('status', 'Application created successfully.');
    }

    public function edit(int $id): View|RedirectResponse
    {
        $app = $this->appService->findById($id);

        if (! $app) {
            return redirect()
                ->route('admin.apps.index')
                ->with('error', 'Application not found.');
        }

        return view('admin.apps.edit', ['app' => $app]);
    }

    public function update(UpdateAppRequest $request, int $id): RedirectResponse
    {
        $this->appService->update($id, $request->validated());

        return redirect()
            ->route('admin.apps.index')
            ->with('status', 'Application updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $deleted = $this->appService->delete($id);

        return redirect()
            ->route('admin.apps.index')
            ->with(
                $deleted ? 'status' : 'error',
                $deleted ? 'Application deleted successfully.' : 'Application not found.'
            );
    }
}
