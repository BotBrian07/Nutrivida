/**
 * restaurar.js - NutriVida
 * Lógica del formulario de recuperación de contraseña.
 */
document.getElementById('recoverForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const emailInput = document.getElementById('recover-email');
  const msg = document.getElementById('recover-msg');
  const val = (emailInput.value || '').trim();
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)){
    NV.warning('Introduce un correo válido.');
    emailInput.focus();
    return;
  }
  try {
    const res = await fetch('../app/controllers/enviar_recuperacion.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({ correo: val })
    });
    const data = await res.text();
    msg.textContent = "Si el correo existe, revisa tu bandeja.";
    msg.style.display = 'block';
    setTimeout(()=> { msg.style.display = 'none'; }, 5000);
  } catch (err) {
    msg.textContent = 'Error de conexión.';
    msg.style.display = 'block';
  }
});
