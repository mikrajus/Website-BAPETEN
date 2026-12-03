@php
    $jenis = $jenis ?? 'abstrak';
    $lengkap = $jenis === 'konten';
    $placeholder = $placeholder ?? ($lengkap ? 'Tulis isi berita di sini...' : 'Ringkasan singkat berita...');
    $hintTeks = $hint ?? '';
    $warnaTeks = [
        '#000000', '#434343', '#7f8c8d', '#bdc3c7', '#ffffff', '#e74c3c', '#c0392b',
        '#e67e22', '#f39c12', '#f1c40f', '#2ecc71', '#27ae60', '#1abc9c', '#3498db',
        '#2980b9', '#9b59b6', '#8e44ad', '#e84393', '#795548', '#34495e',
    ];
    $warnaLatar = [
        '#ffffff', '#f2f2f2', '#e2e3e5', '#fff3cd', '#fdecea', '#d4edda', '#d1ecf1',
        '#e7d6f5', '#f1c40f', '#f39c12', '#e74c3c', '#2ecc71', '#1abc9c', '#3498db',
        '#2980b9', '#9b59b6', '#34495e', '#000000',
    ];
@endphp
<div class="form-group">
    <label class="control-label" for="{{ $for }}">{{ $label }}</label>

    <div class="editor" data-editor data-target="{{ $for }}">
        <div class="editor-toolbar">
            @if ($lengkap)
                <button type="button" class="btn btn-default btn-xs" data-ed-cmd="source" title="Sunting HTML"><i class="fa fa-code"></i></button>
                <span class="ed-pisah"></span>

                <select class="ed-fmt" data-ed-cmd="formatBlock" title="Format">
                    <option value="">Format</option>
                    <option value="H1">H1</option>
                    <option value="H2">H2</option>
                    <option value="H3">H3</option>
                    <option value="H4">H4</option>
                    <option value="P">Paragraf</option>
                    <option value="PRE">Kode</option>
                    <option value="BLOCKQUOTE">Kutipan</option>
                </select>

                <select class="ed-font" data-ed-cmd="fontName" title="Jenis huruf">
                    <option value="">Font</option>
                    <option value="Arial">Arial</option>
                    <option value="Georgia">Georgia</option>
                    <option value="Tahoma">Tahoma</option>
                    <option value="Times New Roman">Times New Roman</option>
                    <option value="Courier New">Courier New</option>
                </select>
                <select class="ed-font" data-ed-cmd="fontSize" title="Ukuran huruf">
                    <option value="">Ukuran</option>
                    <option value="2">Kecil</option>
                    <option value="3">Normal</option>
                    <option value="4">Besar</option>
                    <option value="5">Sangat besar</option>
                </select>
            @endif
            <span class="ed-pisah"></span>

            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="bold" title="Tebal"><i class="fa fa-bold"></i></button>
            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="italic" title="Miring"><i class="fa fa-italic"></i></button>
            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="underline" title="Garis bawah"><i class="fa fa-underline"></i></button>
            @if ($lengkap)
                <button type="button" class="btn btn-default btn-xs" data-ed-cmd="strikeThrough" title="Coret"><i class="fa fa-strikethrough"></i></button>
                <button type="button" class="btn btn-default btn-xs" data-ed-cmd="insertHorizontalRule" title="Garis pemisah">HR</button>
            @endif
            <span class="ed-pisah"></span>

            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="justifyLeft" title="Rata kiri"><i class="fa fa-align-left"></i></button>
            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="justifyCenter" title="Rata tengah"><i class="fa fa-align-center"></i></button>
            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="justifyRight" title="Rata kanan"><i class="fa fa-align-right"></i></button>
            @if ($lengkap)
                <button type="button" class="btn btn-default btn-xs" data-ed-cmd="justifyFull" title="Rata kiri-kanan"><i class="fa fa-align-justify"></i></button>
            @endif
            <span class="ed-pisah"></span>

            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="insertUnorderedList" title="Daftar poin"><i class="fa fa-list-ul"></i></button>
            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="insertOrderedList" title="Daftar angka"><i class="fa fa-list-ol"></i></button>
            @if ($lengkap)
                <button type="button" class="btn btn-default btn-xs" data-ed-cmd="outdent" title="Kurangi indentasi"><i class="fa fa-outdent"></i></button>
                <button type="button" class="btn btn-default btn-xs" data-ed-cmd="indent" title="Tambah indentasi"><i class="fa fa-indent"></i></button>
                <div class="ed-pop-wrap">
                    <button type="button" class="btn btn-default btn-xs" data-ed-pop="table" title="Tabel">
                        <i class="fa fa-table"></i> Tabel <i class="fa fa-caret-down"></i>
                    </button>
                    <div class="ed-pop ed-pop-menu" data-ed-pop-panel="table">
                        <div class="ed-menu-judul">Insert Table</div>
                        <div class="ed-tabel-ukuran">
                            <label class="ed-tabel-field">
                                <span>Baris</span>
                                <input type="number" class="ed-pop-input" data-tabel-baris value="3" min="1" max="50">
                            </label>
                            <label class="ed-tabel-field">
                                <span>Kolom</span>
                                <input type="number" class="ed-pop-input" data-tabel-kolom value="3" min="1" max="50">
                            </label>
                        </div>
                        <button type="button" class="btn btn-primary btn-xs btn-flat ed-tabel-buat" data-ed-table="insert"><i class="fa fa-plus"></i> Buat Tabel</button>
                        <div class="ed-menu-pisah"></div>
                        <button type="button" class="ed-menu-item" data-ed-table="row-above"><i class="fa fa-arrow-up"></i> Add Row Above</button>
                        <button type="button" class="ed-menu-item" data-ed-table="row-below"><i class="fa fa-arrow-down"></i> Add Row Below</button>
                        <button type="button" class="ed-menu-item" data-ed-table="col-left"><i class="fa fa-arrow-left"></i> Add Column Left</button>
                        <button type="button" class="ed-menu-item" data-ed-table="col-right"><i class="fa fa-arrow-right"></i> Add Column Right</button>
                        <div class="ed-menu-pisah"></div>
                        <button type="button" class="ed-menu-item" data-ed-table="head-add"><i class="fa fa-header"></i> Add Head</button>
                        <button type="button" class="ed-menu-item" data-ed-table="head-del"><i class="fa fa-eraser"></i> Delete Head</button>
                        <div class="ed-menu-pisah"></div>
                        <button type="button" class="ed-menu-item ed-menu-bahaya" data-ed-table="col-del"><i class="fa fa-columns"></i> Delete Column</button>
                        <button type="button" class="ed-menu-item ed-menu-bahaya" data-ed-table="row-del"><i class="fa fa-minus-square-o"></i> Delete Row</button>
                        <button type="button" class="ed-menu-item ed-menu-bahaya" data-ed-table="table-del"><i class="fa fa-trash"></i> Delete Table</button>
                    </div>
                </div>
            @endif
            <span class="ed-pisah"></span>

            <div class="ed-pop-wrap">
                <button type="button" class="btn btn-default btn-xs" data-ed-pop="link" title="Sisipkan tautan">
                    <i class="fa fa-link"></i> Tautan <i class="fa fa-caret-down"></i>
                </button>
                <div class="ed-pop" data-ed-pop-panel="link">
                    <div class="ed-pop-judul">Sisipkan Tautan</div>
                    <label class="ed-pop-label">Teks tautan</label>
                    <input type="text" class="ed-pop-input" data-link-text placeholder="Teks yang ditampilkan">
                    <label class="ed-pop-label">URL tautan</label>
                    <input type="text" class="ed-pop-input" data-link-url placeholder="https://contoh.com">
                    <label class="ed-pop-check">
                        <input type="checkbox" data-link-blank> Buka di tab baru
                    </label>
                    <div class="ed-pop-aksi">
                        <button type="button" class="btn btn-primary btn-xs btn-flat" data-link-ok>Simpan</button>
                        <button type="button" class="btn btn-default btn-xs btn-flat" data-link-batal>Batal</button>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="unlink" title="Hapus tautan"><i class="fa fa-chain-broken"></i></button>

            @if ($lengkap)
                <div class="ed-pop-wrap">
                    <button type="button" class="btn btn-default btn-xs" data-ed-pop="image" title="Sisipkan gambar">
                        <i class="fa fa-picture-o"></i> Gambar <i class="fa fa-caret-down"></i>
                    </button>
                    <div class="ed-pop ed-pop-lebar" data-ed-pop-panel="image">
                        <div class="ed-pop-judul">Sisipkan Gambar</div>
                        <label class="ed-pop-label">Pilih gambar dari komputer (klik gambar di konten untuk Resize / Pan &amp; Zoom Crop)</label>
                        <input type="file" class="ed-pop-file" data-image-file accept="image/jpeg,image/png,image/gif,image/webp,image/bmp">
                        <label class="ed-pop-label">atau tempel URL gambar</label>
                        <input type="text" class="ed-pop-input" data-image-url placeholder="https://contoh.com/gambar.jpg">
                        <label class="ed-pop-label">Keterangan gambar (alt)</label>
                        <input type="text" class="ed-pop-input" data-image-alt placeholder="Teks alternatif (opsional)">
                        <div class="ed-pop-aksi">
                            <button type="button" class="btn btn-primary btn-xs btn-flat" data-image-ok>Sisipkan</button>
                            <button type="button" class="btn btn-default btn-xs btn-flat" data-link-batal>Batal</button>
                        </div>
                        <div class="ed-pop-status" data-image-status></div>
                    </div>
                </div>
                <div class="ed-pop-wrap">
                    <button type="button" class="btn btn-default btn-xs" data-ed-pop="video" title="Sisipkan video">
                        <i class="fa fa-video-camera"></i> Video <i class="fa fa-caret-down"></i>
                    </button>
                    <div class="ed-pop ed-pop-lebar" data-ed-pop-panel="video">
                        <div class="ed-pop-judul">Sisipkan Video</div>
                        <label class="ed-pop-label">Video Embed Code atau YouTube/Vimeo Link</label>
                        <textarea class="ed-pop-input ed-pop-teks" data-video-isi rows="4" placeholder="Tempel kode embed (iframe) atau tautan YouTube/Vimeo"></textarea>
                        <div class="ed-pop-aksi">
                            <button type="button" class="btn btn-primary btn-xs btn-flat" data-video-ok>Simpan</button>
                            <button type="button" class="btn btn-default btn-xs btn-flat" data-link-batal>Batal</button>
                        </div>
                        <div class="ed-pop-status" data-video-status></div>
                    </div>
                </div>
                <div class="ed-pop-wrap">
                    <button type="button" class="btn btn-default btn-xs" data-ed-pop="file" title="Sisipkan berkas">
                        <i class="fa fa-paperclip"></i> Berkas <i class="fa fa-caret-down"></i>
                    </button>
                    <div class="ed-pop ed-pop-lebar" data-ed-pop-panel="file">
                        <div class="ed-pop-judul">Sisipkan Berkas</div>
                        <label class="ed-pop-label">Pilih berkas dari komputer</label>
                        <input type="file" class="ed-pop-file" data-file-input>
                        <label class="ed-pop-label">atau tempel URL berkas</label>
                        <input type="text" class="ed-pop-input" data-file-url placeholder="https://contoh.com/dokumen.pdf">
                        <label class="ed-pop-label">Teks tautan (opsional)</label>
                        <input type="text" class="ed-pop-input" data-file-text placeholder="Unduh dokumen">
                        <div class="ed-pop-aksi">
                            <button type="button" class="btn btn-primary btn-xs btn-flat" data-file-ok>Simpan</button>
                            <button type="button" class="btn btn-default btn-xs btn-flat" data-link-batal>Batal</button>
                        </div>
                        <div class="ed-pop-status" data-file-status></div>
                    </div>
                </div>
            @endif
            <span class="ed-pisah"></span>

            <div class="ed-pop-wrap">
                <button type="button" class="btn btn-default btn-xs" data-ed-pop="fore" title="Warna huruf">
                    <i class="fa fa-font"></i> Warna huruf <i class="fa fa-caret-down"></i>
                </button>
                <div class="ed-pop" data-ed-pop-panel="fore">
                    <div class="ed-pop-judul">Warna Huruf</div>
                    <div class="ed-swatches">
                        @foreach ($warnaTeks as $w)
                            <button type="button" class="ed-swatch" data-ed-cmd="foreColor" data-ed-val="{{ $w }}" style="background: {{ $w }}" title="{{ $w }}"></button>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="ed-pop-wrap">
                <button type="button" class="btn btn-default btn-xs" data-ed-pop="back" title="Warna latar (sorot)">
                    <i class="fa fa-paint-brush"></i> Warna latar <i class="fa fa-caret-down"></i>
                </button>
                <div class="ed-pop" data-ed-pop-panel="back">
                    <div class="ed-pop-judul">Warna Latar (Sorot)</div>
                    <div class="ed-swatches">
                        @foreach ($warnaLatar as $w)
                            <button type="button" class="ed-swatch" data-ed-cmd="backColor" data-ed-val="{{ $w }}" style="background: {{ $w }}" title="{{ $w }}"></button>
                        @endforeach
                    </div>
                </div>
            </div>
            <span class="ed-pisah"></span>

            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="undo" title="Urungkan"><i class="fa fa-undo"></i></button>
            <button type="button" class="btn btn-default btn-xs" data-ed-cmd="redo" title="Ulangi"><i class="fa fa-repeat"></i></button>
        </div>

        <div class="editor-area" data-editor-area contenteditable="true" data-placeholder="{{ $placeholder }}">{!! $value !!}</div>
        <textarea id="{{ $for }}" name="{{ $for }}" class="editor-sync">{{ $value }}</textarea>
    </div>

    @if (filled($hintTeks))
        <span class="form-hint">{!! $hintTeks !!}</span>
    @endif
</div>
