<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\UploadsMedia;
use App\Http\Controllers\Controller;
use App\Models\MainMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Menu utama: daftar link navigasi di situs.
class MainMenuController extends Controller
{
    use UploadsMedia;

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $mainMenus = MainMenu::with('parent:id,nama,parent_id')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.$q.'%';
                $query->where(function ($inner) use ($like) {
                    $inner->where('nama', 'like', $like)
                        ->orWhere('nama_en', 'like', $like)
                        ->orWhere('slug', 'like', $like)
                        ->orWhere('url', 'like', $like)
                        ->orWhereHas('parent', fn ($p) => $p->where('nama', 'like', $like));
                });
            })
            ->orderBy('order')
            ->orderBy('id')
            ->paginate(20)
            ->appends(array_filter(['q' => $q], fn ($v) => $v !== ''));

        return view('admin.main-menu.index', compact('mainMenus', 'q'));
    }

    public function create()
    {
        $parents = MainMenu::where('status', 1)->orderBy('order')->get();

        return view('admin.main-menu.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRequest($request);
        $data['parent_id'] = $request->filled('parent_id') ? $data['parent_id'] : null;
        $data['url'] = (string) ($data['url'] ?? '');
        $data['order'] = $request->filled('order')
            ? (int) $request->input('order')
            : ((int) MainMenu::max('order')) + 1;

        if ($request->hasFile('icon')) {
            $data['icon'] = basename($this->storeMediaUpload($request->file('icon'), 'main_menu', 'main_menu_'));
        } else {
            $data['icon'] = $request->input('icon', '');
        }

        $data['created_at'] = now();
        $data['updated_at'] = now();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        MainMenu::create($data);
        $navService = app(\App\Services\Portal\HeaderNavigationService::class);
        $navService->syncMainMenusToMenuParents();
        $navService::clearCache();

        return redirect()->route('admin.main-menu.index')->with('success', 'Menu utama berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $mainMenu = MainMenu::findOrFail($id);

        return view('admin.main-menu.show', compact('mainMenu'));
    }

    public function edit(int $id)
    {
        $mainMenu = MainMenu::findOrFail($id);
        $parents = MainMenu::where('status', 1)->where('id', '!=', $id)->orderBy('order')->get();

        return view('admin.main-menu.edit', compact('mainMenu', 'parents'));
    }

    public function update(Request $request, int $id)
    {
        $mainMenu = MainMenu::findOrFail($id);

        $data = $this->validateRequest($request);
        $data['parent_id'] = $request->filled('parent_id') ? $data['parent_id'] : null;
        $data['url'] = (string) ($data['url'] ?? '');

        if ($request->hasFile('icon')) {
            $this->deleteMedia('main_menu/'.$mainMenu->icon);
            $data['icon'] = basename($this->storeMediaUpload($request->file('icon'), 'main_menu', 'main_menu_'));
        } else {
            $data['icon'] = $request->input('icon', $mainMenu->icon);
        }

        $data['updated_at'] = now();
        $data['updated_by'] = Auth::id();

        $mainMenu->update($data);
        $navService = app(\App\Services\Portal\HeaderNavigationService::class);
        $navService->syncMainMenusToMenuParents();
        $navService::clearCache();

        return redirect()->route('admin.main-menu.index')->with('success', 'Menu utama berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $mainMenu = MainMenu::findOrFail($id);

        $this->deleteMedia('main_menu/'.$mainMenu->icon);
        $mainMenu->delete();
        \App\Services\Portal\HeaderNavigationService::clearCache();

        return redirect()->route('admin.main-menu.index')->with('success', 'Menu utama berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'parent_id' => ['nullable', 'exists:main_menu,id'],
            'nama' => ['required', 'string', 'max:64'],
            'nama_en' => ['required', 'string', 'max:64'],
            'slug' => ['required', 'string', 'max:64'],
            'icon' => ['nullable', 'file', 'image', 'max:2048'],
            'color' => ['nullable', 'string', 'max:64'],
            'url' => ['nullable', 'string'],
            'order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'integer'],
        ]);
    }
}
