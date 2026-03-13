document.addEventListener('DOMContentLoaded', () => {
  const avatar = document.getElementById('avatarInput');
  const preview = document.getElementById('avatarPreview');

  if (!avatar || !preview) return;

  function setPreviewImage(url) {
    let img = preview.querySelector('img');
    if (!img) {
      img = document.createElement('img');
      img.alt = 'Avatar';
      img.className = 'w-full h-full object-cover';
      // Supprime le contenu texte (initiale) si présent
      preview.textContent = '';
      preview.appendChild(img);
    }
    img.src = url;
  }

  avatar.addEventListener('change', () => {
    const file = avatar.files?.[0];
    if (!file) return;
    const url = URL.createObjectURL(file);
    setPreviewImage(url);
  });
});
