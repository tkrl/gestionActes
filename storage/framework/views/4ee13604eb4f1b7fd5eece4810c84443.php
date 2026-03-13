<?php $__env->startSection('title', 'Demande à établir un acte — Citoyen'); ?>

<?php $__env->startSection('page-title', 'Formulaire de demande d\'acte de naissance'); ?>
<?php $__env->startSection('page-description', 'Remplissez les informations ci-dessous. Les pièces justificatives varient selon le statut matrimonial des parents.'); ?>

<?php $__env->startSection('header-actions'); ?>
  <a href="<?php echo e(route('dashboard-citoyen')); ?>" class="btn-outline">
    <span class="material-symbols-outlined">arrow_back</span>
    Retour
  </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-card">
  <?php if($relatedDemande): ?>
  <!-- Alerte pièces manquantes liées -->
  <div class="alert alert-warning border-start border-warning border-4 mb-4">
    <div class="d-flex">
      <span class="material-symbols-outlined me-3 flex-shrink-0">warning</span>
      <div class="flex-grow-1">
        <h5 class="alert-heading">Pièces manquantes en attente</h5>
        <p class="mb-2">
          Vous avez une demande en attente (Ref: <strong><?php echo e($relatedDemande->reference); ?></strong>) 
          dont les pièces suivantes sont demandées :
        </p>
        <?php if($relatedDemande->missing_documents && count($relatedDemande->missing_documents) > 0): ?>
        <ul class="mb-2 ps-3">
          <?php $__currentLoopData = $relatedDemande->missing_documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li><?php echo e($doc); ?></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <?php endif; ?>
        <p class="mb-0">
          <small>Complete ce formulaire en fournissant les informations et documents manquants. Vous pourrez ajouter les pièces complémentaires après la soumission.</small>
        </p>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <form method="POST"  enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    
    <?php if($relatedDemande): ?>
    <!-- Lien avec la demande existante -->
    <input type="hidden" name="related_demande_id" value="<?php echo e($relatedDemande->id); ?>">
    <?php endif; ?>

    <!-- Numéro de suivi -->
    <div class="mb-4 pb-4 border-bottom">
      <h3 class="h5 mb-3">Numéro de suivi de l'acte (facultatif)</h3>
      <input type="text" name="act_tracking_number" value="<?php echo e(old('act_tracking_number')); ?>"
             class="form-control" placeholder="Ex: SUIVI-12345678">
    </div>

    <!-- Enfant -->
    <div class="mb-4 pb-4 border-bottom">
      <h3 class="h5 mb-3">Informations sur l'enfant</h3>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Nom</label>
          <input type="text" name="child_last_name" value="<?php echo e(old('child_last_name')); ?>" class="form-control" >
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Prénom</label>
          <input type="text" name="child_first_name" value="<?php echo e(old('child_first_name')); ?>" class="form-control" >
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Sexe</label>
          <select name="child_gender" class="form-select" >
            <option value="">Sélectionnez</option>
            <option value="M" <?php if(old('child_gender')==='M'): echo 'selected'; endif; ?>>Masculin</option>
            <option value="F" <?php if(old('child_gender')==='F'): echo 'selected'; endif; ?>>Féminin</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Date de naissance</label>
          <input type="date" id="childBirthDate" name="child_birth_date" value="<?php echo e(old('child_birth_date')); ?>" class="form-control" >
        </div>
        <div class="col-12 mb-3">
          <div class="alert alert-info">
            <strong>Temps écoulé depuis la naissance :</strong> <span id="timeElapsed">Sélectionnez une date pour calculer</span>
          </div>
        </div>
        <div class="col-12">
          <label class="form-label">Lieu de naissance</label>
          <input type="text" name="child_birth_place" value="<?php echo e(old('child_birth_place')); ?>" class="form-control" >
        </div>
      </div>
    </div>

    <!-- Parents -->
    <div class="mb-4 pb-4 border-bottom">
      <h3 class="h5 mb-3">Informations sur les parents</h3>

      <div class="row">
        <!-- Père -->
        <div class="col-md-6">
          <h4 class="h6 mb-3">Père</h4>
          <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="father_last_name" value="<?php echo e(old('father_last_name')); ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="father_first_name" value="<?php echo e(old('father_first_name')); ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Date de naissance</label>
            <input type="date" name="father_birth_date" value="<?php echo e(old('father_birth_date')); ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Lieu de naissance</label>
            <input type="text" name="father_birth_place" value="<?php echo e(old('father_birth_place')); ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Profession</label>
            <input type="text" name="father_profession" value="<?php echo e(old('father_profession')); ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Résidence</label>
            <input type="text" name="father_residence" value="<?php echo e(old('father_residence')); ?>" class="form-control">
          </div>
        </div>

        <!-- Mère -->
        <div class="col-md-6">
          <h4 class="h6 mb-3">Mère</h4>
          <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="mother_last_name" value="<?php echo e(old('mother_last_name')); ?>" class="form-control" >
          </div>
          <div class="mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="mother_first_name" value="<?php echo e(old('mother_first_name')); ?>" class="form-control" >
          </div>
          <div class="mb-3">
            <label class="form-label">Date de naissance</label>
            <input type="date" name="mother_birth_date" value="<?php echo e(old('mother_birth_date')); ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Lieu de naissance</label>
            <input type="text" name="mother_birth_place" value="<?php echo e(old('mother_birth_place')); ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Profession</label>
            <input type="text" name="mother_profession" value="<?php echo e(old('mother_profession')); ?>" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Résidence</label>
            <input type="text" name="mother_residence" value="<?php echo e(old('mother_residence')); ?>" class="form-control">
          </div>
        </div>
      </div>
    </div>

    <!-- Statut matrimonial -->
    <div class="mb-4 pb-4 border-bottom">
      <h3 class="h5 mb-3">Statut matrimonial des parents</h3>
      <div class="d-flex gap-4">
        <div class="form-check">
          <input type="radio" name="marital_status" value="marie" id="marie" class="form-check-input marital-radio" <?php if(old('marital_status')==='marie'): echo 'checked'; endif; ?> >
          <label for="marie" class="form-check-label">Parents mariés</label>
        </div>
        <div class="form-check">
          <input type="radio" name="marital_status" value="celibataire" id="celibataire" class="form-check-input marital-radio" <?php if(old('marital_status')==='celibataire'): echo 'checked'; endif; ?> >
          <label for="celibataire" class="form-check-label">Parents non mariés</label>
        </div>
      </div>
    </div>

    <!-- Localisation -->
    <div class="mb-4 pb-4 border-bottom">
      <h3 class="h5 mb-3">Centre d'état civil</h3>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Région</label>
          <select id="birthRegion" name="birth_region" class="form-select" required>
            <option value="">Sélectionnez une région</option>
            <?php $__currentLoopData = $regions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($r); ?>" <?php if(old('birth_region')===$r): echo 'selected'; endif; ?>><?php echo e($r); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Département</label>
          <select id="birthDepartment" name="birth_department" class="form-select" required disabled>
            <option value="">Sélectionnez d'abord une région</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Commune</label>
          <select id="birthCommune" name="birth_commune" class="form-select" required disabled>
            <option value="">Sélectionnez d'abord un département</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Localité</label>
          <select id="birthLocality" name="birth_locality" class="form-select" required disabled>
            <option value="">Sélectionnez d'abord une commune</option>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Centre d'état civil</label>
          <select id="civilCenter" name="centre_id" class="form-select" required disabled>
            <option value="">Sélectionnez d'abord une commune</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Pièces -->
    <div class="mb-4">
      <h3 class="h5 mb-3">Pièces justificatives</h3>
      <p class="text-muted small mb-3">Cliquez sur "Sélectionner" pour chaque document requis. Seuls les fichiers PDF d'un maximum de 1 Mo sont acceptés.</p>

      <!-- Pièces pour parents mariés -->
      <div id="piecesMarie" class="pieces-section d-none" style="display: ;">
        <h4 class="h6 mb-3">Documents requis pour parents mariés</h4>

        <div class="document-upload-item mb-3">
          <div class="document-info">
            <div class="document-name">Photocopie certifiée de l'acte de mariage</div>
            <div class="document-meta">PDF — max 1 Mo</div>
          </div>
          <div class="document-actions">
            <input type="file" name="pdf_1" id="acte_mariage_certifie" accept="application/pdf" class="d-none" >
            <button type="button" class="btn btn-sm btn-outline-primary select-file-btn" data-input="acte_mariage_certifie">
              <span class="material-symbols-outlined" style="font-size: 16px;">upload_file</span>
              Sélectionner
            </button>
            <span class="file-selected" id="acte_mariage_certifie_selected" style="display: none;"></span>
          </div>
        </div>

        <div class="document-upload-item mb-3">
          <div class="document-info">
            <div class="document-name">Déclaration de naissance signée par le médecin</div>
            <div class="document-meta">PDF — max 1 Mo</div>
          </div>
          <div class="document-actions">
            <input type="file" name="pdf_2" id="declaration_naissance_medecin" accept="application/pdf" class="d-none" >
            <button type="button" class="btn btn-sm btn-outline-primary select-file-btn" data-input="declaration_naissance_medecin">
              <span class="material-symbols-outlined" style="font-size: 16px;">upload_file</span>
              Sélectionner
            </button>
            <span class="file-selected" id="declaration_naissance_medecin_selected" style="display: none;"></span>
          </div>
        </div>
      </div>

      <!-- Pièces pour parents non mariés -->
      <div id="piecesCelibataire" class="pieces-section d-none" >
        <h4 class="h6 mb-3">Documents requis pour parents non mariés</h4>

        <div class="document-upload-item mb-3">
          <div class="document-info">
            <div class="document-name">Déclaration de naissance de l'enfant</div>
            <div class="document-meta">PDF — max 1 Mo</div>
          </div>
          <div class="document-actions">
            <input type="file" name="pdf_3" id="declaration_naissance_enfant" accept="application/pdf" class="d-none" >
            <button type="button" class="btn btn-sm btn-outline-primary select-file-btn" data-input="declaration_naissance_enfant">
              <span class="material-symbols-outlined" style="font-size: 16px;">upload_file</span>
              Sélectionner
            </button>
            <span class="file-selected" id="declaration_naissance_enfant_selected" style="display: none;"></span>
          </div>
        </div>

        <div class="document-upload-item mb-3">
          <div class="document-info">
            <div class="document-name">Photocopie certifiée de la CNI du père</div>
            <div class="document-meta">PDF — max 1 Mo</div>
          </div>
          <div class="document-actions">
            <input type="file" name="pdf_4" id="cni_pere_certifie_celib" accept="application/pdf" class="d-none" >
            <button type="button" class="btn btn-sm btn-outline-primary select-file-btn" data-input="cni_pere_certifie_celib">
              <span class="material-symbols-outlined" style="font-size: 16px;">upload_file</span>
              Sélectionner
            </button>
            <span class="file-selected" id="cni_pere_certifie_celib_selected" style="display: none;"></span>
          </div>
        </div>

        <div class="document-upload-item mb-3">
          <div class="document-info">
            <div class="document-name">Photocopie certifiée de la CNI de la mère</div>
            <div class="document-meta">PDF — max 1 Mo</div>
          </div>
          <div class="document-actions">
            <input type="file" name="pdf_5" id="cni_mere_certifie_celib" accept="application/pdf" class="d-none" >
            <button type="button" class="btn btn-sm btn-outline-primary select-file-btn" data-input="cni_mere_certifie_celib">
              <span class="material-symbols-outlined" style="font-size: 16px;">upload_file</span>
              Sélectionner
            </button>
            <span class="file-selected" id="cni_mere_certifie_celib_selected" style="display: none;"></span>
          </div>
        </div>

        <div class="document-upload-item mb-3">
          <div class="document-info">
            <div class="document-name">Photocopie certifiée de la CNI du premier témoin</div>
            <div class="document-meta">PDF — max 1 Mo</div>
          </div>
          <div class="document-actions">
            <input type="file" name="pdf_6" id="cni_temoin1_certifie_celib" accept="application/pdf" class="d-none" >
            <button type="button" class="btn btn-sm btn-outline-primary select-file-btn" data-input="cni_temoin1_certifie_celib">
              <span class="material-symbols-outlined" style="font-size: 16px;">upload_file</span>
              Sélectionner
            </button>
            <span class="file-selected" id="cni_temoin1_certifie_celib_selected" style="display: none;"></span>
          </div>
        </div>

        <div class="document-upload-item mb-3">
          <div class="document-info">
            <div class="document-name">Photocopie certifiée de la CNI du deuxième témoin</div>
            <div class="document-meta">PDF — max 1 Mo</div>
          </div>
          <div class="document-actions">
            <input type="file" name="pdf_7" id="cni_temoin2_certifie_celib" accept="application/pdf" class="d-none" >
            <button type="button" class="btn btn-sm btn-outline-primary select-file-btn" data-input="cni_temoin2_certifie_celib">
              <span class="material-symbols-outlined" style="font-size: 16px;">upload_file</span>
              Sélectionner
            </button>
            <span class="file-selected" id="cni_temoin2_certifie_celib_selected" style="display: none;"></span>
          </div>
        </div>

        <div class="document-upload-item mb-3">
          <div class="document-info">
            <div class="document-name">Reconnaissance de paternité certifiée</div>
            <div class="document-meta">PDF — max 1 Mo</div>
          </div>
          <div class="document-actions">
            <input type="file" name="pdf_8" id="reconnaissance_paternite_certifie" accept="application/pdf" class="d-none" >
            <button type="button" class="btn btn-sm btn-outline-primary select-file-btn" data-input="reconnaissance_paternite_certifie">
              <span class="material-symbols-outlined" style="font-size: 16px;">upload_file</span>
              Sélectionner
            </button>
            <span class="file-selected" id="reconnaissance_paternite_certifie_selected" style="display: none;"></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="d-flex gap-3">
      <button type="submit" class="btn-primary">
        <span class="material-symbols-outlined">send</span>
        Soumettre la demande
      </button>
      <a href="<?php echo e(route('dashboard-citoyen')); ?>" class="btn-outline">
        Annuler
      </a>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Script pour les selects dynamiques
document.getElementById('birthRegion').addEventListener('change', function() {
  const region = this.value;
  const deptSelect = document.getElementById('birthDepartment');
  deptSelect.innerHTML = '<option value="">Chargement...</option>';
  deptSelect.disabled = true;

  fetch(`/citoyen/api/departements?region=${encodeURIComponent(region)}`)
    .then(r => r.json())
    .then(data => {
      deptSelect.innerHTML = '<option value="">Sélectionnez un département</option>';
      data.forEach(d => deptSelect.innerHTML += `<option value="${d}">${d}</option>`);
      deptSelect.disabled = false;
    });
});

document.getElementById('birthDepartment').addEventListener('change', function() {
  const region = document.getElementById('birthRegion').value;
  const dept = this.value;
  const communeSelect = document.getElementById('birthCommune');
  communeSelect.innerHTML = '<option value="">Chargement...</option>';
  communeSelect.disabled = true;

  fetch(`/citoyen/api/communes?region=${encodeURIComponent(region)}&department=${encodeURIComponent(dept)}`)
    .then(r => r.json())
    .then(data => {
      communeSelect.innerHTML = '<option value="">Sélectionnez une commune</option>';
      data.forEach(c => communeSelect.innerHTML += `<option value="${c}">${c}</option>`);
      communeSelect.disabled = false;
    });
});

document.getElementById('birthCommune').addEventListener('change', function() {
  const region = document.getElementById('birthRegion').value;
  const dept = document.getElementById('birthDepartment').value;
  const commune = this.value;
  const localitySelect = document.getElementById('birthLocality');
  const centerSelect = document.getElementById('civilCenter');

  // Charger les localités
  localitySelect.innerHTML = '<option value="">Chargement...</option>';
  localitySelect.disabled = true;

  fetch(`/citoyen/api/localites?region=${encodeURIComponent(region)}&department=${encodeURIComponent(dept)}&commune=${encodeURIComponent(commune)}`)
    .then(r => r.json())
    .then(data => {
      localitySelect.innerHTML = '<option value="">Sélectionnez une localité (optionnel)</option>';
      data.forEach(l => localitySelect.innerHTML += `<option value="${l}">${l}</option>`);
      localitySelect.disabled = false;

      // Charger les centres pour cette commune
      loadCenters(region, dept, commune, '');
    });

  // Charger immédiatement les centres pour cette commune
  loadCenters(region, dept, commune, '');
});

document.getElementById('birthLocality').addEventListener('change', function() {
  const region = document.getElementById('birthRegion').value;
  const dept = document.getElementById('birthDepartment').value;
  const commune = document.getElementById('birthCommune').value;
  const locality = this.value;

  // Recharger les centres avec le filtre localité
  loadCenters(region, dept, commune, locality);
});

// Fonction pour charger les centres
function loadCenters(region, department, commune, locality) {
  const centerSelect = document.getElementById('civilCenter');
  centerSelect.innerHTML = '<option value="">Chargement...</option>';
  centerSelect.disabled = true;

  let url = `/citoyen/api/centres?region=${encodeURIComponent(region)}&department=${encodeURIComponent(department)}&commune=${encodeURIComponent(commune)}`;
  if (locality) {
    url += `&locality=${encodeURIComponent(locality)}`;
  }

  fetch(url)
    .then(r => r.json())
    .then(data => {
      centerSelect.innerHTML = '<option value="">Sélectionnez un centre</option>';
      data.forEach(c => centerSelect.innerHTML += `<option value="${c.id}">${c.name}</option>`);
      centerSelect.disabled = false;
    });
}

// Gestion des boutons de sélection de fichiers
document.addEventListener('DOMContentLoaded', function() {
  // Gestionnaires pour les boutons "Sélectionner"
  document.querySelectorAll('.select-file-btn').forEach(button => {
    button.addEventListener('click', function() {
      const inputId = this.getAttribute('data-input');
      const input = document.getElementById(inputId);
      if (input) {
        input.click();
      }
    });
  });

  // Gestionnaires pour afficher le nom du fichier sélectionné
  document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function() {
      const selectedSpan = document.getElementById(this.id + '_selected');
      const button = document.querySelector(`[data-input="${this.id}"]`);

      if (this.files && this.files[0]) {
        const fileName = this.files[0].name;
        const fileSize = (this.files[0].size / 1024 / 1024).toFixed(2); // en MB

        // Vérification de la taille (max 1MB)
        if (this.files[0].size > 1024 * 1024) {
          alert('Le fichier doit faire moins de 1 Mo.');
          this.value = '';
          if (selectedSpan) selectedSpan.style.display = 'none';
          return;
        }

        // Vérification du type (PDF uniquement)
        if (this.files[0].type !== 'application/pdf') {
          alert('Seuls les fichiers PDF sont acceptés.');
          this.value = '';
          if (selectedSpan) selectedSpan.style.display = 'none';
          return;
        }

        // Afficher le nom du fichier
        if (selectedSpan) {
          selectedSpan.textContent = `${fileName} (${fileSize} Mo)`;
          selectedSpan.style.display = 'inline-flex';
        }

        // Changer le style du bouton
        if (button) {
          button.innerHTML = '<span class="material-symbols-outlined" style="font-size: 16px;">check_circle</span> Modifié';
          button.classList.remove('btn-outline-primary');
          button.classList.add('btn-success');
        }
      } else {
        // Aucun fichier sélectionné
        if (selectedSpan) selectedSpan.style.display = 'none';
        if (button) {
          button.innerHTML = '<span class="material-symbols-outlined" style="font-size: 16px;">upload_file</span> Sélectionner';
          button.classList.remove('btn-success');
          button.classList.add('btn-outline-primary');
        }
      }
    });
  });
});




let celibataire = document.querySelector('#celibataire')
let marie = document.querySelector('#marie');          // assure‑toi que l’input a bien id="marie"
let piecesMarie = document.querySelector('#piecesMarie')
let piecesCelibataire = document.querySelector('#piecesCelibataire');

console.log(piecesCelibataire.classList)

marie.addEventListener('change', function () {
    console.log(marie.checked);
    if (marie.checked) {
        // si "marié" sélectionné → cacher les pièces du célibataire
        piecesMarie.classList.remove('d-none')
        piecesCelibataire.classList.add('d-none');
    } 
});

celibataire.addEventListener('change', function () {
    console.log(marie.checked);
    if(celibataire.checked){
        // si décoché / autre état → les réafficher
        piecesMarie.classList.add('d-none')
        piecesCelibataire.classList.remove('d-none');
    }
});


</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('citoyen.layouts.citoyen', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/kali/Musique/Monacte/resources/views/citoyen/acte-create.blade.php ENDPATH**/ ?>