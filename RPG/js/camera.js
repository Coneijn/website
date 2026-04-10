// Viewport y cámara
const viewport = {
  width: canvas.width,
  height: canvas.height,
  x: 0,
  y: 0
};

function centerCameraOnCharacter() {
  const targetX = character.x - viewport.width / 2 + character.width / 2;
  const targetY = character.y - viewport.height / 2 + character.width / 2;
  
  viewport.x = Math.max(0, Math.min(targetX, map[0].length * tileSize - viewport.width));
  viewport.y = Math.max(0, Math.min(targetY, map.length * tileSize - viewport.height));
}