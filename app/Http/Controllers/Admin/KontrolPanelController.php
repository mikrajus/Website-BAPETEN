<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Kontrol panel: generator, route, role, dan assignment.
class KontrolPanelController extends Controller
{
    public function generator()
    {
        return view('admin.kontrol-panel.generator');
    }

    public function route()
    {
        $assigned = DB::table('auth_item')
            ->where('type', 2)
            ->where('name', 'like', '/%')
            ->orderBy('name')
            ->pluck('name')
            ->all();

        $available = $this->getAvailableRoutes($assigned);

        return view('admin.kontrol-panel.route', compact('assigned', 'available'));
    }

    public function refreshRoutes()
    {
        $assigned = DB::table('auth_item')
            ->where('type', 2)
            ->where('name', 'like', '/%')
            ->orderBy('name')
            ->pluck('name')
            ->all();

        $available = $this->getAvailableRoutes($assigned);

        return response()->json([
            'success' => true,
            'assigned' => $assigned,
            'available' => $available,
        ]);
    }

    protected function getAvailableRoutes(array $assigned): array
    {
        $assignedMap = array_flip($assigned);
        $available = [];

        foreach (Route::getRoutes()->getRoutes() as $r) {
            $uri = '/' . ltrim($r->uri(), '/');
            if (!isset($assignedMap[$uri])) {
                $available[] = $uri;
            }
        }

        $legacyAvailable = [
            '/admin/permission/get-users',
            '/admin/role/get-users',
            '/site/widget-gpr',
            '/site/maintenance',
            '/site/daftar-lab-uji-dosimetri',
            '/site/daftar-lab-uji-pelatihan',
            '/site/daftar-lab-uji-peralatan',
            '/site/daftar-uji-kesesuaian',
            '/site/peserta-ppr',
            '/site/peserta-penyegaran-ppr',
            '/site/jadwal-ujian-pknr',
            '/site/peserta-ujian-pknr',
            '/site/jadwal-validasi-or',
            '/site/peserta-validasi-or',
            '/site/jadwal-ujian-lbn',
            '/site/peserta-ujian-lbn',
            '/site/jadwal-ujian-penguji-berkualifikasi',
            '/site/peserta-ujian-berkualifikasi',
            '/site/jadwal-ujian-tenaga-ahli',
        ];

        foreach ($legacyAvailable as $lr) {
            if (!isset($assignedMap[$lr])) {
                $available[] = $lr;
            }
        }

        $available = array_values(array_unique($available));
        sort($available);

        return $available;
    }

    public function createRoute(Request $request)
    {
        $input = $request->input('route');
        if (!$input) {
            return response()->json(['success' => false, 'message' => 'Route tidak boleh kosong.'], 422);
        }

        $routes = preg_split('/[\r\n,]+/', $input, -1, PREG_SPLIT_NO_EMPTY);
        $time = time();
        $added = 0;

        foreach ($routes as $r) {
            $r = '/' . ltrim(trim($r), '/');
            if ($r === '/') continue;

            $exists = DB::table('auth_item')->where('name', $r)->exists();
            if (!$exists) {
                DB::table('auth_item')->insert([
                    'name' => $r,
                    'type' => 2,
                    'description' => null,
                    'rule_name' => null,
                    'data' => null,
                    'created_at' => $time,
                    'updated_at' => $time,
                ]);
                $added++;
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'added' => $added]);
        }

        return redirect()->route('admin.kontrol-panel.route')->with('success', "$added route berhasil ditambahkan.");
    }

    public function assignRoutes(Request $request)
    {
        $routes = (array) $request->input('routes', []);
        $time = time();
        $added = 0;

        foreach ($routes as $r) {
            $r = '/' . ltrim(trim($r), '/');
            $exists = DB::table('auth_item')->where('name', $r)->exists();
            if (!$exists) {
                DB::table('auth_item')->insert([
                    'name' => $r,
                    'type' => 2,
                    'description' => null,
                    'rule_name' => null,
                    'data' => null,
                    'created_at' => $time,
                    'updated_at' => $time,
                ]);
                $added++;
            }
        }

        return response()->json(['success' => true, 'added' => $added]);
    }

    public function removeRoutes(Request $request)
    {
        $routes = (array) $request->input('routes', []);
        $deleted = 0;

        foreach ($routes as $r) {
            $r = '/' . ltrim(trim($r), '/');
            DB::table('auth_item_child')->where('child', $r)->delete();
            $del = DB::table('auth_item')->where('type', 2)->where('name', $r)->delete();
            $deleted += $del;
        }

        return response()->json(['success' => true, 'deleted' => $deleted]);
    }

    public function role(Request $request)
    {
        $query = DB::table('auth_item')->where('type', 1);

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('rule_name')) {
            $query->where('rule_name', $request->rule_name);
        }

        if ($request->filled('description')) {
            $query->where('description', 'like', '%' . $request->description . '%');
        }

        $sort = $request->get('sort', 'name');
        $direction = 'asc';
        if (str_starts_with($sort, '-')) {
            $direction = 'desc';
            $sort = substr($sort, 1);
        }

        if (in_array($sort, ['name', 'rule_name', 'description'])) {
            $query->orderBy($sort, $direction);
        } else {
            $query->orderBy('name');
        }

        $totalRoles = DB::table('auth_item')->where('type', 1)->count();
        $roles = $query->get();
        $ruleNames = DB::table('auth_rule')->pluck('name')->all();

        return view('admin.kontrol-panel.role', compact('roles', 'totalRoles', 'ruleNames'));
    }

    public function createRole()
    {
        $ruleNames = DB::table('auth_rule')->pluck('name')->all();
        return view('admin.kontrol-panel.role-create', compact('ruleNames'));
    }

    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:64|unique:auth_item,name',
            'description' => 'nullable|string',
            'rule_name' => 'nullable|string|max:64',
        ]);

        $time = time();
        DB::table('auth_item')->insert([
            'name' => $validated['name'],
            'type' => 1,
            'description' => $validated['description'] ?? null,
            'rule_name' => $validated['rule_name'] ?? null,
            'data' => null,
            'created_at' => $time,
            'updated_at' => $time,
        ]);

        return redirect()->route('admin.kontrol-panel.role')->with('success', 'Role ' . $validated['name'] . ' berhasil ditambahkan.');
    }

    public function showRole($name)
    {
        $role = DB::table('auth_item')->where('type', 1)->where('name', $name)->first();
        if (!$role) {
            return redirect()->route('admin.kontrol-panel.role')->with('error', 'Role tidak ditemukan.');
        }

        $children = DB::table('auth_item_child')->where('parent', $name)->pluck('child')->all();

        return view('admin.kontrol-panel.role-show', compact('role', 'children'));
    }

    public function editRole($name)
    {
        $role = DB::table('auth_item')->where('type', 1)->where('name', $name)->first();
        if (!$role) {
            return redirect()->route('admin.kontrol-panel.role')->with('error', 'Role tidak ditemukan.');
        }

        $ruleNames = DB::table('auth_rule')->pluck('name')->all();

        return view('admin.kontrol-panel.role-edit', compact('role', 'ruleNames'));
    }

    public function updateRole(Request $request, $name)
    {
        $role = DB::table('auth_item')->where('type', 1)->where('name', $name)->first();
        if (!$role) {
            return redirect()->route('admin.kontrol-panel.role')->with('error', 'Role tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:64|unique:auth_item,name,' . $name . ',name',
            'description' => 'nullable|string',
            'rule_name' => 'nullable|string|max:64',
        ]);

        DB::table('auth_item')->where('name', $name)->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'rule_name' => $validated['rule_name'] ?? null,
            'updated_at' => time(),
        ]);

        if ($name !== $validated['name']) {
            DB::table('auth_item_child')->where('parent', $name)->update(['parent' => $validated['name']]);
            DB::table('auth_item_child')->where('child', $name)->update(['child' => $validated['name']]);
            DB::table('auth_assignment')->where('item_name', $name)->update(['item_name' => $validated['name']]);
        }

        return redirect()->route('admin.kontrol-panel.role')->with('success', 'Role ' . $validated['name'] . ' berhasil diperbarui.');
    }

    public function destroyRole($name)
    {
        DB::table('auth_item_child')->where('parent', $name)->orWhere('child', $name)->delete();
        DB::table('auth_assignment')->where('item_name', $name)->delete();
        DB::table('auth_item')->where('type', 1)->where('name', $name)->delete();

        return redirect()->route('admin.kontrol-panel.role')->with('success', 'Role ' . $name . ' berhasil dihapus.');
    }

    public function assignment(Request $request)
    {
        // Hanya tampilkan user yang aktif (status = 10)
        $query = DB::table('user')
            ->where('status', 10);

        if ($request->filled('username')) {
            $query->where('username', 'like', '%' . $request->username . '%');
        }

        $sort = $request->get('sort', 'id');
        $direction = 'asc';
        if (str_starts_with($sort, '-')) {
            $direction = 'desc';
            $sort = substr($sort, 1);
        }

        if (in_array($sort, ['id', 'username'])) {
            $query->orderBy($sort, $direction);
        } else {
            $query->orderBy('id', 'asc');
        }

        $users = $query->paginate(20)->withQueryString();

        return view('admin.kontrol-panel.assignment', compact('users'));
    }

    public function showAssignment($id)
    {
        $user = DB::table('user')->where('id', $id)->first();
        if (!$user) {
            return redirect()->route('admin.kontrol-panel.assignment')->with('error', 'User tidak ditemukan.');
        }

        $assigned = DB::table('auth_assignment')
            ->where('user_id', (string) $id)
            ->pluck('item_name')
            ->all();

        $assignedMap = array_flip($assigned);
        $allRoles = DB::table('auth_item')->where('type', 1)->orderBy('name')->pluck('name')->all();

        $available = [];
        foreach ($allRoles as $roleName) {
            if (!isset($assignedMap[$roleName])) {
                $available[] = $roleName;
            }
        }

        return view('admin.kontrol-panel.assignment-show', compact('user', 'assigned', 'available'));
    }

    public function assignUserRole(Request $request, $id)
    {
        $items = (array) $request->input('items', []);
        $time = time();
        $added = 0;

        foreach ($items as $item) {
            $exists = DB::table('auth_assignment')
                ->where('user_id', (string) $id)
                ->where('item_name', $item)
                ->exists();

            if (!$exists) {
                DB::table('auth_assignment')->insert([
                    'item_name' => $item,
                    'user_id' => (string) $id,
                    'created_at' => $time,
                ]);
                $added++;
            }
        }

        return response()->json(['success' => true, 'added' => $added]);
    }

    public function revokeUserRole(Request $request, $id)
    {
        $items = (array) $request->input('items', []);
        $deleted = DB::table('auth_assignment')
            ->where('user_id', (string) $id)
            ->whereIn('item_name', $items)
            ->delete();

        return response()->json(['success' => true, 'deleted' => $deleted]);
    }
}
