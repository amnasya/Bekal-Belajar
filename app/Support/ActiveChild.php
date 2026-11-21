<?php

namespace App\Support;

use App\Models\Child;
use Illuminate\Http\Request;

/** The child a parent is currently learning with (session 'active_child_id'), only if it is theirs. */
class ActiveChild
{
    public const SESSION_KEY = 'active_child_id';

    public static function from(Request $request): ?Child
    {
        $user = $request->user();
        $id = $request->session()->get(self::SESSION_KEY);

        if (! $user || ! $user->isParent() || ! $id) {
            return null;
        }

        return Child::where('user_id', $user->id)->find($id);
    }
}
