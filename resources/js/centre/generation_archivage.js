(function(){
    const src = `<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Copie d'acte de naissance</title>
<style>
/* Print setup */
    @page { size: A4; margin: 0; }
    * { box-sizing: border-box; }

    body{
      margin:0;
      background:#f2f2f2;
      font-family: Arial, Helvetica, sans-serif;
      color:#000;
    }

    /* Page container (A4) */
    .page{
      width: 210mm;
      min-height: 297mm;
      margin: 10px auto;
      background:#fff;
      padding: 12mm;
      position: relative;
      overflow: visible;
      box-shadow: 0 10px 30px rgba(0,0,0,.12);
    }

    /* Watermark "COPIE" (kept like the PDF) */
    .page::before{
      content:"COPIE";
      position:absolute;
      left: 50%;
      top: 52%;
      transform: translate(-50%, -50%) rotate(-35deg);
      font-size: 110px;
      font-weight: 800;
      letter-spacing: 8px;
      color:#000;
      opacity: .18;
      pointer-events:none;
      white-space: nowrap;
    }

    /* Header */
    .top{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap: 4mm;
      margin-bottom: 5mm;
      position: relative;
      z-index: 2;
    }
    .col{
      width: 65mm; /* colonne gauche/droite */
      text-align:center;
    }
    .col .country{
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
    }
    .col .motto{
      font-size: 10px;
      font-weight: 700;
      margin-top: 2px;
    }
    .col .big{
      font-size: 13px;
      font-weight: 900;
      text-transform: uppercase;
      margin-top: 6px;
    }
    .dotline{
      border-bottom: 2px dotted #000;
      height: 0;
      margin: 3px 0 4px;
    }
    .mid-space{
      width: 22mm; /* espace réservé au logo (VIDE) */
      height: 24mm;
      flex: 0 0 24mm;
    }

    /* Center headline */
    .center-title{
      text-align:center;
      font-size: 13px;
      font-weight: 800;
      margin: 2mm 0 1mm;
      position: relative;
      z-index: 2;
    }

    /* Lines with dotted fill */
    .line{
      display:flex;
      align-items:flex-end;
      gap: 6px;
      font-size: 12px;
      position: relative;
      z-index: 2;
    }
    .line .label{
      white-space: nowrap;
      font-weight: 700;
    }
    .line .label.light{
      font-weight: 600;
    }
    .line .fill{
      flex:1;
      border-bottom: 2px dotted #000;
      height: 0;
      transform: translateY(-2px);
    }

    .subtext{
      font-size: 10px;
      margin: 2px 0 6px;
      position: relative;
      z-index: 2;
    }

    /* Main title */
    .doc-title{
      margin-top: 5mm;
      font-size: 28px;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      position: relative;
      z-index: 2;
    }
    .doc-no{
      font-size: 13px;
      font-weight: 800;
      margin-top: 1mm;
      position: relative;
      z-index: 2;
    }
    .doc-no .underscores{
      letter-spacing: 1px;
    }

    /* Fields */
    .fields{
      margin-top: 4mm;
      position: relative;
      z-index: 2;
    }
    .field{
      margin: 4px 0;
    }
    .field .fr{
      display:flex;
      align-items:flex-end;
      gap: 6px;
      font-size: 13px;
      font-weight: 800;
    }
    .field .fr .fill{
      flex:1;
      border-bottom: 2px dotted #000;
      height: 0;
      transform: translateY(-2px);
    }
    .field .en{
      margin-top: 2px;
      font-size: 10px;
      font-weight: 500;
    }

    /* Notes in parentheses */
    .note{
      font-size: 9.5px;
      margin-top: 2px;
      line-height: 1.2;
    }

    /* Special lines near bottom */
    .two-col-line{
      display:flex;
      align-items:flex-end;
      gap: 8px;
      position: relative;
      z-index: 2;
    }
    .two-col-line .left{
      display:flex;
      align-items:flex-end;
      gap:6px;
      flex:1;
      font-size: 12px;
      font-weight: 700;
    }
    .two-col-line .left .fill{
      flex:1;
      border-bottom:2px dotted #000;
      height:0;
      transform: translateY(-2px);
    }
    .two-col-line .right{
      white-space: nowrap;
      font-size: 12px;
      font-weight: 800;
    }

    /* Footer signatures */
    .footer{
      margin-top: 8mm;
      display:flex;
      justify-content:space-between;
      align-items:flex-end;
      gap: 4mm;
      position: relative;
      z-index: 2;
    }
    .footer .center{
      flex: 1;
      text-align:center;
      font-size: 13px;
      font-weight: 700;
      margin-bottom: 4mm;
    }
    .footer .center .fill{
      display:inline-block;
      width: 64mm;
      border-bottom:2px dotted #000;
      height:0;
      transform: translateY(-2px);
      margin-left: 6px;
      vertical-align: middle;
    }
    .sign{
      width: 58mm;
      text-align:center;
      font-size: 13px;
      font-weight: 700;
    }
    .sign .small{
      display:block;
      font-size: 10px;
      font-weight: 500;
      margin-top: 2px;
    }

    /* Better on screen */
    @media print{
      body{ background:#fff; }
      .page{ margin:0; box-shadow:none; }
    }

/* Aperçu (dans iframe) : garder EXACTEMENT le même alignement, mais plus "compact" visuellement */
html, body{ background:#fff !important; overflow:hidden !important; }
body{ margin:0 !important; }
.page{ margin: 0 auto !important; box-shadow:none !important; }
/* Réduit la largeur à l'écran sans déformer l'alignement */
.page{ }
</style>
</head>
<body>
<section class="page" aria-label="Copie d'acte de naissance">
    <!-- Header (no logo in the middle) -->
    <div class="top">
      <div class="col">
        <div class="country">REPUBLIQUE DU CAMEROUN</div>
        <div class="motto">Paix-Travail-Patrie</div>

        <div class="big">REGION</div>
        <div class="dotline"></div>

        <div class="big">DEPARTEMENT</div>
        <div class="dotline"></div>

        <div class="big">ARRONDISSEMENT</div>
        <div class="dotline"></div>
      </div>

      <div class="mid-space" aria-hidden="true"></div>

      <div class="col">
        <div class="country">REPUBLIC OF CAMEROON</div>
        <div class="motto">peace-work-fatherland</div>

        <div class="big">REGION</div>
        <div class="dotline"></div>

        <div class="big">DIVISION</div>
        <div class="dotline"></div>

        <div class="big">SUBDIVISION</div>
        <div class="dotline"></div>
      </div>
    </div>

    <div class="center-title">CENTRE D’ETAT CIVIL/ <span style="font-weight:500;">CIVIL STATUS REGISTRATION</span></div>

    <div class="line" style="margin-top:4px;">
      <span class="label light">de - of</span>
      <span class="fill" aria-hidden="true"></span>
    </div>

    <div class="subtext" style="margin-top:6px; font-weight:700;">
      Centre d’état civil de rattachement (pour les centres secondaires)
    </div>
    <div class="subtext">
      Main Civil Status Registry of attachment(for secondary civil status registry)
    </div>
    <div class="dotline" style="margin-top:2px;"></div>

    <div class="doc-title">ACTE DE NAISSANCE/ <span style="font-weight:600;">BIRTH CERTIFICATE</span></div>
    <div class="doc-no">
      N° : <span class="underscores">/__________/_________________/____/__________</span>
    </div>

    <div class="fields">
      <div class="field">
        <div class="fr"><span>Nom de l’enfant :</span><span class="fill"></span></div>
        <div class="en">Surname of the child</div>
      </div>

      <div class="field">
        <div class="fr"><span>Prénoms de l’enfant :</span><span class="fill"></span></div>
        <div class="en">Given name of the child</div>
      </div>

      <div class="field">
        <div class="fr"><span>Né le-</span><span style="font-weight:600;">born on the</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>A -</span><span style="font-weight:600;">At</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>De sexe -</span><span style="font-weight:600;">sex</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>De -</span><span style="font-weight:600;">Of</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Né à -</span><span style="font-weight:600;">Born at</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Le -</span><span style="font-weight:600;">On the</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Domicilié à -</span><span style="font-weight:600;">Resident at</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Profession -</span><span style="font-weight:600;">Occupation</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Nationalité -</span><span style="font-weight:600;">nationality</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Document de référence</span> <span style="font-weight:600;">–reference document</span><span class="fill"></span></div>
        <div class="note">
          (Numéro de la carte nationale d’Identité, ou références de l’acte de naissance, ou références du document prouvant la nationalité)
        </div>
        <div class="note">
          (National Identity Card Number, or references of the Birth Certificate or references of the document attesting the Nationality)
        </div>
      </div>

      <div class="field">
        <div class="fr"><span>Et de –</span><span style="font-weight:600;">And the</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Née à -</span><span style="font-weight:600;">Born at</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Le -</span><span style="font-weight:600;">On the</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Domicilié à -</span><span style="font-weight:600;">Resident at</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Profession -</span><span style="font-weight:600;">Occupation</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Nationalité -</span><span style="font-weight:600;">nationality</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Document de référence</span> <span style="font-weight:600;">–reference document</span><span class="fill"></span></div>
        <div class="note">
          (Numéro de la carte nationale d’Identité, ou références de l’acte de naissance, ou références du document prouvant la nationalité)
        </div>
        <div class="note">
          (National Identity Card Number, or references of the Birth Certificate or references of the document attesting the Nationality)
        </div>
      </div>

      <div class="field">
        <div class="fr"><span>Dressé le -</span><span style="font-weight:600;">Drawn up on the</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span>Sur la déclaration de –</span><span style="font-weight:600;">In accordance with the declaration of</span><span class="fill"></span></div>
      </div>

      <div class="field">
        <div class="fr"><span style="min-width:1px;">&nbsp;</span><span class="fill"></span></div>
      </div>

      <div class="field" style="margin-top:8px;">
        <div style="font-size:14px; font-weight:700;">
          Lesquels ont certifié la sincérité de la présente declaration,
        </div>
        <div class="subtext" style="margin:2px 0 0;">
          Who attested to the truth of this declaration,
        </div>
      </div>

      <div class="two-col-line" style="margin-top:8px;">
        <div class="left">
          <span>Par Nous, -</span> <span style="font-weight:600;">By Us</span>
          <span class="fill"></span>
        </div>
        <div class="right">Officier</div>
      </div>
      <div class="subtext" style="margin-top:2px;">
        d’état civil – Civil Status Registrar
      </div>

      <div class="two-col-line" style="margin-top:6px;">
        <div class="left">
          <span>Assisté de –</span> <span style="font-weight:600;">In the presence of</span>
          <span class="fill"></span>
        </div>
        <div class="right">Sécretaire</div>
      </div>
      <div class="subtext" style="margin-top:2px;">
        d’état civil- Secretary
      </div>

      <div class="footer">
        <div class="sign">
          Le Sécretaire d’état civil
          <span class="small">Secretary</span>
        </div>

        <div class="center">
          Le – On the <span class="fill" aria-hidden="true"></span>
        </div>

        <div class="sign">
          Signature de l’Officier d’état civil
          <span class="small">Signature of Civil Status Registrar</span>
        </div>
      </div>
    </div>
  </section>
</body>
</html>`;
    const frame = document.getElementById('acteFrame');
    if(!frame) return;

    frame.setAttribute('scrolling', 'no');
    frame.style.overflow = 'hidden';

    function fit(){
      try {
        const doc = frame.contentDocument || frame.contentWindow.document;
        if(!doc) return;

        // Force no scrollbars inside iframe
        doc.documentElement.style.overflow = 'hidden';
        doc.body.style.overflow = 'hidden';
        doc.body.style.margin = '0';
        doc.body.style.padding = '0';
        doc.body.style.background = '#fff';

        const page = doc.querySelector('.page') || doc.body;
        // Remove margins that can cause horizontal cropping
        page.style.margin = '0';

        // Fit to available iframe width (no horizontal clipping, no scroll)
        const availableW = Math.max(1, frame.clientWidth - 8); // small padding buffer
        const pageW = page.scrollWidth || page.offsetWidth || 1;

        const scale = Math.min(1, availableW / pageW);
        const paintedW = pageW * scale;
        const tx = Math.max(0, (availableW - paintedW) / 2);

        page.style.transformOrigin = 'top left';
        page.style.transform = `translateX(${tx}px) scale(${scale})`;

        // Set iframe height to painted height
        const rect = page.getBoundingClientRect();
        const h = Math.ceil(rect.height) + 8; // safety
        frame.style.height = h + 'px';
      } catch (e) {
        // ignore
      }
    }

    frame.onload = function(){
      fit();
      // Some browsers need a second pass after fonts/layout settle
      setTimeout(fit, 50);
      setTimeout(fit, 150);
    };

    // Re-fit on window resize
    window.addEventListener('resize', function(){
      if(frame && frame.contentDocument) fit();
    });

    frame.srcdoc = src;
  })();
