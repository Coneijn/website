document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault(); 

    let fileInput = document.getElementById('fileToUpload');
    let files = fileInput.files;
    let formData = new FormData();
    let statusDiv = document.getElementById('uploadStatus');

    if (files.length === 0) {
        statusDiv.innerHTML = '<p class="error">Por favor, selecciona al menos un archivo.</p>';
        return;
    }

    // --- CAMBIO: Iterar sobre todos los archivos ---
    for (let i = 0; i < files.length; i++) {
        // Usamos 'fileToUpload[]' para que PHP lo reciba como un array
        formData.append('fileToUpload[]', files[i]);
    }
    // --- Fin del Cambio ---

    statusDiv.innerHTML = `Subiendo ${files.length} imágenes...`;

    fetch('upload.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // --- CAMBIO: Manejar respuesta múltiple ---
        let message = '';
        
        if (data.success_count > 0) {
            message += `<p class="success">Se subieron ${data.success_count} imágenes con éxito.</p>`;
        }
        
        if (data.error_count > 0) {
            message += `<p class="error">Fallaron ${data.error_count} imágenes:</p>`;
            // Muestra los mensajes de error específicos
            data.error_messages.forEach(error => {
                message += `<p class="error">- ${error}</p>`;
            });
        }

        statusDiv.innerHTML = message;
        fileInput.value = ''; // Limpiar el input
        // --- Fin del Cambio ---
    })
    .catch(error => {
        console.error('Error:', error);
        statusDiv.innerHTML = `<p class="error">Error al conectar con el servidor.</p>`;
    });
});