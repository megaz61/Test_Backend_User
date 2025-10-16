<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = strtolower($request->query('q', ''));
        $limit = max(min((int) $request->query('limit', 10), 100), 1);

        $query = User::query();
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->whereRaw('LOWER(name) LIKE ?', ["%{$q}%"])
                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$q}%"]);
            });
        }

        $p = $query->orderBy('id', 'asc')->paginate($limit)->withQueryString();

        return response()->json([
            'success' => true,
            'data' => UserResource::collection($p->items()),
            'message' => null,
            'meta' => [
                'total' => $p->total(),
                'per_page' => $p->perPage(),
                'current_page' => $p->currentPage(),
                'last_page' => $p->lastPage(),
                'has_next' => $p->hasMorePages(),
            ],
        ]);
    }

    public function show(int $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'User tidak ditemukan',
                'meta' => null,
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => new UserResource($user),
            'message' => null,
            'meta' => null,
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->validated());
        return response()->json([
            'success' => true,
            'data' => new UserResource($user),
            'message' => null,
            'meta' => null,
        ], 201);
    }

    public function update(UpdateUserRequest $request, int $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'User tidak ditemukan',
                'meta' => null,
            ], 404);
        }
        $user->update($request->validated());
        return response()->json([
            'success' => true,
            'data' => new UserResource($user),
            'message' => null,
            'meta' => null,
        ]);
    }

    public function destroy(int $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'User tidak ditemukan',
                'meta' => null,
            ], 404);
        }
        $user->delete();
        return response()->json([
            'success' => true,
            'data' => new UserResource($user),
            'message' => 'User dihapus',
            'meta' => null,
        ]);
    }
}
