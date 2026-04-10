// Personaje
const characterSpritesheet = new Image();
characterSpritesheet.src = 'character.png';

const characterSprite = {
  width: 32,
  height: 32,
  cols: 4,
  rows: 4,
  currentFrame: 0,
  totalFrames: 16,
  animationSpeed: 0,
  currentAnimation: 'down',
  animations: {
    'down': { start: 0, end: 3 },
    'up': { start: 4, end: 7 },
    'left': { start: 8, end: 11 },
    'right': { start: 12, end: 15 }
  }
};

const character = {
  x: 5 * tileSize,
  y: 5 * tileSize,
  width: 28,
  height: 28,
  speed: tileSize,
  direction: 'down'
};

let moving = false;

function drawCharacter() {
  const frame = Math.floor(characterSprite.currentFrame);
  const col = frame % characterSprite.cols;
  const row = Math.floor(frame / characterSprite.cols);
  
  const charX = character.x - viewport.x;
  const charY = character.y - viewport.y;
  
  const animation = characterSprite.animations[characterSprite.currentAnimation];
  
  if (characterSprite.currentFrame >= animation.end + 1) {
    characterSprite.currentFrame = animation.start;
  }
  
  ctx.drawImage(
    characterSpritesheet,
    col * characterSprite.width,
    row * characterSprite.height,
    characterSprite.width,
    characterSprite.height,
    charX,
    charY,
    character.width,
    character.height
  );
}

function moveCharacter(direction) {
  const mapWidth = map[0].length * tileSize;
  const mapHeight = map.length * tileSize;
  
  let newX = character.x;
  let newY = character.y;
  moving = false;
  
  characterSprite.currentFrame ++;
  if(character.direction != direction) {
    character.direction = direction;
    characterSprite.currentAnimation = direction;
    characterSprite.currentFrame = characterSprite.animations[direction].start;
  }
  
  if (direction === 'up' && character.y > 0) newY -= character.speed;
  if (direction === 'down' && character.y < mapHeight - character.speed) newY += character.speed;
  if (direction === 'left' && character.x > 0) newX -= character.speed;
  if (direction === 'right' && character.x < mapWidth - character.speed) newX += character.speed;
  
  if (canMove(newX, newY)) {
    character.x = newX;
    character.y = newY;
    centerCameraOnCharacter();
  }
  
  render();
}