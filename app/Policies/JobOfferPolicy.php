<?php

namespace App\Policies;

use App\Models\JobOffer;
use App\Models\User;

class JobOfferPolicy
{
    /**
     * Consultar la lista de ofertas.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('job_offers.view');
    }

    /**
     * Consultar una oferta específica.
     */

    public function view(User $user, JobOffer $jobOffer): bool
    {
        if (! $user->can('job_offers.view')) {
            return false;
        }

        // El administrador puede consultar cualquier oferta.
        if ($user->hasRole('administrador')) {
            return true;
        }

        // El estudiante solamente puede consultar ofertas publicadas.
        if ($user->hasRole('estudiante')) {
            return $jobOffer->status === 'published';
        }

        // La empresa solamente puede consultar sus propias ofertas.
        return $user->hasRole('empresa')
            && $user->company?->id === $jobOffer->company_id;
    }


    /**
     * Crear ofertas.
     */
    public function create(User $user): bool
    {
        return $user->can('job_offers.create');
    }

    /**
     * Modificar una oferta.
     */
    public function update(User $user, JobOffer $jobOffer): bool
    {
        if (! $user->can('job_offers.update')) {
            return false;
        }

        // El administrador puede modificar cualquier oferta.
        if ($user->hasRole('administrador')) {
            return true;
        }

        // La empresa solamente puede modificar sus propias ofertas.
        return $user->hasRole('empresa')
            && $user->company?->id === $jobOffer->company_id;
    }

    /**
     * Eliminar una oferta.
     */
    public function delete(User $user, JobOffer $jobOffer): bool
    {
        if (! $user->can('job_offers.delete')) {
            return false;
        }

        // El administrador puede eliminar cualquier oferta.
        if ($user->hasRole('administrador')) {
            return true;
        }

        // La empresa solamente puede eliminar sus propias ofertas.
        return $user->hasRole('empresa')
            && $user->company?->id === $jobOffer->company_id;
    }
}
