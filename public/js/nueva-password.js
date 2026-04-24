/**
 * nueva-password.js - NutriVida
 * Validación de nueva contraseña con requisitos visuales y toggle.
 */

const passwordInput = document.getElementById('password');
const requirementsBox = document.getElementById('requirements-box');
const submitBtn = document.getElementById('submitBtn');
const form = document.getElementById('passwordForm');
const togglePassword = document.getElementById('nv-toggle-password');

// Validadores
function validatePassword(val) {
  return {
    length: val.length >= 8,
    uppercase: (val.match(/[A-Z]/g) || []).length >= 2,
    numbers: (val.match(/[0-9]/g) || []).length >= 4,
    symbols: /[^A-Za-z0-9]/.test(val)
  };
}

// Actualizar estado de requisitos
function updateRequirements(val) {
  if (val.length === 0) {
    requirementsBox.style.display = 'none';
    submitBtn.disabled = true;
    return;
  }

  requirementsBox.style.display = 'block';
  const checks = validatePassword(val);

  const reqLength = document.getElementById('req-length');
  reqLength.style.color = checks.length ? '#28a745' : '#dc3545';
  reqLength.innerHTML = (checks.length ? '<i class="bx bx-check" style="vertical-align:middle; margin-right:4px;"></i>' : '<i class="bx bx-x" style="vertical-align:middle; margin-right:4px;"></i>') + 'Al menos 8 caracteres';

  const reqUppercase = document.getElementById('req-uppercase');
  reqUppercase.style.color = checks.uppercase ? '#28a745' : '#dc3545';
  reqUppercase.innerHTML = (checks.uppercase ? '<i class="bx bx-check" style="vertical-align:middle; margin-right:4px;"></i>' : '<i class="bx bx-x" style="vertical-align:middle; margin-right:4px;"></i>') + 'Al menos 2 letras mayúsculas';

  const reqNumbers = document.getElementById('req-numbers');
  reqNumbers.style.color = checks.numbers ? '#28a745' : '#dc3545';
  reqNumbers.innerHTML = (checks.numbers ? '<i class="bx bx-check" style="vertical-align:middle; margin-right:4px;"></i>' : '<i class="bx bx-x" style="vertical-align:middle; margin-right:4px;"></i>') + 'Al menos 4 números';

  const reqSymbols = document.getElementById('req-symbols');
  reqSymbols.style.color = checks.symbols ? '#28a745' : '#dc3545';
  reqSymbols.innerHTML = (checks.symbols ? '<i class="bx bx-check" style="vertical-align:middle; margin-right:4px;"></i>' : '<i class="bx bx-x" style="vertical-align:middle; margin-right:4px;"></i>') + 'Al menos 1 símbolo especial';

  const allValid = checks.length && checks.uppercase && checks.numbers && checks.symbols;
  submitBtn.disabled = !allValid;
  submitBtn.style.opacity = allValid ? '1' : '0.5';
  submitBtn.style.cursor = allValid ? 'pointer' : 'not-allowed';
}

// Escuchar cambios en el input
passwordInput.addEventListener('input', (e) => {
  updateRequirements(e.target.value);
  
  if (passwordInput.value.length > 0) {
    togglePassword.style.display = 'block';
    setTimeout(() => { togglePassword.style.opacity = '1'; }, 10);
  } else {
    togglePassword.style.opacity = '0';
    setTimeout(() => { togglePassword.style.display = 'none'; }, 300);
  }
});

// Hover effect en el icono toggle
togglePassword.addEventListener('mouseenter', () => {
  togglePassword.style.color = '#00b894';
  togglePassword.style.transform = 'translateY(-50%) scale(1.1)';
});

togglePassword.addEventListener('mouseleave', () => {
  togglePassword.style.color = '#666';
  togglePassword.style.transform = 'translateY(-50%) scale(1)';
});

// Toggle mostrar/ocultar contraseña
togglePassword.addEventListener('click', () => {
  const type = passwordInput.type === 'password' ? 'text' : 'password';
  passwordInput.type = type;
  togglePassword.classList.toggle('bx-hide');
  togglePassword.classList.toggle('bx-show');
});

// Validar al enviar
form.addEventListener('submit', (e) => {
  const checks = validatePassword(passwordInput.value);
  const allValid = checks.length && checks.uppercase && checks.numbers && checks.symbols;
  
  if (!allValid) {
    e.preventDefault();
    const errorMsg = document.getElementById('error-msg');
    errorMsg.textContent = '❌ Completa todos los requisitos de contraseña';
    errorMsg.style.display = 'block';
  }
});
