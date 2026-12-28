<?php

namespace App\Http\Controllers;

use App\Modules\Organization\Services\OrganizationAccessService;
use App\Modules\Organization\Services\OrganizationContext;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class OrganizationContextController extends Controller
{
    public function index(
        Request $request,
        OrganizationAccessService $access,
        OrganizationContext $context
    ): JsonResponse {
        $organizations = $access
            ->accessibleOrganizations($request->user());

        return response()->json([
            'active_organization_id' => $context->id(),

            'organizations' => $organizations->map(
                fn ($organization) => [
                    'id' => $organization->id,
                    'code' => $organization->code,
                    'name' => $organization->name,
                ]
            )->values(),
        ]);
    }

    public function switch(
        Request $request,
        OrganizationAccessService $access
    ): RedirectResponse {
        $validated = $request->validate([
            'organization_id' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $organization = $access->findAccessible(
            $request->user(),
            (int) $validated['organization_id']
        );

        $request->session()->put(
            'active_organization_id',
            $organization->id
        );

        return redirect()
            ->route('dashboard')
            ->with(
                'success',
                'Active organization changed successfully.'
            );
    }
}
