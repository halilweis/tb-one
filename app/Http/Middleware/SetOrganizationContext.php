<?php

namespace App\Http\Middleware;

use App\Modules\Organization\Models\OrganizationMembership;
use App\Modules\Organization\Services\OrganizationContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetOrganizationContext
{
    public function __construct(
        protected OrganizationContext $context
    ) {
    }

    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $this->context->clear();

        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        $memberships = OrganizationMembership::query()
            ->with('organization')
            ->where('user_id', $user->id)
            ->where('is_active', true)
            ->whereHas('organization', function ($query) {
                $query->where('is_active', true);
            });

        $organizationId = $request->session()
            ->get('active_organization_id');

        if ($organizationId !== null) {
            $membership = (clone $memberships)
                ->where('organization_id', $organizationId)
                ->first();

            if (!$membership) {
                $request->session()
                    ->forget('active_organization_id');

                abort(403, 'Organization access denied.');
            }
        } else {
            $membership = $memberships
                ->orderBy('id')
                ->first();
        }

        if (!$membership) {
            abort(403, 'No active organization membership.');
        }

        $request->session()->put(
            'active_organization_id',
            $membership->organization_id
        );

        $this->context->set($membership->organization);

        try {
            return $next($request);
        } finally {
            $user->unsetRelation('roles');
            $user->unsetRelation('permissions');

            $this->context->clear();
        }
    }
}
