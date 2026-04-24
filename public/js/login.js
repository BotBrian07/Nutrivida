/**
 * login.js - NutriVida
 * Lógica completa de Login y Registro: toggle visual, CAPTCHA, 
 * validación inline, toggle de contraseña y AJAX.
 */

// Toggle visual entre login y registro
const container = document.getElementById('nv-container');
document.getElementById('nv-open-register')?.addEventListener('click', ()=> container.classList.add('active'));
document.getElementById('nv-open-login')?.addEventListener('click', ()=> container.classList.remove('active'));

// Referencias de formularios
const registerForm = document.getElementById('nv-register-form');
const loginForm = document.getElementById('nv-login-form');

const correo = document.getElementById('nv-reg-email');
const password = document.getElementById('nv-reg-pass');

// Utilidad: crear/obtener mensaje inline junto al input
function ensureInlineMsg(input){
  const wrapper = input.closest('.input-box') || input.parentElement;
  let next = wrapper.nextElementSibling;
  if (next && next.classList && next.classList.contains('inline-msg')) {
    return next;
  }
  const msg = document.createElement('div');
  msg.className = 'inline-msg';
  msg.style.color = '#c0392b';
  msg.style.fontSize = '13px';
  msg.style.margin = '6px 0 0 6px';
  msg.style.maxWidth = '380px';
  msg.style.lineHeight = '1.2';
  wrapper.parentNode.insertBefore(msg, wrapper.nextSibling);
  return msg;
}

// ==========================================
// CAPTCHA DINÁMICO
// ==========================================
let nvCaptchaText = '';
(function initNvCaptcha(){
  const container = document.getElementById('nv-captcha-container');
  const reloadBtn = document.getElementById('nv-captcha-reload');
  const toastEl = document.getElementById('nv-toast');
  if (!container) return;

  const canvas = document.createElement('canvas');
  canvas.width = 140; canvas.height = 40;
  canvas.style.display = 'block';
  canvas.style.cursor = 'pointer';
  canvas.title = 'Haz clic para regenerar el CAPTCHA';
  container.appendChild(canvas);
  container.style.height = canvas.height + 'px';
  const ctx = canvas.getContext('2d');

  function generarTextoCaptcha(longitud = 6){
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    let texto = '';
    for (let i = 0; i < longitud; i++) texto += chars.charAt(Math.floor(Math.random()*chars.length));
    return texto;
  }

  function dibujar(){
    const w = canvas.width, h = canvas.height;
    ctx.clearRect(0,0,w,h);
    const grad = ctx.createLinearGradient(0,0,w,h);
    grad.addColorStop(0,'#fbfcff'); grad.addColorStop(1,'#e9eefb');
    ctx.fillStyle = grad; ctx.fillRect(0,0,w,h);
    nvCaptchaText = generarTextoCaptcha(6);
    for (let i=0;i<nvCaptchaText.length;i++){
      const ch = nvCaptchaText[i];
      const fontSize = Math.floor(Math.random()*6)+18;
      ctx.font = `bold ${fontSize}px Arial`;
      const angle = (Math.random()-0.5)*0.4;
      ctx.save();
      ctx.translate(14 + i*20, 28);
      ctx.rotate(angle);
      ctx.fillStyle = `rgb(${Math.floor(Math.random()*110)},${Math.floor(Math.random()*110)},${Math.floor(Math.random()*110)})`;
      ctx.fillText(ch,0,0);
      ctx.restore();
    }
    for (let i=0;i<3;i++){ ctx.beginPath(); ctx.moveTo(Math.random()*w, Math.random()*h); ctx.lineTo(Math.random()*w, Math.random()*h); ctx.strokeStyle = `rgba(${Math.floor(Math.random()*255)},${Math.floor(Math.random()*255)},${Math.floor(Math.random()*255)},0.35)`; ctx.lineWidth=1; ctx.stroke(); }
    for (let i=0;i<60;i++){ ctx.fillStyle = `rgba(0,0,0,${Math.random()*0.18})`; ctx.beginPath(); ctx.arc(Math.random()*w, Math.random()*h, 1,0,Math.PI*2); ctx.fill(); }
  }

  function showToast(msg, timeout=2200){
    if (!toastEl) return alert(msg);
    toastEl.textContent = msg; toastEl.style.display = 'block'; toastEl.style.opacity = '1';
    clearTimeout(toastEl._t);
    toastEl._t = setTimeout(()=>{ toastEl.style.transition = 'opacity 280ms'; toastEl.style.opacity = '0'; setTimeout(()=> toastEl.style.display='none',300); }, timeout);
  }

  canvas.addEventListener('click', dibujar);
  if (reloadBtn) reloadBtn.addEventListener('click', dibujar);
  dibujar();
  window.nvShowCaptchaToast = showToast;
})();

// ==========================================
// VALIDADORES
// ==========================================
function emailIsValid(val){
  return /^[^\s@]+@[^\s@]+$/.test((val||'').trim());
}

function passwordErrorsList(val){
  val = val || '';
  const errs = [];
  if(val.length < 8) errs.push('La contraseña debe tener al menos 8 caracteres.');
  const mayus = (val.match(/[A-Z]/g) || []).length;
  if(mayus < 2) errs.push('Al menos 2 letras mayúsculas.');
  const dig = (val.match(/[0-9]/g) || []).length;
  if(dig < 4) errs.push('Al menos 4 números.');
  if(!/[^A-Za-z0-9]/.test(val)) errs.push('Al menos 1 símbolo (no alfanumérico).');
  return errs;
}

// ==========================================
// MODAL CAPTCHA
// ==========================================
let captchaVerified = false;

const captchaModal = document.getElementById('nv-captcha-modal');
const captchaInput = document.getElementById('nv-reg-captcha');
const captchaVerifyBtn = document.getElementById('nv-captcha-verify');
const captchaCancelBtn = document.getElementById('nv-captcha-cancel');
const toastEl = document.getElementById('nv-toast');

function showCaptchaModal() {
  captchaModal.style.display = 'flex';
  captchaInput.value = '';
  captchaInput.focus();
  if (toastEl) toastEl.style.display = 'none';
}

function hideCaptchaModal() {
  captchaModal.style.display = 'none';
  captchaInput.value = '';
  if (toastEl) toastEl.style.display = 'none';
}

captchaVerifyBtn?.addEventListener('click', () => {
  const userInput = captchaInput.value.trim();
  if (userInput === nvCaptchaText) {
    captchaVerified = true;
    hideCaptchaModal();
    registerForm.dispatchEvent(new Event('submit'));
  } else {
    if (toastEl) {
      toastEl.textContent = '❌ CAPTCHA incorrecto. Inténtalo de nuevo.';
      toastEl.style.display = 'block';
      toastEl.style.color = '#c0392b';
    }
    captchaInput.value = '';
    captchaInput.focus();
    const canvas = document.querySelector('#nv-captcha-container canvas');
    if (canvas) canvas.click();
  }
});

captchaCancelBtn?.addEventListener('click', hideCaptchaModal);

captchaInput?.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') {
    e.preventDefault();
    captchaVerifyBtn.click();
  }
});

// ==========================================
// REGISTRO
// ==========================================
registerForm?.addEventListener('submit', e => {
  e.preventDefault();
  
  if (captchaVerified) {
    captchaVerified = false;
    procesarRegistro();
    return;
  }

  const prevMsgs = registerForm.querySelectorAll('.inline-msg');
  prevMsgs.forEach(m => m.remove());

  const errors = [];
  if(!emailIsValid(correo?.value)){
    errors.push({el: correo, msg: 'El correo debe ser válido'});
  }
  const pwErrs = passwordErrorsList(password?.value);
  if(pwErrs.length) {
    errors.push({el: password, msg: pwErrs.join('<br>')});
  }

  if(errors.length){
    errors.forEach((it, idx) => {
      const msg = ensureInlineMsg(it.el);
      msg.innerHTML = '• ' + it.msg;
    });
    errors[0].el.focus();
    return;
  }

  showCaptchaModal();
});

function procesarRegistro() {
  const u = document.getElementById('nv-reg-user').value.trim();
  const mail = correo.value.trim();
  const p = password.value;
  const rol = document.getElementById('nv-reg-rol').value;
  if (!u || !mail || !p || !rol) return NV.warning('Completa todos los campos');
  
  const formData = new FormData();
  formData.append('action', 'register');
  formData.append('nombre', u);
  formData.append('correo', mail);
  formData.append('password', p);
  formData.append('rol', rol);
  
  fetch('Login.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      const leftMsgs = registerForm.querySelectorAll('.inline-msg');
      leftMsgs.forEach(m => m.remove());
      NV.success('Registro exitoso. Ahora puedes iniciar sesión.');
      container.classList.remove('active');
      document.getElementById('nv-login-user').value = u;
      registerForm.reset();
    } else {
      NV.error(data.message || 'Error al registrar usuario');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    NV.error('Error al procesar el registro');
  });
}

// ==========================================
// TOGGLE CONTRASEÑA LOGIN
// ==========================================
const toggleLoginPass = document.getElementById('nv-toggle-login-pass');
const loginPassInput = document.getElementById('nv-login-pass');

loginPassInput?.addEventListener('input', () => {
  if (loginPassInput.value.length > 0) {
    toggleLoginPass.style.display = 'block';
    setTimeout(() => { toggleLoginPass.style.opacity = '1'; }, 10);
  } else {
    toggleLoginPass.style.opacity = '0';
    setTimeout(() => { toggleLoginPass.style.display = 'none'; }, 300);
  }
});

toggleLoginPass?.addEventListener('mouseenter', () => {
  toggleLoginPass.style.color = '#00b894';
  toggleLoginPass.style.transform = 'translateY(-50%) scale(1.1)';
});

toggleLoginPass?.addEventListener('mouseleave', () => {
  toggleLoginPass.style.color = '#666';
  toggleLoginPass.style.transform = 'translateY(-50%) scale(1)';
});

toggleLoginPass?.addEventListener('click', () => {
  const type = loginPassInput.type === 'password' ? 'text' : 'password';
  loginPassInput.type = type;
  toggleLoginPass.classList.toggle('bx-hide');
  toggleLoginPass.classList.toggle('bx-show');
});

// ==========================================
// TOGGLE CONTRASEÑA REGISTRO
// ==========================================
const toggleRegPass = document.getElementById('nv-toggle-reg-pass');
const regPassInput = document.getElementById('nv-reg-pass');

regPassInput?.addEventListener('input', () => {
  if (regPassInput.value.length > 0) {
    toggleRegPass.style.display = 'block';
    setTimeout(() => { toggleRegPass.style.opacity = '1'; }, 10);
  } else {
    toggleRegPass.style.opacity = '0';
    setTimeout(() => { toggleRegPass.style.display = 'none'; }, 300);
  }
});

toggleRegPass?.addEventListener('mouseenter', () => {
  toggleRegPass.style.color = '#00b894';
  toggleRegPass.style.transform = 'translateY(-50%) scale(1.1)';
});

toggleRegPass?.addEventListener('mouseleave', () => {
  toggleRegPass.style.color = '#666';
  toggleRegPass.style.transform = 'translateY(-50%) scale(1)';
});

toggleRegPass?.addEventListener('click', () => {
  const type = regPassInput.type === 'password' ? 'text' : 'password';
  regPassInput.type = type;
  toggleRegPass.classList.toggle('bx-hide');
  toggleRegPass.classList.toggle('bx-show');
});

// ==========================================
// LOGIN
// ==========================================
loginForm?.addEventListener('submit', e => {
  e.preventDefault();
  const user = document.getElementById('nv-login-user').value.trim();
  const pass = document.getElementById('nv-login-pass').value;
  
  const formData = new FormData();
  formData.append('action', 'login');
  formData.append('usuario', user);
  formData.append('password', pass);
  
  fetch('Login.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      window.location.href = data.redirect;
    } else {
      // Si falla, mostramos alerta premium y limpiamos el campo de contraseña
      NV.error(data.message || 'Credenciales incorrectas');
      const passField = document.getElementById('nv-login-pass');
      if (passField) {
        passField.value = '';
        passField.focus();
      }
    }
  })
  .catch(error => {
    console.error('Error:', error);
    NV.error('Error al procesar el inicio de sesión');
  });
});
