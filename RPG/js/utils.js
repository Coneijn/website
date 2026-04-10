// Funciones utilitarias compartidas

function parsearLaberinto(texto) {
  const limpio = texto.replace(/\s+/g, '');
  const contenido = limpio.match(/^\[(.*)\]$/)[1];
  return contenido.split('],[').map(fila => {
    const valores = fila.replace(/[\[\]']/g, '').split(',');
    return valores.filter(Boolean);
  });
}

function validarLaberinto(laberinto) {
  if (!Array.isArray(laberinto)) return false;
  
  const filas = laberinto.length;
  if (filas !== 30) return false;
  
  for (let fila of laberinto) {
    if (!Array.isArray(fila) || fila.length !== 30) return false;
    for (let celda of fila) {
      if (!['g', 'd', 'c', 'w'].includes(celda)) return false;
    }
  }
  
  return true;
}