let gameOver = false;
const gameOverScreen = document.createElement('div');
const restartButton = document.createElement('button');

function setupGameOverScreen() {
  // Estilo de la pantalla de Game Over
  gameOverScreen.id = 'gameOverScreen';
  gameOverScreen.style.position = 'absolute';
  gameOverScreen.style.top = '0';
  gameOverScreen.style.left = '0';
  gameOverScreen.style.width = '100%';
  gameOverScreen.style.height = '100%';
  gameOverScreen.style.backgroundColor = 'rgba(0, 0, 0, 0.8)';
  gameOverScreen.style.display = 'flex';
  gameOverScreen.style.flexDirection = 'column';
  gameOverScreen.style.justifyContent = 'center';
  gameOverScreen.style.alignItems = 'center';
  gameOverScreen.style.color = 'white';
  gameOverScreen.style.fontFamily = "'Press Start 2P', cursive";
  gameOverScreen.style.zIndex = '100';
  gameOverScreen.style.display = 'none';
  
  // Texto de Game Over
  const gameOverText = document.createElement('h1');
  gameOverText.textContent = 'GAME OVER';
  gameOverText.style.fontSize = '24px';
  gameOverText.style.marginBottom = '30px';
  gameOverText.style.textShadow = '3px 3px 0 #ff0000';
  
  // Botón de reinicio
  restartButton.textContent = 'REINICIAR';
  restartButton.style.padding = '10px 20px';
  restartButton.style.fontFamily = "'Press Start 2P', cursive";
  restartButton.style.fontSize = '14px';
  restartButton.style.cursor = 'pointer';
  restartButton.style.backgroundColor = '#ff0000';
  restartButton.style.color = 'white';
  restartButton.style.border = 'none';
  restartButton.style.borderRadius = '5px';
  restartButton.addEventListener('click', resetGame);
  
  // Agregar elementos al screen
  gameOverScreen.appendChild(gameOverText);
  gameOverScreen.appendChild(restartButton);
  
  // Agregar al cuerpo del documento
  document.body.appendChild(gameOverScreen);
}

function showGameOver() {
  gameOver = true;
  gameOverScreen.style.display = 'flex';
  canvas.style.filter = 'blur(2px)';
}

function resetGame() {
  gameOver = false;
  gameOverScreen.style.display = 'none';
  canvas.style.filter = 'none';
  
  // Reiniciar personaje
  character.x = 5 * tileSize;
  character.y = 5 * tileSize;
  character.direction = 'down';
  characterSprite.currentAnimation = 'idle_down';
  
  // Reiniciar coches
  cars.list = [];
  
  // Centrar cámara
  centerCameraOnCharacter();
  
  // Renderizar de nuevo
  render();
}

// Inicializar al cargar
window.addEventListener('load', setupGameOverScreen);