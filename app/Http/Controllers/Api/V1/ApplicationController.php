<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ApplicationStoreRequest;
use App\Http\Requests\Api\V1\ApplicationUpdateRequest;
use App\Http\Resources\Api\V1\ApplicationResource;
use App\Models\Application;
use App\Services\ApplicationService;
use App\Http\Requests\Api\V1\ApplicationIndexRequest;

class ApplicationController extends Controller
{
    public function index(ApplicationIndexRequest $request)
    {
        $this->authorize('viewAny', Application::class);

        $query = Application::with([
            'user',
            'jobOffer.company',
        ]);

        if ($request->user()->hasRole('estudiante')) {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->user()->hasRole('empresa')) {
            $company = $request->user()->company;

            if ($company) {
                $query->whereHas('jobOffer', function ($q) use ($company) {
                    $q->where('company_id', $company->id);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->validated('status')) {
            $query->where('status', $request->validated('status'));
        }

            // Buscar por nombre del estudiante, oferta o carta de presentación.
        if ($request->validated('q')) {
            $search = $request->validated('q');

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'ILIKE', "%{$search}%");
                })
                ->orWhereHas('jobOffer', function ($offerQuery) use ($search) {
                    $offerQuery->where('title', 'ILIKE', "%{$search}%");
                })
                ->orWhere('cover_letter', 'ILIKE', "%{$search}%");
            });
        }

        // Ordenar por campos permitidos.
        $sort = $request->validated('sort', '-applied_at');
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        $applications = $query
            ->orderBy($column, $direction)
            ->paginate($request->validated('per_page', 10))
            ->withQueryString();

        return ApplicationResource::collection($applications);
    }

    public function store(
        ApplicationStoreRequest $request,
        ApplicationService $applicationService
    ) {
        $application = $applicationService->create(
            $request->user(),
            $request->validated()
        );

        $application->load([
            'user',
            'jobOffer.company',
        ]);

        return (new ApplicationResource($application))
            ->response()
            ->setStatusCode(201);
    }


    public function show(Application $application)
    {
        $application->load([
            'user',
            'jobOffer.company',
        ]);

        $this->authorize('view', $application);

        return new ApplicationResource($application);
    }

    public function update(
        ApplicationUpdateRequest $request,
        Application $application
    ) {
        $application->update($request->validated());

        $application->load([
            'user',
            'jobOffer.company',
        ]);

        return new ApplicationResource($application);
    }

    public function destroy(Application $application)
    {
        $this->authorize('delete', $application);

        $application->delete();

        return response()->noContent();
    }
}
