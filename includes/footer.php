</main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const sidebar=document.getElementById('sidebar'),overlay=document.getElementById('sidebarOverlay'),toggle=document.getElementById('mobileToggle');
if(toggle){toggle.addEventListener('click',()=>{sidebar.classList.add('show');overlay.classList.add('show')})}
if(overlay){overlay.addEventListener('click',()=>{sidebar.classList.remove('show');overlay.classList.remove('show')})}
</script>
</body>
</html>
