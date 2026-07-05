<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Controller;
use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate($request->per_page ?? 15);

        return $this->paginated($users, 'Daftar user');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);

        return $this->success(new UserResource($user), 'Detail user');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'status' => $user->status === 'active' ? 'banned' : 'active',
        ]);

        $message = $user->status === 'active'
            ? 'Akun user berhasil diaktifkan.'
            : 'Akun user berhasil dinonaktifkan.';

        return $this->success(new UserResource($user), $message);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'admin') {
            return $this->error('Tidak dapat menghapus akun admin.', 403);
        }

        $user->delete();

        return $this->success(null, 'Akun user berhasil dihapus.');
    }
}
