<?php

namespace Modules\SST\Policies;

use App\Models\User;
use Modules\SST\Entities\RespuestaEvento;

class RespuestaEventoPolicy
{
    protected function isAdmin(User $user): bool
    {
        return $user->hasSuperAdmin() || ($user->roles && $user->roles->contains('slug', 'sst.admin'));
    }

    protected function isOwner(User $user, RespuestaEvento $evento): bool
    {
        $data = json_decode($evento->descripcion, true);
        if (! is_array($data)) {
            return false;
        }

        if (isset($data['reportado_por_id']) && (int) $data['reportado_por_id'] === (int) $user->id) {
            return true;
        }

        $userEmails = array_filter([
            $user->email ?? null,
            $user->person->email ?? null,
        ]);

        if (! empty($data['reportado_por_email'])) {
            foreach ($userEmails as $email) {
                if (strcasecmp((string) $data['reportado_por_email'], (string) $email) === 0) {
                    return true;
                }
            }
        }

        return false;
    }

    protected function isFinalizado(RespuestaEvento $evento): bool
    {
        $data = json_decode($evento->descripcion, true);

        return is_array($data) && (($data['estado_caso'] ?? '') === 'atendido');
    }

    public function view(User $user, RespuestaEvento $evento): bool
    {
        return $this->isAdmin($user) || $this->isOwner($user, $evento);
    }

    public function update(User $user, RespuestaEvento $evento): bool
    {
        if ($this->isAdmin($user)) {
            return true;
        }

        return $this->isOwner($user, $evento) && ! $this->isFinalizado($evento);
    }

    public function delete(User $user, RespuestaEvento $evento): bool
    {
        if ($this->isAdmin($user)) {
            return true;
        }

        return $this->isOwner($user, $evento) && ! $this->isFinalizado($evento);
    }
}
