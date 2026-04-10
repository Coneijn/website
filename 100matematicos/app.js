let myChart = null;
let globalData = []; // Almacenaremos los datos originales aquí
let eficiencia=null;
async function loadData() {
  const response = await fetch('puntajes.csv');
  const csvData = await response.text();
  const rows = csvData.split('\n').slice(1);
  
  globalData = rows
    .filter(row => row.trim() !== '')
    .map(row => {
      const [fecha, carrera, semestre, puntaje] = row.split(',');
      return { 
        fecha, 
        carrera: carrera.trim(),
        semestre: semestre.trim(), 
        puntaje: parseFloat(puntaje) || 0 
      };
    });
  mostrarMetricasCarreras(globalData);
  populateCarreras(globalData);
  filterAndRenderChart(globalData); // Mostrar todos los datos inicialmente
}

function populateCarreras(data) {
  const carreras = [...new Set(data.map(d => d.carrera))];
  const select = document.getElementById('carrera-select');
  
  select.innerHTML = '<option value="all">Todas</option>';
  
  carreras.forEach(carrera => {
    if (carrera) { // Asegurarse que la carrera no esté vacía
      const option = document.createElement('option');
      option.value = carrera;
      option.textContent = carrera;
      select.appendChild(option);
    }
  });
}let ordenActual = 'participacion'; // Valor por defecto

function mostrarMetricasCarreras(data) {
  const contenedor = document.getElementById('metricas-carreras');
  if (!contenedor) return;

  // Calcular métricas por carrera
  const metricas = {};
  data.forEach(({ carrera, puntaje }) => {
    if (!metricas[carrera]) {
      metricas[carrera] = { count: 0, sum: 0 };
    }
    metricas[carrera].count++;
    metricas[carrera].sum += puntaje;
  });

  // Convertir a array y calcular promedio
  let carreras = Object.entries(metricas).map(([carrera, { count, sum }]) => ({
    carrera,
    participacion: count,
    promedio: sum / count
  }));

  // Ordenar según el toggle
  carreras.sort((a, b) => 
    ordenActual === 'participacion' 
      ? b.participacion - a.participacion 
      : b.promedio - a.promedio
  );

  // Generar HTML
  contenedor.innerHTML = carreras
    .map(({ carrera, participacion, promedio }) => `
      <div class="metrica-card">
        <h3>${carrera}</h3>
        <p>📊 Respuestas: <strong>${participacion}</strong></p>
        <p>🎯 Promedio: <strong>${promedio.toFixed(2)}</strong></p>
      </div>
    `)
    .join('');
}

// Evento para el toggle
document.querySelectorAll('#toggle-orden').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('#toggle-orden').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    ordenActual = this.dataset.orden;
    mostrarMetricasCarreras(
      document.getElementById('carrera-select').value === 'all' 
        ? globalData 
        : globalData.filter(d => d.carrera === document.getElementById('carrera-select').value)
    );
  });
});

function filterAndRenderChart() { // Ahora no necesita parámetro
  const carreraSeleccionada = document.getElementById('carrera-select').value;
  const filteredData = carreraSeleccionada === 'all' 
    ? globalData 
    : globalData.filter(d => d.carrera === carreraSeleccionada);

  renderChart(filteredData);
  
}

function renderChart(data) {
  const ctx = document.getElementById('scoreChart').getContext('2d');
  
  if (myChart) myChart.destroy();

  // Agrupar por semestre
  const semestres = [...new Set(data.map(d => d.semestre))].sort((a, b) => a - b);
  const promedios = semestres.map(sem => {
    const scores = data.filter(d => d.semestre === sem).map(d => d.puntaje);
    const promedio = scores.reduce((a, b) => a + b, 0) / scores.length;
    return Number(promedio.toFixed(2)); // Redondear a 2 decimales
  });

  myChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: semestres,
      datasets: [{
        label: 'Puntaje promedio por semestre',
        data: promedios,
        backgroundColor: 'rgba(54, 162, 235, 0.7)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: { 
          beginAtZero: true,
          title: { display: true, text: 'Puntaje promedio' }
        },
        x: {
          title: { display: true, text: 'Semestre' }
        }
      }
    }
  });
}
function click(){
    filterAndRenderChart(); 
}
// Eventos
document.addEventListener('DOMContentLoaded', loadData);
document.getElementById('filter-button').addEventListener('click', click); 