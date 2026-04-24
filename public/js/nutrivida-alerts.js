/**
 * nutrivida-alerts.js
 * Alertas personalizadas con SweetAlert2 y temática NutriVida.
 * Requiere: SweetAlert2 CDN cargado previamente.
 */

const NV = {
  // Colores NutriVida
  _colors: {
    primary: '#6FBE4A',
    primaryDark: '#4b9e25',
    danger: '#ef4444',
    warning: '#ff9800',
    info: '#2196f3',
  },

  /**
   * Alerta de éxito
   */
  success(message, title = '¡Éxito!') {
    return Swal.fire({
      title: title,
      text: message,
      icon: 'success',
      confirmButtonColor: '#6FBE4A',
      confirmButtonText: 'Aceptar',
      customClass: {
        popup: 'nv-swal-popup',
      }
    });
  },

  /**
   * Alerta de error
   */
  error(message, title = '¡Error!') {
    return Swal.fire({
      title: title,
      text: message,
      icon: 'error',
      confirmButtonColor: '#ef4444',
      confirmButtonText: 'Aceptar',
      customClass: {
        popup: 'nv-swal-popup',
      }
    });
  },

  /**
   * Alerta de advertencia
   */
  warning(message, title = 'Atención') {
    return Swal.fire({
      title: title,
      text: message,
      icon: 'warning',
      confirmButtonColor: '#ff9800',
      confirmButtonText: 'Aceptar',
      customClass: {
        popup: 'nv-swal-popup',
      }
    });
  },

  /**
   * Alerta informativa
   */
  info(message, title = 'Información') {
    return Swal.fire({
      title: title,
      text: message,
      icon: 'info',
      confirmButtonColor: '#2196f3',
      confirmButtonText: 'Aceptar',
      customClass: {
        popup: 'nv-swal-popup',
      }
    });
  },

  /**
   * Diálogo de confirmación (reemplaza confirm())
   * Retorna true si el usuario confirma, false si cancela.
   */
  async confirm(message, title = '¿Estás seguro?', confirmText = 'Sí, confirmar', cancelText = 'Cancelar') {
    const result = await Swal.fire({
      title: title,
      text: message,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#6FBE4A',
      cancelButtonColor: '#ef4444',
      confirmButtonText: confirmText,
      cancelButtonText: cancelText,
      customClass: {
        popup: 'nv-swal-popup',
      }
    });
    return result.isConfirmed;
  },

  /**
   * Toast (notificación pequeña en esquina)
   */
  toast(message, icon = 'success') {
    const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
      customClass: {
        popup: 'nv-swal-toast',
      },
      didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
      }
    });
    return Toast.fire({ icon: icon, title: message });
  },

  /**
   * Alerta automática: detecta si es éxito o error según el mensaje
   */
  auto(message, isSuccess = true) {
    if (isSuccess) {
      return this.success(message);
    } else {
      return this.error(message);
    }
  }
};

/**
 * Cerrar sesión con confirmación personalizada
 */
function confirmarCerrarSesion(event) {
  event.preventDefault();
  const link = event.currentTarget.getAttribute('href') || 'Login.php';
  Swal.fire({
    title: '¿Cerrar sesión?',
    text: 'Estás a punto de cerrar tu sesión en NutriVida.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#6FBE4A',
    cancelButtonColor: '#ef4444',
    confirmButtonText: 'Sí, cerrar sesión',
    cancelButtonText: 'Cancelar',
    customClass: {
      popup: 'nv-swal-popup',
    }
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = link;
    }
  });
}
