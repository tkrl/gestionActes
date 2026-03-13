import cameroonData from './cameroun-data';

function $(id) { return document.getElementById(id); }

async function fetchPrimaryCentres() {
    try {
        const res = await fetch('/admin/centres/api/primary/list', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return [];
        const data = await res.json();
        return data;
    } catch (e) {
        console.warn('Impossible de charger les centres primaires', e);
        return [];
    }
}

function showFormAlert(message, type = 'danger') {
    const el = $('formAlert');
    if (!el) return;
    el.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
    el.style.display = '';
}

function clearFormAlert() {
    const el = $('formAlert');
    if (!el) return;
    el.innerHTML = '';
    el.style.display = 'none';
}

async function checkCodeAvailable(code) {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    try {
        const res = await fetch('/admin/centres/api/check-code', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ code })
        });
        if (!res.ok) return { available: false };
        return await res.json();
    } catch (e) {
        console.warn('checkCodeAvailable error', e);
        return { available: false };
    }
}

export function initCenterForm() {
    const form = $('centreForm');
    const typeSelect = $('type');
    const regionSelect = $('region');
    const departementSelect = $('departement');
    const communeSelect = $('commune');
    const primaryFields = $('primary-fields');
    const secondaryFields = $('secondary-fields');
    const primaryCenterSelect = $('primary_center_id');

    // Populate regions
    function loadRegions() {
        regionSelect.innerHTML = '<option value="">Sélectionnez...</option>';
        Object.keys(cameroonData).forEach(key => {
            const region = cameroonData[key];
            const opt = document.createElement('option');
            opt.value = region.nom;
            opt.textContent = region.nom;
            regionSelect.appendChild(opt);
        });
        // Restore old value if present
        const old = regionSelect.getAttribute('data-old');
        if (old) regionSelect.value = old;
    }

    // Populate departements based on region name
    function loadDepartements(regionName) {
        departementSelect.innerHTML = '<option value="">Sélectionnez...</option>';
        communeSelect.innerHTML = '<option value="">Sélectionnez...</option>';
        if (!regionName) return;
        const regionKey = Object.keys(cameroonData).find(k => cameroonData[k].nom === regionName);
        if (!regionKey) return;
        const departements = cameroonData[regionKey].departements || {};
        Object.keys(departements).forEach(dk => {
            const dep = departements[dk];
            const opt = document.createElement('option');
            opt.value = dep.nom;
            opt.textContent = dep.nom;
            departementSelect.appendChild(opt);
        });
    }

    // Populate communes based on departement name
    function loadCommunes(regionName, departementName) {
        communeSelect.innerHTML = '<option value="">Sélectionnez...</option>';
        if (!regionName || !departementName) return;
        const regionKey = Object.keys(cameroonData).find(k => cameroonData[k].nom === regionName);
        if (!regionKey) return;
        const departements = cameroonData[regionKey].departements || {};
        const depKey = Object.keys(departements).find(k => departements[k].nom === departementName);
        if (!depKey) return;
        const communes = departements[depKey].communes || [];
        communes.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c;
            opt.textContent = c;
            communeSelect.appendChild(opt);
        });
    }

    // Show/hide fields by type
    function toggleFields() {
        const type = typeSelect.value;
        if (type === 'primary') {
            primaryFields.style.display = '';
            secondaryFields.style.display = 'none';
        } else if (type === 'secondary') {
            primaryFields.style.display = 'none';
            secondaryFields.style.display = '';
        } else {
            primaryFields.style.display = 'none';
            secondaryFields.style.display = 'none';
        }
    }

    // Client-side validation
    function validateForm() {
        const errors = [];
        const nom = $('nom')?.value?.trim();
        const type = typeSelect?.value;
        const region = regionSelect?.value;
        const departement = departementSelect?.value;
        const commune = communeSelect?.value;
        const code = $('code')?.value?.trim();

        if (!nom) errors.push('Le nom du centre est requis.');
        if (!type) errors.push('Le type de centre est requis.');
        if (!region) errors.push('La région est requise.');
        if (!departement) errors.push('Le département est requis.');
        if (!commune) errors.push('La commune est requise.');
        if (!code) errors.push('Le code du centre est requis.');
        else if (!/^[A-Z]{2}[0-9]{4}$/.test(code)) errors.push('Le code doit être au format 2 lettres + 4 chiffres (ex: YD3001).');

        if (type === 'primary') {
            const municipality = $('municipality')?.value?.trim();
            const city = $('city')?.value?.trim();
            if (!municipality) errors.push('La municipalité est requise pour un centre primaire.');
            if (!city) errors.push('La ville est requise pour un centre primaire.');
        }

        if (type === 'secondary') {
            const neighborhood = $('neighborhood')?.value?.trim();
            const primaryId = primaryCenterSelect?.value;
            if (!neighborhood) errors.push('Le quartier/localité est requis pour un centre secondaire.');
            if (!primaryId) errors.push('Le centre primaire rattaché est requis pour un centre secondaire.');
        }

        return errors;
    }

    // Submit handler: validate, check code availability, then submit
    form && form.addEventListener('submit', async function (e) {
        e.preventDefault();
        clearFormAlert();
        const errors = validateForm();
        if (errors.length) {
            showFormAlert(errors.join('<br>'), 'danger');
            return;
        }

        // Vérifier la disponibilité du code
        const code = $('code')?.value?.trim();
        const result = await checkCodeAvailable(code);
        if (!result.available) {
            showFormAlert('Ce code de centre est déjà utilisé. Choisissez-en un autre.', 'danger');
            return;
        }

        // Tout est OK -> soumettre
        form.submit();
    });

    // Event listeners
    regionSelect && regionSelect.addEventListener('change', function() {
        loadDepartements(this.value);
    });

    departementSelect && departementSelect.addEventListener('change', function() {
        loadCommunes(regionSelect.value, this.value);
    });

    typeSelect && typeSelect.addEventListener('change', toggleFields);

    // Initialize
    loadRegions();
    toggleFields();

    // Load primary centres into dropdown (AJAX) and preserve server-rendered if fetch fails
    (async () => {
        const list = await fetchPrimaryCentres();
        if (list && list.length && primaryCenterSelect) {
            primaryCenterSelect.innerHTML = '<option value="">-- Sélectionner un centre primaire --</option>';
            list.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = (c.townhall_name || c.nom || '') + ' (' + (c.center_code || '') + ')';
                primaryCenterSelect.appendChild(opt);
            });
        }
    })();
}

// Auto-init if used directly in a script tag
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('centreForm')) {
        initCenterForm();
    }
});
