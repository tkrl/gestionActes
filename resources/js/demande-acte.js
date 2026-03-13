/**
 * JS – Formulaire Demande d'Acte (citoyen)
 * - Cascades Région -> Département -> Commune -> Localité -> Centre
 * - Pièces justificatives dynamiques (selon statut matrimonial)
 * - Contrôle du PDF et spinner
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('birthRequestForm');
  if (!form) return;

  const urls = {
    regions: form.getAttribute('data-regions-url'),
    departements: form.getAttribute('data-departements-url'),
    communes: form.getAttribute('data-communes-url'),
    localites: form.getAttribute('data-localites-url'),
    centres: form.getAttribute('data-centres-url'),
  };

  const els = {
    birthRegion: document.getElementById('birthRegion'),
    birthDepartment: document.getElementById('birthDepartment'),
    birthCommune: document.getElementById('birthCommune'),
    birthLocality: document.getElementById('birthLocality'),
    civilCenter: document.getElementById('civilCenter'),
    civilCenterInfo: document.getElementById('civilCenterInfo'),
    centerDetails: document.getElementById('centerDetails'),

    childBirthDate: document.getElementById('childBirthDate'),
    delayAlert: document.getElementById('delayAlert'),
    delayMessage: document.getElementById('delayMessage'),

    witnessAlert: document.getElementById('witnessAlert'),
    requiredDocuments: document.getElementById('requiredDocuments'),

    documentsUpload: document.getElementById('documentsUpload'),
    documentsUploadName: document.getElementById('documentsUploadName'),

    spinner: document.getElementById('loadingSpinner'),
  };

  const LATE_THRESHOLD_DAYS = 90;
  const MAX_PDF_SIZE_BYTES = 10 * 1024 * 1024;

  let currentCenters = [];
  let selectedCenter = null;
  let isLateDeclaration = false;

  function showSpinner(show) {
    if (!els.spinner) return;
    if (show) els.spinner.classList.remove('hidden');
    else els.spinner.classList.add('hidden');
  }

  function escapeHtml(str) {
    return String(str ?? '')
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#039;');
  }

  function clearSelect(select, placeholder) {
    if (!select) return;
    select.innerHTML = '';
    const opt = document.createElement('option');
    opt.value = '';
    opt.textContent = placeholder;
    opt.selected = true;
    select.appendChild(opt);
  }

  function setDisabled(select, disabled) {
    if (!select) return;
    select.disabled = disabled;
    select.classList.toggle('opacity-60', disabled);
    select.classList.toggle('cursor-not-allowed', disabled);
  }

  function setSelectOptions(select, items) {
    if (!select) return;
    items.forEach((it) => {
      const opt = document.createElement('option');
      opt.value = it.value;
      opt.textContent = it.label;
      select.appendChild(opt);
    });
  }

  async function fetchJson(url, params = {}) {
    if (!url) return [];
    const qs = new URLSearchParams(params).toString();
    const res = await fetch(qs ? `${url}?${qs}` : url, {
      headers: { 'Accept': 'application/json' },
      credentials: 'same-origin',
    });
    if (!res.ok) {
      // eslint-disable-next-line no-console
      console.error('Fetch error', url, res.status);
      return [];
    }
    return res.json();
  }

  function getMaritalStatus() {
    const checked = document.querySelector('input[name="marital_status"]:checked');
    return checked ? checked.value : null;
  }

  function updateRequiredDocuments() {
    const status = getMaritalStatus();

    // Alert témoins : uniquement si non mariés
    const needsWitness = status === 'celibataire';
    if (els.witnessAlert) {
      if (needsWitness) els.witnessAlert.classList.remove('hidden');
      else els.witnessAlert.classList.add('hidden');
    }

    if (!els.requiredDocuments) return;

    if (!status) {
      els.requiredDocuments.innerHTML = `
        <div class="rounded-lg border border-border-light dark:border-border-dark bg-white dark:bg-black/20 p-4">
          <p class="text-sm text-gray-600 dark:text-gray-300">
            Sélectionnez d'abord le <strong>statut matrimonial des parents</strong> pour afficher la liste des pièces justificatives.
          </p>
        </div>`;
      return;
    }

    const docs = [];

    if (status === 'marie') {
      docs.push("Acte de mariage scanné");
      docs.push("Photocopie de la CNI de la mère");
      docs.push("Photocopie de la CNI du père");
    }

    if (status === 'celibataire') {
      docs.push("Reconnaissance de paternité scannée");
      docs.push("Photocopie de la CNI de la mère");
      docs.push("Photocopie de la CNI du père");
      docs.push("Photocopie certifiée et signée de deux témoins");
    }

    if (isLateDeclaration) {
      docs.push("Pièce(s) supplémentaire(s) exigée(s) en cas de déclaration tardive (selon le centre d'état civil)");
    }

    const centreLine = selectedCenter?.name ? `Centre d'état civil : ${selectedCenter.name}` : null;

    const list = docs.map(d => `
      <li class="flex gap-2 items-start">
        <span class="material-symbols-outlined text-primary text-[18px] mt-[1px]">check_circle</span>
        <span>${escapeHtml(d)}</span>
      </li>
    `).join('');

    const extra = centreLine ? `
      <div class="mt-3 text-xs text-gray-600 dark:text-gray-300 flex items-start gap-2">
        <span class="material-symbols-outlined text-primary text-[18px]">badge</span>
        <span>${escapeHtml(centreLine)}</span>
      </div>
    ` : '';

    els.requiredDocuments.innerHTML = `
      <div class="rounded-lg border border-border-light dark:border-border-dark bg-white dark:bg-black/20 p-4">
        <p class="text-sm font-semibold text-text-main dark:text-white mb-2">Pièces justificatives à fournir</p>
        <ul class="text-sm text-gray-700 dark:text-gray-200 space-y-2">${list}</ul>
        ${extra}
      </div>
    `;
  }

  function checkBirthDateDelay() {
    if (!els.childBirthDate) return;

    const value = els.childBirthDate.value;
    if (!value) {
      isLateDeclaration = false;
      if (els.delayAlert) els.delayAlert.classList.add('hidden');
      if (els.delayMessage) els.delayMessage.textContent = '';
      updateRequiredDocuments();
      return;
    }

    const birthDate = new Date(`${value}T00:00:00`);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const diffMs = today - birthDate;
    const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));

    if (diffDays < 0) {
      isLateDeclaration = false;
      if (els.delayAlert) els.delayAlert.classList.remove('hidden');
      if (els.delayMessage) els.delayMessage.textContent = "La date de naissance ne peut pas être dans le futur.";
      updateRequiredDocuments();
      return;
    }

    isLateDeclaration = diffDays > LATE_THRESHOLD_DAYS;

    if (els.delayAlert && els.delayMessage) {
      if (isLateDeclaration) {
        els.delayAlert.classList.remove('hidden');
        els.delayMessage.textContent =
          `La naissance date de ${diffDays} jours. Le délai standard (${LATE_THRESHOLD_DAYS} jours) est dépassé : ` +
          `des pièces supplémentaires peuvent être exigées par le centre d'état civil.`;
      } else {
        els.delayAlert.classList.add('hidden');
        els.delayMessage.textContent = '';
      }
    }

    updateRequiredDocuments();
  }

  function showCenterInfo(center) {
    selectedCenter = center || null;
    updateRequiredDocuments();

    if (!els.civilCenterInfo || !els.centerDetails) return;

    if (!center) {
      els.civilCenterInfo.classList.add('hidden');
      els.centerDetails.innerHTML = '';
      return;
    }

    const address = center.address || '-';
    const phone = center.phone || '-';

    els.centerDetails.innerHTML = `
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
        <div><strong>Centre :</strong> ${escapeHtml(center.name || '-')}</div>
        <div><strong>Code :</strong> ${escapeHtml(center.code || '-')}</div>
        <div class="md:col-span-2"><strong>Adresse :</strong> ${escapeHtml(address)}</div>
        <div><strong>Téléphone :</strong> ${escapeHtml(phone)}</div>
      </div>
    `;
    els.civilCenterInfo.classList.remove('hidden');
  }

  async function loadRegions() {
    clearSelect(els.birthRegion, 'Sélectionnez une région');
    setDisabled(els.birthRegion, true);

    clearSelect(els.birthDepartment, 'Sélectionnez un département');
    setDisabled(els.birthDepartment, true);

    clearSelect(els.birthCommune, 'Sélectionnez une commune');
    setDisabled(els.birthCommune, true);

    clearSelect(els.birthLocality, 'Sélectionnez une localité');
    setDisabled(els.birthLocality, true);

    clearSelect(els.civilCenter, "Sélectionnez le centre");
    setDisabled(els.civilCenter, true);

    showCenterInfo(null);

    const regions = await fetchJson(urls.regions);
    setSelectOptions(els.birthRegion, regions.map(r => ({ value: r, label: r })));
    setDisabled(els.birthRegion, false);
  }

  async function loadDepartements() {
    const region = els.birthRegion?.value;
    clearSelect(els.birthDepartment, 'Sélectionnez un département');
    setDisabled(els.birthDepartment, true);

    clearSelect(els.birthCommune, 'Sélectionnez une commune');
    setDisabled(els.birthCommune, true);

    clearSelect(els.birthLocality, 'Sélectionnez une localité');
    setDisabled(els.birthLocality, true);

    clearSelect(els.civilCenter, "Sélectionnez le centre");
    setDisabled(els.civilCenter, true);

    showCenterInfo(null);

    if (!region) return;

    const deps = await fetchJson(urls.departements, { region });
    setSelectOptions(els.birthDepartment, deps.map(d => ({ value: d, label: d })));
    setDisabled(els.birthDepartment, false);
  }

  async function loadCommunes() {
    const region = els.birthRegion?.value;
    const department = els.birthDepartment?.value;

    clearSelect(els.birthCommune, 'Sélectionnez une commune');
    setDisabled(els.birthCommune, true);

    clearSelect(els.birthLocality, 'Sélectionnez une localité');
    setDisabled(els.birthLocality, true);

    clearSelect(els.civilCenter, "Sélectionnez le centre");
    setDisabled(els.civilCenter, true);

    showCenterInfo(null);

    if (!region || !department) return;

    const communes = await fetchJson(urls.communes, { region, department });
    setSelectOptions(els.birthCommune, communes.map(c => ({ value: c, label: c })));
    setDisabled(els.birthCommune, false);
  }

  async function loadLocalites() {
    const region = els.birthRegion?.value;
    const department = els.birthDepartment?.value;
    const commune = els.birthCommune?.value;

    clearSelect(els.birthLocality, 'Sélectionnez une localité');
    setDisabled(els.birthLocality, true);

    clearSelect(els.civilCenter, "Sélectionnez le centre");
    setDisabled(els.civilCenter, true);

    showCenterInfo(null);

    if (!region || !department || !commune) return;

    const localites = await fetchJson(urls.localites, { region, department, commune });
    setSelectOptions(els.birthLocality, localites.map(l => ({ value: l, label: l })));
    setDisabled(els.birthLocality, false);
  }

  async function loadCentres() {
    const region = els.birthRegion?.value;
    const department = els.birthDepartment?.value;
    const commune = els.birthCommune?.value;
    const locality = els.birthLocality?.value;

    clearSelect(els.civilCenter, "Sélectionnez le centre");
    setDisabled(els.civilCenter, true);
    showCenterInfo(null);

    if (!region || !department || !commune || !locality) return;

    currentCenters = await fetchJson(urls.centres, { region, department, commune, locality });

    if (!Array.isArray(currentCenters) || currentCenters.length === 0) {
      currentCenters = [];
      updateRequiredDocuments();
      return;
    }

    setSelectOptions(
      els.civilCenter,
      currentCenters.map((c) => ({ value: String(c.id), label: c.name }))
    );
    setDisabled(els.civilCenter, false);

    // Pré-sélectionner le premier centre
    els.civilCenter.value = String(currentCenters[0].id);
    showCenterInfo(currentCenters[0]);
  }

  // Wire up events
  if (els.birthRegion) els.birthRegion.addEventListener('change', loadDepartements);
  if (els.birthDepartment) els.birthDepartment.addEventListener('change', loadCommunes);
  if (els.birthCommune) els.birthCommune.addEventListener('change', loadLocalites);
  if (els.birthLocality) els.birthLocality.addEventListener('change', loadCentres);

  if (els.civilCenter) {
    els.civilCenter.addEventListener('change', () => {
      const id = els.civilCenter.value;
      const center = currentCenters.find(c => String(c.id) === String(id));
      showCenterInfo(center || null);
    });
  }

  if (els.childBirthDate) els.childBirthDate.addEventListener('change', checkBirthDateDelay);

  document.querySelectorAll('input[name="marital_status"]').forEach(r => {
    r.addEventListener('change', updateRequiredDocuments);
  });

  if (els.documentsUpload) {
    els.documentsUpload.addEventListener('change', () => {
      const file = els.documentsUpload.files?.[0];
      if (els.documentsUploadName) {
        els.documentsUploadName.textContent = file ? file.name : 'Aucun fichier sélectionné';
      }
    });
  }

  form.addEventListener('submit', (e) => {
    // Validation PDF côté client (en plus du backend)
    const file = els.documentsUpload?.files?.[0];
    if (!file) {
      alert("Veuillez téléverser votre PDF de pièces justificatives.");
      e.preventDefault();
      return;
    }

    const nameOk = file.name.toLowerCase().endsWith('.pdf');
    const typeOk = (file.type === 'application/pdf') || nameOk;

    if (!typeOk) {
      alert("Le fichier doit être au format PDF.");
      e.preventDefault();
      return;
    }

    if (file.size > MAX_PDF_SIZE_BYTES) {
      alert("Le PDF dépasse 10 Mo. Veuillez le compresser ou réduire la taille.");
      e.preventDefault();
      return;
    }

    showSpinner(true);
  });

  // Init
  loadRegions().then(() => {
    updateRequiredDocuments();
    checkBirthDateDelay();
  });
});
