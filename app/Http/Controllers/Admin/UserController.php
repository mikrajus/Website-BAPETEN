<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


// User panel beserta hak aksesnya (tabel auth_assignment).
class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $users = User::when($q, function ($query, $q) {
            return $query->where(function ($query) use ($q) {
                $query->where('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        })->orderBy('id')->get();

        $roleMap = DB::table('auth_assignment')
            ->get()
            ->groupBy('user_id')
            ->map(fn ($rows) => $rows->pluck('item_name')->values()->all());

        return view('admin.users.index', compact('users', 'roleMap', 'q'));
    }

    public function create()
    {
        $roles = DB::table('auth_item')->where('type', 1)->orderBy('name')->pluck('name')->all();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $this->validateCreate($request);
        $data['password_hash'] = bcrypt($request->input('password'));
        $data['auth_key'] = Str::random(32);
        $data['created_at'] = now();
        $data['updated_at'] = now();

        $user = User::create($data);

        if ($request->filled('role')) {
            DB::table('auth_assignment')->insert([
                'item_name' => $request->input('role'),
                'user_id' => (string) $user->id,
                'created_at' => time(),
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $user = User::findOrFail($id);
        $roles = DB::table('auth_item')->where('type', 1)->orderBy('name')->pluck('name')->all();
        $userRole = DB::table('auth_assignment')->where('user_id', (string) $user->id)->value('item_name');

        return view('admin.users.edit', compact('user', 'roles', 'userRole'));
    }

    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $data = $this->validateUpdate($request, $id);
        $data['updated_at'] = now();

        $user->update($data);

        DB::table('auth_assignment')->where('user_id', (string) $user->id)->delete();
        if ($request->filled('role')) {
            DB::table('auth_assignment')->insert([
                'item_name' => $request->input('role'),
                'user_id' => (string) $user->id,
                'created_at' => time(),
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        if ((int) $id === (int) auth()->id()) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun yang sedang digunakan.']);
        }

        DB::table('auth_assignment')->where('user_id', (string) $id)->delete();
        User::findOrFail($id)->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }

    private function validateCreate(Request $request): array
    {
        $request->validate([
            'username' => ['required', 'string', 'max:32', 'unique:user,username'],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['required', 'in:0,10'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
            'role' => ['required', 'string', 'exists:auth_item,name,type,1'],
        ], [
            'role.exists' => 'Role yang dipilih tidak valid.',
        ]);

        return $request->only(['username', 'email', 'status']);
    }

    private function validateUpdate(Request $request, int $id): array
    {
        $request->validate([
            'username' => ['required', 'string', 'max:32', 'unique:user,username,'.$id],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['required', 'in:0,10'],
            'password' => ['nullable', 'string', 'min:4', 'confirmed'],
            'role' => ['required', 'string', 'exists:auth_item,name,type,1'],
        ], [
            'role.exists' => 'Role yang dipilih tidak valid.',
        ]);

        $data = $request->only(['username', 'email', 'status']);

        if ($request->filled('password')) {
            $data['password_hash'] = Hash::make($request->input('password'));
        }

        return $data;
    }
}
