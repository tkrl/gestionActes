// Minimal JS for citoyen dashboard
document.addEventListener('DOMContentLoaded', function(){
  // Sidebar toggle for small screens
  var toggle = document.getElementById('sidebarToggle');
  var sidebar = document.getElementById('sidebar');
  if(toggle && sidebar){
    toggle.style.display = '';
    toggle.addEventListener('click', function(){
      sidebar.classList.toggle('collapsed');
    });
  }
});
