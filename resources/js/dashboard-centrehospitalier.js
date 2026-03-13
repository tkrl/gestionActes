/* ==========================================================================
   Dashboard Centre Hospitalier - JS séparé
   Fichier : public/assets/js/dashboard-centrehospitalier.js
   ========================================================================== */

(function () {
  "use strict";

  function safeJsonParse(value, fallback) {
    try {
      return JSON.parse(value);
    } catch (_) {
      return fallback;
    }
  }

  function initVolumeChart() {
    const canvas = document.getElementById("volumeChart");
    if (!canvas || typeof Chart === "undefined") return;

    const labels = safeJsonParse(canvas.dataset.labels || "[]", []);
    const values = safeJsonParse(canvas.dataset.values || "[]", []);

    const ctx = canvas.getContext("2d");

    // Chart.js will use its default colors (no custom color specification here).
    // If you want to control colors, do it later explicitly.
    new Chart(ctx, {
      type: "bar",
      data: {
        labels,
        datasets: [
          {
            label: "Déclarations",
            data: values,
            borderWidth: 0,
            borderRadius: 8,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { enabled: true },
        },
        scales: {
          x: {
            grid: { display: false },
          },
          y: {
            beginAtZero: true,
            ticks: { precision: 0 },
          },
        },
      },
    });
  }

  function initSearchAutoSubmit() {
    const input = document.getElementById("dashboardSearch");
    const form = document.getElementById("dashboardSearchForm");
    if (!input || !form) return;

    // Submit on Enter
    input.addEventListener("keydown", function (e) {
      if (e.key === "Enter") form.submit();
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initVolumeChart();
    initSearchAutoSubmit();
  });
})();
