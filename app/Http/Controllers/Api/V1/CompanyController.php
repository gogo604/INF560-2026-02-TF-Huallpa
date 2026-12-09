<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\CompanyResource;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\CompanyStoreRequest;
use App\Http\Requests\Api\V1\CompanyUpdateRequest;
use Illuminate\Support\Facades\Storage;
use App\Services\CompanyService;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $this->authorize('viewAny', Company::class);

        $query = Company::query()->with('user');

        if ($request->user()->hasRole('empresa')) {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->filled('q')) {
            $search = $request->query('q');

            $query->where(function ($subquery) use ($search) {
                $subquery->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('nit', 'ILIKE', "%{$search}%")
                    ->orWhere('description', 'ILIKE', "%{$search}%");
            });
        }

        $allowedSorts = ['name', 'created_at'];

        $sort = $request->query('sort', '-created_at');

        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $column = ltrim($sort, '-');

        if (in_array($column, $allowedSorts, true)) {
            $query->orderBy($column, $direction);
        }

        $companies = $query->paginate(10)->withQueryString();

        return CompanyResource::collection($companies);
    }




    public function store(
        CompanyStoreRequest $request,
        CompanyService $companyService
    ) {
        $this->authorize('create', Company::class);

        $company = $companyService->store($request->validated());

        $company->load('user');

        return (new CompanyResource($company))
            ->response()
            ->setStatusCode(201);
    }




    public function show(string $id)
    {
        $company = Company::with('user')->findOrFail($id);

        $this->authorize('view', $company);

        return new CompanyResource($company);
    }


    public function update(
        CompanyUpdateRequest $request,
        Company $company,
        CompanyService $companyService
    ) {
        $this->authorize('update', $company);

        $company = $companyService->update(
            $company,
            $request->validated()
        );

        $company->load('user');

        return new CompanyResource($company);
    }


    public function destroy(string $id)
    {
        $company = Company::findOrFail($id);

        $this->authorize('delete', $company);

        $company->delete();

        return response()->noContent();
    }

}
