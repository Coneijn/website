// Punto de entrada principal
const canvas = document.getElementById('gameCanvas');
const ctx = canvas.getContext('2d');

// Inicializar el juego
async function init() {
  await cargarLaberinto();
  setupControls();
  resourceLoaded(); // En caso de que los recursos ya estén cargados
  render();
}

// Iniciar el juego cuando el DOM esté listo
if (document.readyState === 'complete') {
  init();
} else {
  document.addEventListener('DOMContentLoaded', init);
}