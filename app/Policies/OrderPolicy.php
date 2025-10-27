<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id || (bool) $user->is_admin;
    }

    public function create(User $user): bool
    {
        return (bool) $user->id;
    }

    public function update(User $user, Order $order): bool
    {
        return (bool) $user->is_admin;
    }

    public function delete(User $user, Order $order): bool
    {
        return (bool) $user->is_admin;
    }

    public function restore(User $user, Order $order): bool
    {
        return false;
    }

    public function forceDelete(User $user, Order $order): bool
    {
        return false;
    }
}
