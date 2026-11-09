<button type="button" class="a11y-fab" onclick="toggleA11yPanel()" title="{{ ($isEn ?? false) ? 'Accessibility Menu' : 'Menu Aksesibilitas' }}" aria-label="{{ ($isEn ?? false) ? 'Accessibility Menu' : 'Menu Aksesibilitas' }}">
    <i class="fa fa-universal-access"></i>
</button>

<div class="a11y-panel" id="a11yPanel">
    <div class="a11y-header">
        <span><i class="fa fa-universal-access" style="margin-right:6px;"></i> {{ ($isEn ?? false) ? 'Accessibility Menu' : 'Menu Aksesibilitas' }}</span>
        <button type="button" onclick="toggleA11yPanel()">&times;</button>
    </div>
    <div class="a11y-sub">{{ ($isEn ?? false) ? 'ACCESSIBILITY OPTIONS' : 'PILIHAN AKSESIBILITAS' }}</div>
    <div class="a11y-list">
        <div class="a11y-row">
            <span class="a11y-row-label"><i class="fa fa-hand-pointer-o"></i> {{ ($isEn ?? false) ? 'Motor Impaired' : 'Gangguan Motorik' }}</span>
            <label class="switch"><input type="checkbox" onchange="toggleA11yMode('a11y-motorik', this.checked)"><span class="slider-toggle"></span></label>
        </div>
        <div class="a11y-row">
            <span class="a11y-row-label"><i class="fa fa-volume-up"></i> {{ ($isEn ?? false) ? 'Screen Reader (Blind)' : 'Netra Total' }}</span>
            <label class="switch"><input type="checkbox" onchange="toggleA11yMode('a11y-screenreader', this.checked)"><span class="slider-toggle"></span></label>
        </div>
        <div class="a11y-row">
            <span class="a11y-row-label"><i class="fa fa-adjust"></i> {{ ($isEn ?? false) ? 'Color Blindness' : 'Buta warna' }}</span>
            <label class="switch"><input type="checkbox" onchange="toggleA11yMode('a11y-colorblind', this.checked)"><span class="slider-toggle"></span></label>
        </div>
        <div class="a11y-row">
            <span class="a11y-row-label"><i class="fa fa-font"></i> {{ ($isEn ?? false) ? 'Dyslexia Friendly' : 'Disleksia' }}</span>
            <label class="switch"><input type="checkbox" onchange="toggleA11yMode('a11y-dyslexia', this.checked)"><span class="slider-toggle"></span></label>
        </div>
        <div class="a11y-row">
            <span class="a11y-row-label"><i class="fa fa-eye"></i> {{ ($isEn ?? false) ? 'Low Vision' : 'Penglihatan rendah' }}</span>
            <label class="switch"><input type="checkbox" onchange="toggleA11yMode('a11y-lowvision', this.checked)"><span class="slider-toggle"></span></label>
        </div>
        <div class="a11y-row">
            <span class="a11y-row-label"><i class="fa fa-lightbulb-o"></i> {{ ($isEn ?? false) ? 'Cognitive & Learning' : 'Kognitif & Pembelajaran' }}</span>
            <label class="switch"><input type="checkbox" onchange="toggleA11yMode('a11y-cognitive', this.checked)"><span class="slider-toggle"></span></label>
        </div>
        <div class="a11y-row">
            <span class="a11y-row-label"><i class="fa fa-bolt"></i> {{ ($isEn ?? false) ? 'Seizure & Epileptic Safe' : 'Kejang dan Epilepsi' }}</span>
            <label class="switch"><input type="checkbox" onchange="toggleA11yMode('a11y-epilepsi', this.checked)"><span class="slider-toggle"></span></label>
        </div>
        <div class="a11y-row">
            <span class="a11y-row-label"><i class="fa fa-crosshairs"></i> {{ ($isEn ?? false) ? 'ADHD Focus Guide' : 'ADHD' }}</span>
            <label class="switch"><input type="checkbox" onchange="toggleA11yMode('a11y-adhd', this.checked)"><span class="slider-toggle"></span></label>
        </div>
    </div>
</div>

