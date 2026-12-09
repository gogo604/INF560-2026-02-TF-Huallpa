<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\JobOfferStoreRequest;
use App\Http\Requests\Api\V1\JobOfferUpdateRequest;
use App\Http\Resources\Api\V1\JobOfferResource;
use App\Models\JobOffer;
use Illuminate\Http\Request;
use App\Services\JobOfferService;

class JobOfferController extends Controller
{
    /**
     * Mostrar las ofertas laborales.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', JobOffer::class);

        $query = JobOffer::with(['company', 'category', 'skills']);

        // Las empresas solamente consultan sus propias ofertas.
        if ($request->user()->hasRole('empresa')) {
            $company = $request->user()->company;

            if ($company) {
                $query->where('company_id', $company->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // Los estudiantes solamente consultan ofertas publicadas.
        if ($request->user()->hasRole('estudiante')) {
            $query->where('status', 'published');
        }

        // Filtrar por categoría.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filtrar por ubicación.
        if ($request->filled('location')) {
            $query->where('location', 'ILIKE', '%' . $request->location . '%');
        }

        // Filtrar por tipo de empleo.
        if ($request->filled('employment_type')) {
            $query->where('employment_type', $request->employment_type);
        }

        // Buscar por título, descripción o ubicación.
        if ($request->filled('q')) {
            $search = $request->q;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'ILIKE', "%{$search}%")
                    ->orWhere('description', 'ILIKE', "%{$search}%")
                    ->orWhere('location', 'ILIKE', "%{$search}%");
            });
        }

        // Ordenar mediante campos permitidos.
        $allowedSorts = [
            'created_at',
            'title',
            'salary_min',
            'salary_max',
            'application_deadline',
        ];

        $sort = $request->input('sort', '-created_at');
        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        if (in_array($column, $allowedSorts, true)) {
            $query->orderBy($column, $direction);
        }

        $jobOffers = $query->paginate(10)->withQueryString();

        return JobOfferResource::collection($jobOffers);
    }

    /**
     * Crear una oferta laboral.
     */

    public function store(
        JobOfferStoreRequest $request,
        JobOfferService $jobOfferService
    ) {
        $this->authorize('create', JobOffer::class);

        $jobOffer = $jobOfferService->create(
            $request->user(),
            $request->validated()
        );

        $jobOffer->load(['company', 'category', 'skills']);

        return (new JobOfferResource($jobOffer))
            ->response()
            ->setStatusCode(201);
    }


    /**
     * Mostrar una oferta específica.
     */
    public function show(string $id)
    {
        $jobOffer = JobOffer::with([
            'company',
            'category',
            'skills',
        ])->findOrFail($id);

        $this->authorize('view', $jobOffer);

        return new JobOfferResource($jobOffer);
    }

    /**
     * Actualizar una oferta laboral.
     */
    public function update(
        JobOfferUpdateRequest $request,
        string $id
    ) {
        $jobOffer = JobOffer::findOrFail($id);

        $this->authorize('update', $jobOffer);

        $jobOffer->update($request->validated());

        $jobOffer->load(['company', 'category', 'skills']);

        return new JobOfferResource($jobOffer);
    }

    /**
     * Eliminar una oferta laboral.
     */
    public function destroy(string $id)
    {
        $jobOffer = JobOffer::findOrFail($id);

        $this->authorize('delete', $jobOffer);

        $jobOffer->delete();

        return response()->noContent();
    }
}
