// Controles
const keysPressed = {};

function setupControls() {
  document.addEventListener('keydown', (e) => {
    keysPressed[e.key] = true;
    
    if (e.key === 'ArrowUp') moveCharacter('up');
    else if (e.key === 'ArrowDown') moveCharacter('down');
    else if (e.key === 'ArrowLeft') moveCharacter('left');
    else if (e.key === 'ArrowRight') moveCharacter('right');
  });

  // Keypad virtual
  document.getElementById('up')?.addEventListener('click', () => moveCharacter('up'));
  document.getElementById('down')?.addEventListener('click', () => moveCharacter('down'));
  document.getElementById('left')?.addEventListener('click', () => moveCharacter('left'));
  document.getElementById('right')?.addEventListener('click', () => moveCharacter('right'));
}