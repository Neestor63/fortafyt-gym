// Cambia entre modo claro y oscuro y lo recuerda 30 días.
document.querySelector('[data-cambiar-tema]').addEventListener('click', () => {
  const oscuro = document.body.classList.toggle('oscuro');
  document.cookie = `modo=${oscuro ? 'oscuro' : 'claro'}; max-age=${30 * 24 * 60 * 60}; path=/; samesite=lax`;
});

// Pide confirmación antes de enviar formularios que borran datos.
document.querySelectorAll('form[data-confirmar]').forEach((formulario) => {
  formulario.addEventListener('submit', (evento) => {
    if (!window.confirm(formulario.dataset.confirmar)) evento.preventDefault();
  });
});
