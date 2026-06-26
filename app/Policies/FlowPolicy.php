<?php


namespace App\Policies;

use App\Models\Flow;
use App\Models\User;

class FlowPolicy
{
    public function before(User $user, $ability)
    {
        // let owners do everything
        if ($user->is_owner ?? false) {
            return true;
        }
    }

    public function view(User $user, Flow $flow): bool
    {
        return $flow->user_id === $user->id;
    }

    public function update(User $user, Flow $flow): bool
    {
        return $flow->user_id === $user->id;
    }

    public function delete(User $user, Flow $flow): bool
    {
        return $flow->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        // any authenticated user can create
        return (bool) $user->id;
    }
}
