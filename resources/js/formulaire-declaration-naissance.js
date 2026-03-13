/* ==========================================================================
   Formulaire Déclaration de Naissance - JS séparé
   Fichier : public/assets/js/formulaire-declaration-naissance.js
   ========================================================================== */

(function () {
  "use strict";

  function $(sel) {
    return document.querySelector(sel);
  }
  function $all(sel) {
    return Array.from(document.querySelectorAll(sel));
  }

  function initSexToggle() {
    const hidden = $("#child_sex");
    const buttons = $all(".segmented-btn");
    if (!hidden || buttons.length === 0) return;

    function applyActive(value) {
      buttons.forEach((btn) => {
        btn.classList.toggle("active", btn.dataset.sex === value);
      });
    }

    // Init from hidden value
    applyActive(hidden.value || "M");

    buttons.forEach((btn) => {
      btn.addEventListener("click", () => {
        hidden.value = btn.dataset.sex;
        applyActive(hidden.value);
      });
    });
  }

  function initDropzone() {
    const dropzone = $("#dropzone");
    const input = $("#certificate_file");
    const browseBtn = $("#browseBtn");
    const fileNameEl = $("#fileName");

    if (!dropzone || !input) return;

    function setFileName(file) {
      if (!fileNameEl) return;
      if (!file) {
        fileNameEl.textContent = "";
        return;
      }
      fileNameEl.textContent = `Fichier sélectionné : ${file.name}`;
    }

    function openPicker() {
      input.click();
    }

    // Click on zone => open picker
    dropzone.addEventListener("click", openPicker);
    dropzone.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        openPicker();
      }
    });

    if (browseBtn) browseBtn.addEventListener("click", (e) => {
      e.preventDefault();
      openPicker();
    });

    input.addEventListener("change", () => {
      const file = input.files && input.files[0] ? input.files[0] : null;
      setFileName(file);
    });

    // Drag & drop
    ["dragenter", "dragover"].forEach((evt) => {
      dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.add("dragover");
      });
    });

    ["dragleave", "dragend", "drop"].forEach((evt) => {
      dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.remove("dragover");
      });
    });

    dropzone.addEventListener("drop", (e) => {
      const dt = e.dataTransfer;
      if (!dt || !dt.files || dt.files.length === 0) return;

      // Assign the dropped file to the input
      input.files = dt.files;

      const file = input.files && input.files[0] ? input.files[0] : null;
      setFileName(file);
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initSexToggle();
    initDropzone();

    // Progress bar width (avoid inline CSS in Blade)
    const pb = document.getElementById("progressBar");
    if (pb && pb.dataset && pb.dataset.progress) {
      const p = Number(pb.dataset.progress);
      if (!Number.isNaN(p)) {
        pb.style.width = Math.max(0, Math.min(100, p)) + "%";
      }
    }
  });
})();
