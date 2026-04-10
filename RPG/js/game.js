// Lógica principal del juego
let resourcesLoaded = 0;

function resourceLoaded() {
  resourcesLoaded++;
  if (resourcesLoaded === 2) { // Tileset + spritesheet
    centerCameraOnCharacter();

    initParticles(); // <- Inicializa las partículas
    render();

    gameLoop();
  }
}

function render() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  drawMap();
  drawParticles(); // <- Añade esta línea antes del personaje
  drawCharacter();
}

// Configurar eventos de carga
tileset.onload = resourceLoaded;
characterSpritesheet.onload = resourceLoaded;

// En el bucle principal (si tienes uno), añade:
function gameLoop() {
  if (!gameOver) {
    updateParticles();
    
    // Verificar colisión con coches
    if (checkCarCollision()) {
      showGameOver();
    }
    
    render();
    requestAnimationFrame(gameLoop);
  }
}