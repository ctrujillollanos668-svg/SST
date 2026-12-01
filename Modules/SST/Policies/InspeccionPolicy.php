<?php

namespace Modules\SST\Policies;

use App\Models\User;
use Modules\SST\Entities\InspeccionSST;

class InspeccionPolicy
{
    protected function isAdmin(User $user): bool
    {
        return $user->hasSuperAdmin() || ($user->roles && $user->roles->contains('slug', 'sst.admin'));
    }

    public function view(User $user, InspeccionSST $inspeccion): bool
    {
        return $this->isAdmin($user) || (int) $inspeccion->user_id === (int) $user->id;
    }

    public function update(User $user, InspeccionSST $inspeccion): bool
    {
        return $this->isAdmin($user) || (int) $inspeccion->user_id === (int) $user->id;
    }

    public function delete(User $user, InspeccionSST $inspeccion): bool
    {
        return $this->isAdmin($user) || (int) $inspeccion->user_id === (int) $user->id;
    }
}
