// Lógica del frontend para el Dashboard de Administrador

document.addEventListener('DOMContentLoaded', () => {
    // Referencias a los elementos del DOM
    const statusChartCtx = document.getElementById('statusChart').getContext('2d');
    const hoursChartCtx = document.getElementById('hoursChart').getContext('2d');
    const viewReportBtn = document.getElementById('view_report_btn');
    const reportResultsContainer = document.getElementById('report-results-container');

    let statusChartInstance = null;
    let hoursChartInstance = null;

    // --- FUNCIÓN PARA DATOS EN TIEMPO REAL (GRÁFICAS) ---
    async function fetchRealTimeData() {
        try {
            const response = await fetch('get_dashboard_data.php');
            if (!response.ok) throw new Error('La respuesta del servidor no fue exitosa.');
            
            const data = await response.json();
            
            if (!data || !data.statusCounts || !data.weeklyHours) {
                throw new Error('La respuesta del servidor no tiene el formato esperado.');
            }
            
            renderStatusChart(data.statusCounts);
            renderHoursChart(data.weeklyHours);

        } catch (error) {
            console.error('Error al obtener datos para el dashboard:', error);
            const container = document.getElementById('charts-container');
            if(container) {
                container.innerHTML = '<p class="error-message">No se pudieron cargar los datos de las gráficas.</p>';
            }
        }
    }

    // --- NUEVA FUNCIÓN PARA DATOS HISTÓRICOS ---
    async function fetchHistoricalData() {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;

        if (!startDate || !endDate) {
            alert('Por favor, seleccione una fecha de inicio y una de fin.');
            return;
        }

        reportResultsContainer.innerHTML = '<p class="loading-message">Cargando reporte...</p>';

        try {
            const response = await fetch(`get_dashboard_data.php?start_date=${startDate}&end_date=${endDate}`);
            if (!response.ok) throw new Error('La respuesta del servidor no fue exitosa.');

            const data = await response.json();

            if (!data || !data.historicalData) {
                 throw new Error('La respuesta del servidor no tiene el formato esperado para el reporte.');
            }
            
            renderReportTable(data.historicalData);

        } catch (error) {
            console.error('Error al obtener el reporte histórico:', error);
            reportResultsContainer.innerHTML = '<p class="error-message">No se pudo cargar el reporte. Intente de nuevo.</p>';
        }
    }

    // --- NUEVA FUNCIÓN PARA RENDERIZAR LA TABLA DEL REPORTE ---
    function renderReportTable(reportData) {
        if (reportData.length === 0) {
            reportResultsContainer.innerHTML = '<p class="no-results-message">No se encontraron registros en el rango de fechas seleccionado.</p>';
            return;
        }

        let tableHTML = `
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Empleado</th>
                        <th>Fecha</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Horas Totales</th>
                    </tr>
                </thead>
                <tbody>
        `;

        reportData.forEach(item => {
            tableHTML += `
                <tr>
                    <td>${item.name}</td>
                    <td>${item.date}</td>
                    <td>${item.punch_in}</td>
                    <td>${item.punch_out}</td>
                    <td>${item.total_hours.toFixed(2)}</td>
                </tr>
            `;
        });

        tableHTML += '</tbody></table>';
        reportResultsContainer.innerHTML = tableHTML;
    }

    // Función para renderizar la gráfica de estados (Dona)
    function renderStatusChart(statusData) {
        if (statusChartInstance) statusChartInstance.destroy();
        
        statusChartInstance = new Chart(statusChartCtx, {
            type: 'doughnut',
            data: {
                labels: ['Trabajando', 'En Break', 'Desconectado'],
                datasets: [{
                    label: 'Estado de Empleados',
                    data: [statusData.working || 0, statusData.on_break || 0, statusData.logged_out || 0],
                    backgroundColor: ['#2ecc71', '#f1c40f', '#bdc3c7'],
                    borderColor: '#ffffff',
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    title: { display: true, text: 'Distribución de Estado Actual' }
                }
            }
        });
    }

    // Función para renderizar la gráfica de horas (Barras)
    function renderHoursChart(hoursData) {
        if (hoursChartInstance) hoursChartInstance.destroy();
        
        hoursChartInstance = new Chart(hoursChartCtx, {
            type: 'bar',
            data: {
                labels: hoursData.map(item => item.name),
                datasets: [{
                    label: 'Horas trabajadas esta semana',
                    data: hoursData.map(item => item.total_hours),
                    backgroundColor: '#3498db',
                    borderColor: '#2980b9',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true,
                        title: { display: true, text: 'Horas' }
                    }
                },
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: 'Total de Horas por Empleado (Semana Actual)' }
                }
            }
        });
    }

    // --- EVENT LISTENERS ---
    // Cargar los datos de las gráficas al iniciar
    fetchRealTimeData();
    // Añadir listener al nuevo botón para generar el reporte
    viewReportBtn.addEventListener('click', fetchHistoricalData);
});