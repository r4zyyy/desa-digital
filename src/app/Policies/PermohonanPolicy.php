<?php

namespace App\Policies;

use App\Models\Permohonan;
use App\Models\User;

class PermohonanPolicy
{
    private function pemilik(User $user, Permohonan $p): bool
    {
        return $user->id === $p->user_id;
    }

    public function view(User $user, Permohonan $p): bool
    {
        return $this->pemilik($user, $p)
            || ($user->role === 'petugas' && $p->status !== 'draft');
    }

    public function update(User $user, Permohonan $p): bool
    {
        return $this->pemilik($user, $p) && in_array($p->status, ['draft', 'perlu_revisi'], true);
    }

    public function delete(User $user, Permohonan $p): bool
    {
        return $this->pemilik($user, $p) && $p->status === 'draft';
    }

    public function verify(User $user, permohonan $p): bool
        {
            return $user->role === 'petugas' && $p->status === 'diajukan';
        }
        
    public function download(User $user, Permohonan $p): bool
    {
        return $this->pemilik($user, $p) && $p->status === 'disetujui';
    }
}