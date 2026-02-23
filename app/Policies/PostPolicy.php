<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function create(User $user)
    {
        // if($user->role !== 'visitor'){
        //     return true;
        // }

        // ou pode ser visto atraves da tabela permission user
        // if($user->permission()->where('permission','create_post')->exists()){
        //     return true;
        // }
        // else
        // {
        //     return false;
        // }

        if ($user->permissions->contains('permission', 'create_post')) {
            return Response::allow();
        }

        return Response::denyWithStatus(403, 'não tem permissão para isso');
    }


    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * quem pode ver.
     */
    public function view(User $user, Post $post): bool
    {
        // quem pode ver
        return ($user->role === 'admin' || $user->id === $post->user_id);
    }
    public function update(User $user, Post $post): bool
    {
        //só retorna se o user id for igual ao post user-id
        return $user->id === $post->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Post $post): bool
    {
        return true;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Post $post): bool
    {
        return true;
    }
}
