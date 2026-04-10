document.addEventListener('DOMContentLoaded', function() {
    const swiper = new Swiper('.swiper-container', {
        direction: 'horizontal',
        loop: false,
        speed: 800,
        effect: 'slide',
        grabCursor: true,
        
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        // Autoplay DESACTIVADO inicialmente
        autoplay: {
            delay: 5000,
            disableOnInteraction: true,
            enabled: false // Esto evita que empiece automáticamente
        },
        on: {
            slideChange: function() {
                if (this.isEnd) {
                    this.autoplay.stop();
                    console.log("Presentación completada. Autoplay detenido.");
                }
            },
        },
        speed: 1000,
        keyboard: {
            enabled: true,
        },
    });

    // Controlador del botón "Iniciar Presentación"
    const btnIniciar = document.getElementById('btn-iniciar');
    
    if (btnIniciar) {
        btnIniciar.addEventListener('click', () => {
            swiper.slideTo(1, 1000);
            swiper.autoplay.start(); // Ahora sí inicia solo al hacer click
            swiper.params.autoplay.enabled = true; // Asegura que esté habilitado
        });
    }
    
    // Botón "Repetir Presentación"
    document.querySelector('.btn-repetir')?.addEventListener('click', () => {
        swiper.slideTo(0, 1000);
        swiper.autoplay.stop(); // Opcional: detener autoplay al repetir
    });
});
// Función para ejemplos rápidos
function usarEjemplo(valor) {
    const input = document.getElementById('numero-input');
    input.value = valor;
    convertir(); // Ejecuta automáticamente la conversión
}
// Función para el conversor interactivo
function convertir() {
    const numero = parseFloat(document.getElementById('numero-input').value);
    if (isNaN(numero)) {
        document.getElementById('resultado').textContent = "¡Ingresa un número válido!";
        return;
    }

    const exponente = Math.floor(Math.log10(Math.abs(numero)));
    const coeficiente = numero / Math.pow(10, exponente);
    
    document.getElementById('resultado').innerHTML = `
        <span>${numero.toLocaleString()} = ${coeficiente.toFixed(3)} × 10<sup>${exponente}</sup></span>
    `;
}
function revealAnswer(card) {
    card.classList.toggle('active');
}