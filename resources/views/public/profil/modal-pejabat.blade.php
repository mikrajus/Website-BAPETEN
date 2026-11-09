<div class="pejabat-modal-backdrop" id="pejabatModal" onclick="if(event.target===this) closePejabatModal()">
    <div class="pejabat-modal">
        <div class="pm-header">
            <div>
                <div class="pm-kicker">PROFIL PEJABAT &amp; UNIT KERJA</div>
                <h3 id="pmRole" class="pm-role-title">Jabatan</h3>
            </div>
            <button type="button" class="pm-close-btn" onclick="closePejabatModal()">&times;</button>
        </div>
        <div class="pm-body">
            <div class="pm-person-row">
                <div class="pm-person-avatar">
                    <i class="fa fa-user"></i>
                </div>
                <div>
                    <div id="pmName" class="pm-person-name">Nama Pejabat</div>
                    <div id="pmRank" class="pm-person-rank">Pangkat / Golongan</div>
                </div>
            </div>
            <div class="pm-duty-box">
                <div class="pm-duty-label">Tugas &amp; Tanggung Jawab Unit</div>
                <p id="pmDesc" class="pm-duty-desc"></p>
            </div>
        </div>
    </div>
</div>

