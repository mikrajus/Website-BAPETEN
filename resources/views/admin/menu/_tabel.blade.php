@php
    $posLabels = ['1' => 'Kiri', '2' => 'Atas', '3' => 'Kanan', '4' => 'Tengah', '5' => 'Bawah'];
@endphp
<table class="table table-hover">
    <thead>
        <tr>
            <th class="w-56">#</th>
            <th class="w-110">Action</th>
            <th class="w-170">Name</th>
            <th class="w-170">English Name</th>
            <th class="w-150">Parent</th>
            <th class="w-230">Route</th>
            <th class="w-55 t-align-c">Order</th>
            <th class="w-90 t-align-c">Position</th>
            <th class="w-90 t-align-c">Status Aktif</th>
            <th class="w-120 t-align-c">Status Header</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($items as $m)
            <tr>
                <td><code>#{{ $m->id }}</code></td>
                <td>
                    <div class="dropdown dropdown-aksi d-ib">
                        <button type="button" class="btn btn-default btn-sm btn-flat dropdown-toggle"
                                data-dropdown title="Action menu">
                            Action <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            <li class="catatan">Action Menu</li>
                            <li>
                                <a href="{{ route('admin.menu.show', $m->id) }}" title="Lihat detail menu ini">
                                    <i class="fa fa-eye"></i> Lihat
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.menu.edit', $m->id) }}" title="Ubah menu ini">
                                    <i class="fa fa-pencil"></i> Edit
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <form class="d-ib m-0" action="{{ route('admin.menu.destroy', $m->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus menu &quot;{{ addslashes(trim(strip_tags($m->name))) }}&quot;? Tindakan ini tidak bisa dibatalkan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="teks-hapus" title="Hapus menu ini">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </td>
                <td class="t-strong">
                    {{ trim(strip_tags($m->name)) }}
                    @if ($m->parent && $m->parentMenu)
                        <span class="label label-default" title="Submenu dari #{{ $m->parent }}">sub</span>
                    @endif
                </td>
                <td>{{ trim(strip_tags($m->english_name ?: '')) ?: '&ndash;' }}</td>
                <td>
                    @if ($m->parent && $m->parentMenu)
                        <a href="{{ route('admin.menu.show', $m->parentMenu->id) }}"
                           title="Lihat menu induk">{{ trim(strip_tags($m->parentMenu->name)) }}</a>
                        <span class="t-sub">#{{ $m->parent }}</span>
                    @else
                        <span class="t-sub">&ndash;</span>
                    @endif
                </td>
                <td>
                    @if ($m->route)
                        @php $tampilRoute = preg_replace('~^https?://(www\.)?~', '', (string) $m->route); @endphp
                        <span class="t-url">
                            <a class="break-all" href="{{ $m->route }}" target="_blank" rel="noopener" title="{{ $m->route }}"
                              >{{ Str::limit($tampilRoute, 42) }}</a>
                        </span>
                    @else
                        <span class="t-sub">&ndash;</span>
                    @endif
                </td>
                <td class="t-align-c"><code>{{ $m->order }}</code></td>
                <td class="t-align-c">
                    <span class="t-sub">{{ $posLabels[(string) $m->position] ?? ($m->position ?? '-') }}</span>
                </td>
                <td class="t-align-c">
                    @if ((int) $m->is_active === 1)
                        <span class="label label-success">Aktif</span>
                    @else
                        <span class="label label-default">Nonaktif</span>
                    @endif
                </td>
                <td class="t-align-c">
                    @if ((int) $m->is_header === 1)
                        <span class="label label-primary">Ya</span>
                    @else
                        <span class="label label-default">Tidak</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10">
                    <div class="empty">
                        <div class="empty-ico"><i class="fa fa-list"></i></div>
                        <p>Tidak ada menu pada kelompok ini</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
