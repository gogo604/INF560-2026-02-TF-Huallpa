<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    /**
     * Determina quién puede consultar la lista de empresas.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('companies.view');
    }

    /**
     * Determina quién puede consultar una empresa específica.
     */
    public function view(User $user, Company $company): bool
    {
        if (! $user->can('companies.view')) {
            return false;
        }

        // Administradores y estudiantes pueden consultar empresas.
        if ($user->hasRole(['administrador', 'estudiante'])) {
            return true;
        }

        // La empresa solamente puede consultar su propio perfil.
        return $user->company?->id === $company->id;
    }

    /**
     * Determina quién puede registrar empresas.
     */
    public function create(User $user): bool
    {
        return $user->can('companies.create');
    }

    /**
     * Determina quién puede modificar una empresa.
     */
    public function update(User $user, Company $company): bool
    {
        if (! $user->can('companies.update')) {
            return false;
        }

        // El administrador puede modificar cualquier empresa.
        if ($user->hasRole('administrador')) {
            return true;
        }

        // La empresa solamente puede modificar su propio perfil.
        return $user->hasRole('empresa')
            && $user->company?->id === $company->id;
    }

    /**
     * Determina quién puede eliminar una empresa.
     */
    public function delete(User $user, Company $company): bool
    {
        return $user->can('companies.delete');
    }
}
