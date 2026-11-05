<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
        $routes = collect(Route::getRoutes()->getRoutes())
            ->map(function ($route) {
                return [
                    'methods' => implode('|', array_diff($route->methods(), ['HEAD'])),
                    'uri' => $route->uri(),
                    'name' => $route->getName() ?: '-',
                    'action' => $route->getActionName(),
                    'middleware' => implode(', ', $route->gatherMiddleware()),
                ];
            });

        $dbRoutes = DB::table('auth_item')
            ->where('type', 2)
            ->where('name', 'like', '/%')
            ->orderBy('name')
            ->get();

        return view('admin.kontrol-panel.route', compact('routes', 'dbRoutes'));
    }

    public function role()
    {
        $roles = DB::table('auth_item')
            ->where('type', 1)
            ->orderBy('name')
            ->get();

        $childrenMap = DB::table('auth_item_child')
            ->get()
            ->groupBy('parent')
            ->map(fn ($rows) => $rows->pluck('child')->all());

        return view('admin.kontrol-panel.role', compact('roles', 'childrenMap'));
    }

    public function assignment()
    {
        $assignments = DB::table('auth_assignment')
            ->leftJoin('user', 'user.id', '=', 'auth_assignment.user_id')
            ->select('auth_assignment.*', 'user.username', 'user.email', 'user.status')
            ->orderBy('auth_assignment.item_name')
            ->orderBy('user.username')
            ->get();

        return view('admin.kontrol-panel.assignment', compact('assignments'));
    }
}
