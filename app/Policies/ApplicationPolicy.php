<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    /**
     * Consultar la lista de postulaciones.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('applications.view');
    }

    /**
     * Consultar una postulación específica.
     */
    public function view(User $user, Application $application): bool
    {
        if (! $user->can('applications.view')) {
            return false;
        }

        // El administrador puede consultar todas.
        if ($user->hasRole('administrador')) {
            return true;
        }

        // El estudiante solamente puede consultar las suyas.
        if ($user->hasRole('estudiante')) {
            return $application->user_id === $user->id;
        }

        // La empresa puede consultar postulaciones a sus ofertas.
        return $user->hasRole('empresa')
            && $user->company?->id === $application->jobOffer?->company_id;
    }

    /**
     * Crear una postulación.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('estudiante')
            && $user->can('applications.create');
    }

    /**
     * Modificar una postulación.
     */
    public function update(User $user, Application $application): bool
    {
        if (! $user->can('applications.update')) {
            return false;
        }

        // El administrador puede modificar cualquier postulación.
        if ($user->hasRole('administrador')) {
            return true;
        }

        // La empresa solo puede gestionar postulaciones
        // recibidas en sus propias ofertas.
        return $user->hasRole('empresa')
            && $user->company?->id === $application->jobOffer?->company_id;
    }

    /**
     * Eliminar una postulación.
     */
    public function delete(User $user, Application $application): bool
    {
        if (! $user->can('applications.delete')) {
            return false;
        }

        return $user->hasRole('administrador');
    }
}
