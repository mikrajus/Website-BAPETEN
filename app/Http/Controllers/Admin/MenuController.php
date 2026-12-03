<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\UploadsMedia;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\Portal\HeaderNavigationService;
use Illuminate\Http\Request;

// Menu header: item dropdown, bisa bertingkat lewat parent.
class MenuController extends Controller
{
    use UploadsMedia;

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $appendQuery = array_filter(['q' => $q], fn ($v) => $v !== '');

        $withParent = function () use ($q) {
            return Menu::with('parentMenu:id,name')
                ->when($q !== '', function ($query) use ($q) {
                    $cleanId = ltrim($q, '#');
                    $like = '%'.$q.'%';
                    $query->where(function ($inner) use ($like, $cleanId) {
                        if (ctype_digit($cleanId)) {
                            $inner->orWhere('id', (int) $cleanId)
                                ->orWhere('parent', (int) $cleanId);
                        }
                        $inner->orWhere('name', 'like', $like)
                            ->orWhere('english_name', 'like', $like)
                            ->orWhere('route', 'like', $like)
                            ->orWhere('content', 'like', $like)
                            ->orWhereHas('parentMenu', fn ($p) => $p->where('name', 'like', $like));
                    });
                });
        };

        $frontends = $withParent()->where('type', '2')->orderBy('order')->orderBy('id')->paginate(25, ['*'], 'f')->appends($appendQuery);
        $backends = $withParent()->where('type', '1')->orderBy('order')->orderBy('id')->paginate(25, ['*'], 'b')->appends($appendQuery);
        $rssMenus = $withParent()->where('type', '3')->orderBy('order')->orderBy('id')->paginate(25, ['*'], 'r')->appends($appendQuery);

        return view('admin.menu.index', compact('frontends', 'backends', 'rssMenus', 'q'));
    }

    public function show(int $id)
    {
        $menu = Menu::with('parentMenu:id,name')->findOrFail($id);

        return view('admin.menu.show', compact('menu'));
    }

    public function create(HeaderNavigationService $navService)
    {
        $navService->syncMainMenusToMenuParents();
        $parents = Menu::where('type', '2')->orderByRaw('CASE WHEN parent IS NULL OR parent = 0 THEN 0 ELSE 1 END')->orderBy('name')->get();

        return view('admin.menu.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);
        $data['parent'] = $request->filled('parent') ? $data['parent'] : null;
        $data['is_active'] = $request->boolean('is_active') ? 1 : 0;
        $data['is_header'] = $request->boolean('is_header') ? 1 : 0;

        if ($request->hasFile('data')) {
            $data['data'] = basename($this->storeMediaUpload($request->file('data'), 'menu', 'menu_'));
        } else {
            $data['data'] = null;
        }

        Menu::create($data);
        HeaderNavigationService::clearCache();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(int $id, HeaderNavigationService $navService)
    {
        $navService->syncMainMenusToMenuParents();
        $menu = Menu::findOrFail($id);
        $parents = Menu::where('type', '2')
            ->where('id', '!=', $id)
            ->orderByRaw('CASE WHEN parent IS NULL OR parent = 0 THEN 0 ELSE 1 END')
            ->orderBy('name')->get();

        return view('admin.menu.edit', compact('menu', 'parents'));
    }

    public function update(Request $request, int $id)
    {
        $menu = Menu::findOrFail($id);

        $data = $this->validateRequest($request);
        $data['parent'] = $request->filled('parent') ? $data['parent'] : null;
        $data['is_active'] = $request->boolean('is_active') ? 1 : 0;
        $data['is_header'] = $request->boolean('is_header') ? 1 : 0;

        if ($request->hasFile('data')) {
            $this->deleteMedia('menu/'.$menu->data);
            $data['data'] = basename($this->storeMediaUpload($request->file('data'), 'menu', 'menu_'));
        } else {
            $data['data'] = $menu->data;
        }

        $menu->update($data);
        HeaderNavigationService::clearCache();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $menu = Menu::findOrFail($id);

        if (Menu::where('parent', $id)->exists()) {
            return back()->withErrors(['menu' => 'Menu masih memiliki sub-menu, tidak dapat dihapus.']);
        }

        if (! empty($menu->data)) {
            $this->deleteMedia('menu/'.$menu->data);
        }

        $menu->delete();
        HeaderNavigationService::clearCache();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:128'],
            'english_name' => ['nullable', 'string', 'max:128'],
            'content' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'parent' => ['nullable', 'integer'],
            'route' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer'],
            'data' => ['nullable', 'file', 'image', 'max:2048'],
            'type' => ['nullable', 'in:1,2,3'],
            'position' => ['nullable', 'in:1,2,3,4,5'],
            'is_active' => ['nullable', 'integer'],
            'is_header' => ['nullable', 'integer'],
            'kolom' => ['nullable', 'integer'],
        ]);
    }
}
