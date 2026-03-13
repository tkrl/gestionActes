// Fonctions pour peupler les dropdowns avec les données du Cameroun

function populateRegions() {
    const regionSelect = document.getElementById('region');
    if (!regionSelect) return;
    regionSelect.innerHTML = '<option value="">Sélectionnez...</option>';
    Object.keys(cameroonData).forEach(key => {
        const option = document.createElement('option');
        option.value = key;
        option.textContent = cameroonData[key].nom;
        regionSelect.appendChild(option);
    });
}

function populateCities(regionKey) {
    const citySelect = document.getElementById('city');
    if (!citySelect) return;
    citySelect.innerHTML = '<option value="">Sélectionnez...</option>';
    if (!regionKey || !cameroonData[regionKey]) return;
    const region = cameroonData[regionKey];
    const cities = new Set();
    Object.values(region.departements).forEach(dept => {
        dept.communes.forEach(commune => cities.add(commune));
    });
    Array.from(cities).sort().forEach(city => {
        const option = document.createElement('option');
        option.value = city;
        option.textContent = city;
        citySelect.appendChild(option);
    });
}

document.addEventListener('DOMContentLoaded', function () {
  // Sélecteurs
  const form = document.getElementById('centreForm');
  if (!form) return;

  const centerType = document.getElementById('center_type');
  const primaryFields = document.getElementById('primary_fields');
  const secondaryFields = document.getElementById('secondary_fields');
  const centerCode = document.getElementById('center_code');
  const generateCodeBtn = document.getElementById('generateCodeBtn');
  const copyCodeBtn = document.getElementById('copyCodeBtn');
  const regionSelect = document.getElementById('region');
  const citySelect = document.getElementById('city');
  const municipality = document.getElementById('municipality');
  const username = document.getElementById('username');
  const generateMatriculeBtn = document.getElementById('generateMatriculeBtn');
  const password = document.getElementById('password');
  const togglePassword = document.getElementById('togglePassword');
  const strengthBar = document.querySelector('.password-strength .bar');
  const strengthLabel = document.getElementById('strengthLabel');
  const formAlert = document.getElementById('formAlert');

  // Peupler les dropdowns région et ville
  populateRegions();
  regionSelect.addEventListener('change', function() {
    populateCities(this.value);
  });

  // Map codes régions
  const regionCodes = {
    centre: 'CE', littoral: 'LI', ouest: 'OU', nord: 'NO', extreme_nord: 'EN',
    adamaoua: 'AD', est: 'ES', sud: 'SU', sud_ouest: 'SO', nord_ouest: 'NW'
  };

  // Mapping region -> villes (principales)
  const regionCities = {
    centre: ['Yaounde', 'Mbalmayo', 'Obala', 'Etoa-Meki', 'Nsimalen'],
    littoral: ['Douala', 'Edea', 'Nkongsamba', 'Dibombari', 'Bonaberi'],
    ouest: ['Bafoussam', 'Dschang', 'Bafang', 'Foumban', 'Bandjoun'],
    nord: ['Garoua', 'Pitoa', 'Guider', 'Mayo-Oulo'],
    extreme_nord: ['Maroua', 'Kousseri', 'Mora', 'Fotokol'],
    adamaoua: ['Ngaoundere', 'Meiganga', 'Tibati'],
    est: ['Bertoua', 'Yokadouma', 'Lomie'],
    sud: ['Ebolowa', 'Kribi', 'Ambam'],
    sud_ouest: ['Buea', 'Limbe', 'Kumba', 'Mamfe'],
    nord_ouest: ['Bamenda', 'Kumbo', 'Mbengwi', 'Ndop']
  };

  // Mapping city -> arrondissements/communes (quand applicables)
  const cityArrondissements = {
    'Yaounde': ['Yaoundé I', 'Yaoundé II', 'Yaoundé III', 'Yaoundé IV', 'Yaoundé V', 'Yaoundé VI'],
    'Douala': ['Douala I', 'Douala II', 'Douala III', 'Douala IV', 'Douala V', 'Douala VI', 'Douala VII', 'Douala VIII'],
    'Bafoussam': ['Bafoussam I', 'Bafoussam II', 'Bafoussam III'],
    'Bamenda': ['Bamenda I', 'Bamenda II', 'Bamenda III'],
    'Ngaoundere': ['Ngaoundéré Centre', 'Ngaoundéré Sud'],
    'Edea': ['Edea (Commune)'],
    'Nkongsamba': ['Nkongsamba I', 'Nkongsamba II'],
    'Limbe': ['Limbe I', 'Limbe II', 'Limbe III'],

    // Cities without arrondissements (treated as none)
    'Mbalmayo': [], 'Obala': [], 'Etoa-Meki': [], 'Nsimalen': [],
    'Dibombari': [], 'Bonaberi': [], 'Dschang': [], 'Bafang': [], 'Foumban': [], 'Bandjoun': [],
    'Garoua': [], 'Pitoa': [], 'Guider': [], 'Mayo-Oulo': [],
    'Maroua': [], 'Kousseri': [], 'Mora': [], 'Fotokol': [],
    'Meiganga': [], 'Tibati': [], 'Bertoua': [], 'Yokadouma': [], 'Lomie': [],
    'Ebolowa': [], 'Kribi': [], 'Ambam': [], 'Buea': [], 'Kumba': [], 'Mamfe': [],
    'Kumbo': [], 'Mbengwi': [], 'Ndop': []
  };

  // Show/hide by center type
  centerType.addEventListener('change', () => {
    const val = centerType.value;
    if (val === 'primary') {
      primaryFields.style.display = '';
      secondaryFields.style.display = 'none';
    } else if (val === 'secondary') {
      primaryFields.style.display = 'none';
      secondaryFields.style.display = '';
    } else {
      primaryFields.style.display = 'none';
      secondaryFields.style.display = 'none';
    }
  });

  // Helpers
  function clearSelect(selectEl) {
    while (selectEl && selectEl.options.length > 0) selectEl.remove(0);
  }

  // Generate center code (prefix from region or city)
  function generateCenterCode() {
    const city = citySelect?.value || '';
    const region = regionSelect?.value || '';
    let prefix = 'XX';
    if (city) {
      prefix = city.slice(0,2).toUpperCase().replace(/[^A-Z]/g,'');
      if (prefix.length < 2) prefix = (regionCodes[region] || 'XX');
    } else if (region && regionCodes[region]) {
      prefix = regionCodes[region];
    }
    const rand = Math.floor(1000 + Math.random() * 9000);
    return prefix + String(rand).padStart(4,'0');
  }

  generateCodeBtn?.addEventListener('click', () => {
    centerCode.value = generateCenterCode();
    centerCode.dispatchEvent(new Event('input'));
  });

  copyCodeBtn?.addEventListener('click', async () => {
    if (!centerCode.value) return;
    try {
      await navigator.clipboard.writeText(centerCode.value);
      showAlert('Code copié dans le presse-papiers.', 'success');
    } catch (e) {
      showAlert('Impossible de copier (permissions).', 'danger');
    }
  });

  function generateMatricule() {
    const year = new Date().getFullYear().toString().slice(2);
    const rand = Math.floor(1000 + Math.random() * 9000);
    return 'AG' + year + String(rand).padStart(4,'0');
  }

  generateMatriculeBtn?.addEventListener('click', () => {
    username.value = generateMatricule();
    username.dispatchEvent(new Event('input'));
  });

  togglePassword?.addEventListener('click', () => {
    if (password.type === 'password') {
      password.type = 'text';
      togglePassword.innerHTML = '<i class="far fa-eye-slash"></i>';
    } else {
      password.type = 'password';
      togglePassword.innerHTML = '<i class="far fa-eye"></i>';
    }
  });

  password?.addEventListener('input', () => {
    const val = password.value || '';
    const strength = calcStrength(val);
    const percent = Math.min(100, strength * 20);
    if (strengthBar) {
      strengthBar.style.width = percent + '%';
      if (strength <= 1) strengthBar.style.background = '#ff4d4f';
      else if (strength <= 3) strengthBar.style.background = '#ffb020';
      else strengthBar.style.background = '#34d399';
    }
    if (strengthLabel) {
      if (strength <= 1) strengthLabel.textContent = 'Faible';
      else if (strength <= 3) strengthLabel.textContent = 'Moyen';
      else strengthLabel.textContent = 'Fort';
    }
  });

  function calcStrength(s) {
    let score = 0;
    if (!s) return 0;
    if (s.length >= 8) score++;
    if (/[a-z]/.test(s)) score++;
    if (/[A-Z]/.test(s)) score++;
    if (/\d/.test(s)) score++;
    if (/[@$!%*?&]/.test(s)) score++;
    return score;
  }

  function setInvalid(el, message) {
    el.classList.add('is-invalid');
    const fb = el.parentElement.querySelector('.invalid-feedback') || el.parentElement.parentElement.querySelector('.invalid-feedback');
    if (fb) fb.textContent = message;
  }
  function clearInvalid(el) { el.classList.remove('is-invalid'); }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    clearAlert();
    let valid = true;

    if (!centerCode.value || !/^[A-Z]{2}[0-9]{4}$/.test(centerCode.value)) {
      setInvalid(centerCode, 'Code du centre requis (2 lettres + 4 chiffres).');
      valid = false;
    } else clearInvalid(centerCode);

    if (!centerType.value) {
      setInvalid(centerType, 'Choisissez le type de centre.');
      valid = false;
    } else clearInvalid(centerType);

    if (!username.value || !/^[A-Z]{2}[0-9]{6}$/.test(username.value)) {
      setInvalid(username, 'Matricule invalide (2 lettres + 6 chiffres).');
      valid = false;
    } else clearInvalid(username);

    const passPattern = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;
    if (!password.value || !passPattern.test(password.value)) {
      setInvalid(password, 'Mot de passe invalide (min 8, maj, min, chiffre, spécial).');
      valid = false;
    } else clearInvalid(password);

    const agentRole = document.getElementById('agent_role');
    if (!agentRole.value) {
      setInvalid(agentRole, 'Choisissez la fonction.');
      valid = false;
    } else clearInvalid(agentRole);

    if (centerType.value === 'primary') {
      if (!regionSelect.value) {
        setInvalid(regionSelect, 'Choisissez la région.');
        valid = false;
      } else clearInvalid(regionSelect);
    }

    if (centerType.value === 'secondary') {
      const primaryCenter = document.getElementById('primary_center');
      if (!primaryCenter.value) {
        setInvalid(primaryCenter, 'Choisissez le centre primaire rattaché.');
        valid = false;
      } else clearInvalid(primaryCenter);
    }

    if (!valid) {
      showAlert('Veuillez corriger les erreurs indiquées.', 'danger');
      return;
    }

    showAlert('Validation OK — formulaire prêt à être envoyé au backend.', 'success');
    document.getElementById('submitBtn').disabled = true;
    // If you want to submit to backend, uncomment the next line:
    // form.submit();
  });

  function showAlert(message, type = 'info') {
    if (!formAlert) return;
    formAlert.style.display = '';
    formAlert.className = 'alert alert-' + (type === 'danger' ? 'danger' : (type === 'success' ? 'success' : 'info'));
    formAlert.innerHTML = message;
    setTimeout(() => { formAlert.style.display = 'none'; }, 6000);
  }
  function clearAlert() { if (formAlert) { formAlert.style.display = 'none'; formAlert.innerHTML = ''; } }

  // region -> cities listener
  regionSelect?.addEventListener('change', function () {
    const region = this.value;
    clearSelect(citySelect);

    const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.text = 'Sélectionnez une ville...';
    citySelect.appendChild(defaultOption);

    if (!region || !regionCities[region]) {
      const opt = document.createElement('option');
      opt.value = 'other';
      opt.text = 'Autre (préciser)';
      citySelect.appendChild(opt);

      clearSelect(municipality);
      municipality.disabled = true;
      const opt2 = document.createElement('option');
      opt2.value = '';
      opt2.text = 'Non applicable';
      municipality.appendChild(opt2);
      return;
    }

    regionCities[region].forEach(cityName => {
      const o = document.createElement('option');
      o.value = cityName;
      o.text = cityName;
      citySelect.appendChild(o);
    });

    citySelect.disabled = false;

    clearSelect(municipality);
    const o0 = document.createElement('option');
    o0.value = '';
    o0.text = '-- Sélectionner un arrondissement/commune --';
    municipality.appendChild(o0);
    municipality.disabled = true;
  });

  // city -> municipality listener
  citySelect?.addEventListener('change', function () {
    const city = this.value;
    clearSelect(municipality);

    if (!city) {
      const o = document.createElement('option');
      o.value = '';
      o.text = '-- Sélectionner un arrondissement/commune --';
      municipality.appendChild(o);
      municipality.disabled = true;
      return;
    }

    const arrs = cityArrondissements[city] ?? null;

    if (!arrs || arrs.length === 0) {
      const o = document.createElement('option');
      o.value = 'none';
      o.text = 'Pas d\'arrondissement';
      municipality.appendChild(o);
      municipality.disabled = true;
      return;
    }

    const defaultOpt = document.createElement('option');
    defaultOpt.value = '';
    defaultOpt.text = '-- Sélectionner un arrondissement/commune --';
    municipality.appendChild(defaultOpt);

    arrs.forEach(name => {
      const opt = document.createElement('option');
      opt.value = name;
      opt.text = name;
      municipality.appendChild(opt);
    });

    municipality.disabled = false;
  });

  // convenience: if primary_center changes copy code
  const primaryCenter = document.getElementById('primary_center');
  primaryCenter?.addEventListener('change', function () { if (this.value) centerCode.value = this.value; });

  regionSelect?.addEventListener('change', function () { if (!centerCode.value) centerCode.value = generateCenterCode(); });

  if (!centerCode.value) centerCode.value = generateCenterCode();
  if (!username.value) username.value = generateMatricule();

  // Clear invalid state on input/change
  document.querySelectorAll('input, select').forEach(el => {
    el.addEventListener('input', () => clearInvalid(el));
    el.addEventListener('change', () => clearInvalid(el));
  });

});
