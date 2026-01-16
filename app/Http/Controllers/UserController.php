<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use App\Enums\RoleEnum;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    public function index()
    {
        return Inertia::render('Users/Index');
    }

    public function list(Request $request)
    {
        $perPage = $request->get('perPage', 10);

        $users = User::with('roles')
            ->whereDoesntHave('roles', function ($query) {
                $query->where('name', RoleEnum::SUPER_ADMIN->value);
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->withQueryString();
        
        return UserResource::collection($users);
    }

    public function confirm(User $user)
    {
        $user->update(['is_confirmed' => true]);

        return response()->json([
            'success' => true,
            'message' => 'User confirmed successfully!'
        ]);
    }
}
