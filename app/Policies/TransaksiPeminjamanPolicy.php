<?php

namespace App\Policies;

use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Auth\Access\Response;


class TransaksiPeminjamanPolicy
{
    public function view(User $user, TransaksiPeminjaman $transaksi): bool
    {
        return $user->isAdmin() || $transaksi->user_id === $user->id;
    }

    public function kembalikan(User $user, TransaksiPeminjaman $transaksi): bool
    {
        return $user->isAdmin() || $transaksi->user_id === $user->id;
    }

    public function delete(User $user, TransaksiPeminjaman $transaksi): bool
    {
        return $user->isAdmin();
    }
}
