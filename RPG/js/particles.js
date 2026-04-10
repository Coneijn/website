// Configuración de partículas (ahora coches)
const cars = {
    rows: [2, 3, 26, 27],
    cols: [2, 3, 26, 27],
    list: [],
    speed: 1.5, // Velocidad aumentada para coches
    spawnRate: 90, // Menos coches para mejor visibilidad
    frameCount: 0,
    width: 24, // Ancho del coche
    height: 16, // Alto del coche
    colors: ['#FF5252', '#FFEB3B', '#4CAF50', '#2196F3', '#9C27B0'] // Colores de coches
  };
  
  const DIRECTIONS = {
    RIGHT: 0,
    LEFT: 1,
    DOWN: 2,
    UP: 3
  };
  
  function initParticles() {
    cars.list = [];
    cars.frameCount = 0;
  }
  
  function createParticle() {
    const isHorizontal = Math.random() > 0.5;
    const color = cars.colors[Math.floor(Math.random() * cars.colors.length)];
    
    if (isHorizontal) {
      const rowIndex = Math.floor(Math.random() * cars.rows.length);
      const row = cars.rows[rowIndex];
      const direction = row % 2 === 0 ? DIRECTIONS.RIGHT : DIRECTIONS.LEFT;
      
      let x = direction === DIRECTIONS.RIGHT ? -cars.width : (map[0].length * tileSize);
      const y = (row * tileSize) + (tileSize / 2) - (cars.height / 2);
      
      if (!checkParticleCollisionInLane(row, null, x, y, direction)) {
        cars.list.push({
          x: x,
          y: y,
          row: row,
          col: null,
          direction: direction,
          speed: cars.speed + Math.random() * 0.5, // Variación de velocidad
          width: cars.width,
          height: cars.height,
          color: color
        });
      }
    } else {
      const colIndex = Math.floor(Math.random() * cars.cols.length);
      const col = cars.cols[colIndex];
      const direction = col % 2 === 0 ? DIRECTIONS.DOWN : DIRECTIONS.UP;
      
      const x = (col * tileSize) + (tileSize / 2) - (cars.width / 2);
      let y = direction === DIRECTIONS.DOWN ? -cars.height : (map.length * tileSize);
      
      if (!checkParticleCollisionInLane(null, col, x, y, direction)) {
        cars.list.push({
          x: x,
          y: y,
          row: null,
          col: col,
          direction: direction,
          speed: cars.speed + Math.random() * 0.5,
          width: cars.width,
          height: cars.height,
          color: color
        });
      }
    }
  }
  
  function checkParticleCollisionInLane(row, col, x, y, direction) {
    const buffer = cars.width * 1.5; // Más espacio entre coches
    
    for (const car of cars.list) {
      if ((row !== null && car.row === row) || (col !== null && car.col === col)) {
        let distance;
        if (direction === DIRECTIONS.RIGHT) {
          distance = car.x - x;
        } else if (direction === DIRECTIONS.LEFT) {
          distance = x - car.x;
        } else if (direction === DIRECTIONS.DOWN) {
          distance = car.y - y;
        } else {
          distance = y - car.y;
        }
        
        if (distance > 0 && distance < buffer) {
          return true;
        }
      }
    }
    return false;
  }
  
  function updateParticles() {
    cars.frameCount++;
    if (cars.frameCount >= cars.spawnRate) {
      cars.frameCount = 0;
      createParticle();
    }
    
    for (let i = cars.list.length - 1; i >= 0; i--) {
      const car = cars.list[i];
      
      switch (car.direction) {
        case DIRECTIONS.RIGHT:
          car.x += car.speed;
          if (car.x > map[0].length * tileSize) {
            cars.list.splice(i, 1);
          }
          break;
        case DIRECTIONS.LEFT:
          car.x -= car.speed;
          if (car.x < -car.width) {
            cars.list.splice(i, 1);
          }
          break;
        case DIRECTIONS.DOWN:
          car.y += car.speed;
          if (car.y > map.length * tileSize) {
            cars.list.splice(i, 1);
          }
          break;
        case DIRECTIONS.UP:
          car.y -= car.speed;
          if (car.y < -car.height) {
            cars.list.splice(i, 1);
          }
          break;
      }
    }
  }
  
  function drawParticles() {
    for (const car of cars.list) {
      const screenX = car.x - viewport.x;
      const screenY = car.y - viewport.y;
      
      if (screenX + car.width > 0 && screenX < canvas.width &&
          screenY + car.height > 0 && screenY < canvas.height) {
        drawCar(ctx, screenX, screenY, car.width, car.height, car.color, car.direction);
      }
    }
  }
  
  // Función para dibujar un coche estilizado
  function drawCar(ctx, x, y, width, height, color, direction) {
    ctx.save();
    ctx.translate(x + width/2, y + height/2);
    
    // Rotar según dirección
    if (direction === DIRECTIONS.UP) ctx.rotate(-Math.PI/2);
    else if (direction === DIRECTIONS.DOWN) ctx.rotate(Math.PI/2);
    else if (direction === DIRECTIONS.LEFT) ctx.rotate(Math.PI);
    
    // Cuerpo principal del coche
    ctx.fillStyle = color;
    ctx.beginPath();
    ctx.roundRect(-width/2, -height/2, width, height, 5);
    ctx.fill();
    
    // Ventanas
    ctx.fillStyle = '#A5D6A7';
    ctx.beginPath();
    ctx.roundRect(-width/2 + 6, -height/2 + 6, width - 6, height/2 - 2, 3);
    ctx.fill();
    
    // Luces delanteras
    ctx.fillStyle = '#FFEB3B';
    ctx.fillRect(width/2 - 4, -height/2 + 2, 3, 3);
    ctx.fillRect(width/2 - 4, height/2 - 5, 3, 3);
    
    // Luces traseras
    ctx.fillStyle = '#EF5350';
    ctx.fillRect(-width/2 + 1, -height/2 + 2, 3, 3);
    ctx.fillRect(-width/2 + 1, height/2 - 5, 3, 3);
    
    // Ruedas
    ctx.fillStyle = '#212121';
    ctx.beginPath();
    ctx.arc(-width/3, -height*3/4 + 2, 3, 0, Math.PI * 2);
    ctx.fill();
    ctx.beginPath();
    ctx.arc(width/3, -height*3/4 + 2, 3, 0, Math.PI * 2);
    ctx.fill();
    ctx.beginPath();
    ctx.arc(-width/3, height*3/4 - 2, 3, 0, Math.PI * 2);
    ctx.fill();
    ctx.beginPath();
    ctx.arc(width/3, height*3/4 - 2, 3, 0, Math.PI * 2);
    ctx.fill();
    
    ctx.restore();
  }

  // Al final del archivo, agregamos la función de verificación de colisión
function checkCarCollision() {
  const charCenterX = character.x + character.width / 2;
  const charCenterY = character.y + character.height / 2;
  
  for (const car of cars.list) {
    const carCenterX = car.x + car.width / 2;
    const carCenterY = car.y + car.height / 2;
    
    // Distancia entre centros
    const dx = Math.abs(charCenterX - carCenterX);
    const dy = Math.abs(charCenterY - carCenterY);
    
    // Umbral de colisión (ajustable)
    if (dx < (character.width + car.width) / 2 && 
        dy < (character.height + car.height) / 2) {
      return true; // Hay colisión
    }
  }
  return false; // No hay colisión
}