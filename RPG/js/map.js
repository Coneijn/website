// Configuración del mapa
const tileSize = 32;
const tilesetColumns = 3;

// Mapa por defecto (puede ser reemplazado al cargar el laberinto)
let map = [
    ['g', 'd', 'c', 'c', 'd', 'g', 'g', 'g', 'g', 'g','g','g','g','g','g'],
    // ... resto del mapa ...
];

// Tileset
const tileset = new Image();
tileset.src = 'tileset.png';

// Coordenadas de los tiles
const tileCoords = {
  'g': {x: 0, y: 0},
  'd': {x: 1, y: 0},
  'c': {x: 2, y: 0},
  'w': {x: 2, y: 0}
};

// Cargar laberinto desde archivo
async function cargarLaberinto() {
  try {
    const response = await fetch('laberinto.txt');
    if (!response.ok) throw new Error(`Error HTTP: ${response.status}`);
    const texto = await response.text();
    const laberintoArray = parsearLaberinto(texto);
    
    if (validarLaberinto(laberintoArray)) {
      map = laberintoArray;
      console.log('Laberinto cargado correctamente');
      return true;
    }
    throw new Error('El laberinto no cumple con la estructura requerida');
  } catch (error) {
    console.error('Error al cargar el laberinto:', error);
    return false;
  }
}

function drawTile(tileType, x, y) {
  const coords = tileCoords[tileType];
  ctx.drawImage(
    tileset,
    coords.x * tileSize, coords.y * tileSize, tileSize, tileSize,
    x, y, tileSize, tileSize
  );
}

function drawMap() {
  const startCol = Math.floor(viewport.x / tileSize);
  const endCol = Math.min(map[0].length - 1, Math.floor((viewport.x + viewport.width) / tileSize));
  const startRow = Math.floor(viewport.y / tileSize);
  const endRow = Math.min(map.length - 1, Math.floor((viewport.y + viewport.height) / tileSize));
  
  for (let row = startRow; row <= endRow; row++) {
    for (let col = startCol; col <= endCol; col++) {
      const tileX = col * tileSize - viewport.x;
      const tileY = row * tileSize - viewport.y;
      drawTile(map[row][col], tileX, tileY);
      
      ctx.strokeStyle = 'rgba(0, 0, 0, 0.2)';
      ctx.strokeRect(tileX, tileY, tileSize, tileSize);
    }
  }
}

function canMove(x, y) {
  const col = Math.floor(x / tileSize);
  const row = Math.floor(y / tileSize);
  return map[row][col] !== 'w';
}