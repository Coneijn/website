// Base de datos de preguntas por ronda
const questions = {
    round1: [
        {
            question: "Nombra un tipo de cuadrilátero",
            answers: [
                { text: "Cuadrado", points: 32, synonyms: ["cuadro", "square"] },
                { text: "Rombo", points: 22, synonyms: ["diamond", "rhombus"] },
                { text: "Rectángulo", points: 16, synonyms: ["rectangle"] },
                { text: "Trapecio", points: 11, synonyms: ["trapezoid"] },
                { text: "Equilátero", points: 8, synonyms: ["triángulo equilátero"] }
            ]
        },
        {
            question: "Menciona un objeto geométrico",
            answers: [
                { text: "Círculo", points: 27, synonyms: ["circunferencia"] },
                { text: "Esfera", points: 23, synonyms: ["bola"] },
                { text: "Triángulo", points: 20, synonyms: ["triangulo"] },
                { text: "Cubo", points: 17, synonyms: ["hexaedro"] },
                { text: "Elipse", points: 13, synonyms: ["oval"] }
            ]
        },
        {
            question: "Menciona un lenguaje de programación",
            answers: [
                { text: "Java", points: 39, synonyms: ["java"] },
                { text: "Python", points: 32, synonyms: ["py"] },
                { text: "Fortran", points: 18, synonyms: ["fortran"] },
                { text: "C++", points: 14, synonyms: ["cpp"] },
                { text: "Go", points: 4, synonyms: ["golang"] }
            ]
        },
        {
            question: "Nombra un matemático famoso",
            answers: [
                { text: "Newton", points: 37, synonyms: ["Isaac Newton"] },
                { text: "Euler", points: 30, synonyms: ["Leonhard Euler"] },
                { text: "Gauss", points: 13, synonyms: ["Carl Gauss"] },
                { text: "Cauchy", points: 10, synonyms: ["Augustin-Louis Cauchy"] },
                { text: "Leibniz", points: 7, synonyms: ["Gottfried Leibniz"] }
            ]
        },
        {
            question: "Nombra un físico famoso",
            answers: [
                { text: "Einstein", points: 47, synonyms: ["Albert Einstein"] },
                { text: "Newton", points: 16, synonyms: ["Isaac Newton"] },
                { text: "Maxwell", points: 16, synonyms: ["James Clerk Maxwell"] },
                { text: "Schrödinger", points: 5, synonyms: ["Erwin Schrödinger"] },
                { text: "Tesla", points: 5, synonyms: ["Nikola Tesla"] }
            ]
        },
        {
            question: "Nombra una operación matemática básica",
            answers: [
                { text: "Suma", points: 76, synonyms: ["adición", "+"] },
                { text: "Resta", points: 9, synonyms: ["sustracción", "-"] },
                { text: "Multiplicación", points: 9, synonyms: ["producto", "×"] },
                { text: "División", points: 3, synonyms: ["cociente", "÷"] },
                { text: "Potenciación", points: 3, synonyms: ["exponenciación"] }
            ]
        },
        {
            question: "Menciona un tipo de triángulo",
            answers: [
                { text: "Equilátero", points: 40, synonyms: ["equilateral"] },
                { text: "Isósceles", points: 28, synonyms: ["isosceles"] },
                { text: "Escaleno", points: 20, synonyms: ["scalene"] },
                { text: "Rectángulo", points: 8, synonyms: ["right triangle"] },
                { text: "Acutángulo", points: 4, synonyms: ["acute"] }
            ]
        },
        {
            question: "Nombra una constante matemática",
            answers: [
                { text: "π (pi)", points: 48, synonyms: ["pi", "3.1416"] },
                { text: "e", points: 20, synonyms: ["número de Euler"] },
                { text: "φ (phi)", points: 8, synonyms: ["número áureo", "1.618"] },
                { text: "Constante de integración", points: 8, synonyms: ["C"] },
                { text: "0", points: 4, synonyms: ["cero"] }
            ]
        }
    ],
    round2: [
        {
            question: "Menciona un Teorema de Cálculo",
            answers: [
                { text: "Teorema Fundamental del Cálculo", points: 28, synonyms: ["TFC"] },
                { text: "Teorema de Green", points: 12, synonyms: [] },
                { text: "Teorema de Stokes", points: 12, synonyms: [] },
                { text: "Teorema del Valor Medio", points: 12, synonyms: ["TVM"] },
                { text: "Teorema de Bolzano", points: 8, synonyms: [] }
            ]
        },
        {
            question: "Menciona un Teorema de Álgebra",
            answers: [
                { text: "Teorema Fundamental del Álgebra", points: 70, synonyms: ["TFA"] },
                { text: "Teorema de Ruffini", points: 10, synonyms: [] },
                { text: "Teorema del Binomio de Newton", points: 5, synonyms: [] },
                { text: "Teorema Chino del Residuo", points: 5, synonyms: [] },
                { text: "Teorema de Gram-Schmidt", points: 5, synonyms: [] }
            ]
        },
        {
            question: "Menciona un tipo de función matemática",
            answers: [
                { text: "Inyectiva", points: 30, synonyms: ["uno a uno"] },
                { text: "Exponencial", points: 20, synonyms: ["exp"] },
                { text: "Logarítmica", points: 15, synonyms: ["log"] },
                { text: "Trigonométrica", points: 15, synonyms: ["seno/coseno"] },
                { text: "Cuadrática", points: 10, synonyms: ["parabólica"] }
            ]
        },
        {
            question: "Menciona un símbolo matemático",
            answers: [
                { text: "π (pi)", points: 25, synonyms: ["3.1416"] },
                { text: "e", points: 25, synonyms: ["número de Euler"] },
                { text: "Σ (sumatoria)", points: 15, synonyms: ["suma"] },
                { text: "ε (épsilon)", points: 10, synonyms: [] },
                { text: "λ (lambda)", points: 10, synonyms: [] }
            ]
        },
        {
            question: "Nombra un tipo de cónica",
            answers: [
                { text: "Parábola", points: 30, synonyms: [] },
                { text: "Elipse", points: 26, synonyms: ["ovalada"] },
                { text: "Hipérbola", points: 22, synonyms: [] },
                { text: "Círculo", points: 17, synonyms: ["circunferencia"] },
                { text: "Cono", points: 5, synonyms: ["cónico"] }
            ]
        },
        {
            question: "Menciona un tipo de número",
            answers: [
                { text: "Real", points: 30, synonyms: ["ℝ"] },
                { text: "Imaginario", points: 17, synonyms: ["complejo puro"] },
                { text: "Primo", points: 17, synonyms: ["primo"] },
                { text: "Complejo", points: 13, synonyms: ["ℂ"] },
                { text: "Natural", points: 13, synonyms: ["ℕ"] }
            ]
        },
        {
            question: "Nombra un tipo de matriz",
            answers: [
                { text: "Cuadrada", points: 30, synonyms: ["n×n"] },
                { text: "Identidad", points: 17, synonyms: ["I"] },
                { text: "Diagonal", points: 17, synonyms: [] },
                { text: "Inversa", points: 9, synonyms: ["A⁻¹"] },
                { text: "Transpuesta", points: 9, synonyms: ["Aᵀ"] }
            ]
        },
        {
            question: "Menciona un concepto que aprendes en cálculo diferencial",
            answers: [
                { text: "Derivada", points: 35, synonyms: ["diferenciación"] },
                { text: "Límite", points: 35, synonyms: ["lim"] },
                { text: "Puntos críticos", points: 15, synonyms: ["extremos"] },
                { text: "Concavidad", points: 5, synonyms: ["cóncavo/convexo"] },
                { text: "Máximos y mínimos", points: 5, synonyms: ["extremos"] }
            ]
        },
        {
            question: "Menciona una función trigonométrica",
            answers: [
                { text: "Seno", points: 64, synonyms: ["sin"] },
                { text: "Tangente", points: 14, synonyms: ["tan"] },
                { text: "Coseno", points: 9, synonyms: ["cos"] },
                { text: "Cotangente", points: 9, synonyms: ["cot"] },
                { text: "Arco tangente", points: 4, synonyms: ["atan"] }
            ]
        }
    ],
    round3: [
        {
            question: "Menciona un Teorema de Ecuaciones Diferenciales",
            answers: [
                { text: "Teorema de Existencia y Unicidad", points: 59, synonyms: ["Picard"] },
                { text: "Teorema de Picard-Lindelöf", points: 18, synonyms: [] },
                { text: "Teorema de Cauchy", points: 12, synonyms: [] },
                { text: "Teorema de Gronwall", points: 6, synonyms: [] },
                { text: "Teorema de Superposición", points: 6, synonyms: [] }
            ]
        },
        {
            question: "Menciona un concepto que aprendes en cálculo integral",
            answers: [
                { text: "Integral", points: 33, synonyms: ["antiderivada"] },
                { text: "Series", points: 33, synonyms: ["sumatoria"] },
                { text: "Sumas de Riemann", points: 33, synonyms: ["particiones"] },
                { text: "Área bajo la curva", points: 25, synonyms: ["área"] },
                { text: "Sólidos de revolución", points: 11, synonyms: ["volumen"] }
            ]
        },
        {
            question: "Menciona un Teorema de Análisis Matemático",
            answers: [
                { text: "Teorema de Heine-Borel", points: 30, synonyms: [] },
                { text: "Teorema de Bolzano-Weierstrass", points: 20, synonyms: [] },
                { text: "Teorema de Cauchy-Bonakowski", points: 20, synonyms: [] },
                { text: "Teorema del Valor Medio", points: 20, synonyms: ["TVM"] },
                { text: "Teorema de Weierstrass", points: 10, synonyms: [] }
            ]
        },
        {
            question: "Menciona una materia donde se usen matrices",
            answers: [
                { text: "Álgebra Lineal", points: 80, synonyms: ["algebra"] },
                { text: "Programación", points: 30, synonyms: ["computación"] },
                { text: "Ecuaciones Diferenciales", points: 20, synonyms: ["EDO"] },
                { text: "Estadística", points: 20, synonyms: [] },
                { text: "Computación", points: 20, synonyms: ["ciencia de datos"] }
            ]
        },
        {
            question: "Nombra un tipo de transformación geométrica",
            answers: [
                { text: "Rotación", points: 50, synonyms: ["giro"] },
                { text: "Traslación", points: 20, synonyms: ["desplazamiento"] },
                { text: "Transformación Lineal", points: 10, synonyms: ["TL"] },
                { text: "Reflexión", points: 10, synonyms: ["simetría"] },
                { text: "Proyección", points: 5, synonyms: [] }
            ]
        },
        {
            question: "Menciona un concepto de probabilidad",
            answers: [
                { text: "Probabilidad", points: 33, synonyms: ["P(A)"] },
                { text: "Valor Esperado", points: 25, synonyms: ["esperanza"] },
                { text: "Varianza", points: 25, synonyms: ["σ²"] },
                { text: "Distribución de Probabilidad", points: 17, synonyms: ["función de densidad"] },
                { text: "Evento", points: 17, synonyms: ["suceso"] }
            ]
        },
        {
            question: "Menciona un espacio de funciones",
            answers: [
                { text: "Funciones Continuas", points: 40, synonyms: ["C⁰"] },
                { text: "Espacio Muestral", points: 20, synonyms: ["Ω"] },
                { text: "Funciones Integrables", points: 20, synonyms: ["L¹"] },
                { text: "L²", points: 20, synonyms: ["espacio de cuadrado integrable"] },
                { text: "R²", points: 10, synonyms: ["plano cartesiano"] }
            ]
        },
        {
            question: "Nombra un espacio vectorial específico",
            answers: [
                { text: "R²", points: 45, synonyms: ["plano real"] },
                { text: "R³", points: 23, synonyms: ["espacio tridimensional"] },
                { text: "Rⁿ", points: 14, synonyms: ["espacio n-dimensional"] },
                { text: "Espacio de Matrices", points: 9, synonyms: ["Mₙₓₙ"] },
                { text: "Espacio Euclidiano", points: 9, synonyms: ["Eⁿ"] }
            ]
        }
    ]
};
// Variables del juego
let currentRound = 1;
let currentQuestion = {};
let score = 0;
let wrongAttempts = 0;
let timer;
let timeLeft = 60;
const MAX_WRONG_ATTEMPTS = 3;


// Elementos del DOM
const questionElement = document.getElementById('question');
const answersGrid = document.getElementById('answers-grid');
const playerInput = document.getElementById('player-input');
const submitBtn = document.getElementById('submit-btn');
const skipBtn = document.getElementById('skip-btn');
const scoreElement = document.getElementById('current-score');
const timerElement = document.querySelector('.timer');
const wrongMark = document.querySelector('.wrong-mark');

// Iniciar juego
function startGame() {
    // Mostrar pantalla de inicio
    const startScreen = document.getElementById('start-screen');
    const countdownElement = document.getElementById('countdown');
    
    let countdown = 3;
    countdownElement.textContent = countdown;
    
    const countdownInterval = setInterval(() => {
        countdown--;
        countdownElement.textContent = countdown;
        
        if (countdown <= 0) {
            clearInterval(countdownInterval);
            startScreen.style.display = 'none';
            document.querySelector('.game-container').style.display = 'block';
            loadQuestion();
            startTimer();
        }
    }, 1000);
}

// Cargar pregunta aleatoria según la ronda
function loadQuestion() {
    const roundKey = `round${currentRound}`;
    const randomIndex = Math.floor(Math.random() * questions[roundKey].length);
    currentQuestion = questions[roundKey][randomIndex];
    
    questionElement.textContent = currentQuestion.question;
    renderAnswers();
}
// skip
// Mostrar respuestas ocultas
function renderAnswers() {
    answersGrid.innerHTML = '';
    currentQuestion.answers.forEach(answer => {
        const answerElement = document.createElement('div');
        answerElement.className = 'answer hidden';
        answerElement.textContent = answer.text;
        answerElement.dataset.points = answer.points;
        answersGrid.appendChild(answerElement);
    });
}

// Temporizador 
function startTimer() {
    timer = setInterval(() => {
        timeLeft--;
        timerElement.textContent = timeLeft;
        
        if (timeLeft <= 0) {
            clearInterval(timer);
            
            alert('¡Tiempo agotado!');
            revealRemainingAnswers();
        }
    }, 1000);
}

// Verificar respuesta
submitBtn.addEventListener('click', checkAnswer);
playerInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') checkAnswer();
});

function normalizeText(text) {
    // Normaliza el texto: elimina acentos, espacios extra, y convierte a minúsculas
    return text
        .toLowerCase()
        .normalize('NFD') // Descompone acentos
        .replace(/[\u0300-\u036f]/g, '') // Elimina acentos
        .replace(/\s+/g, ' ') // Normaliza espacios
        .trim();
}

function normalizeText(text) {
    // Normaliza el texto: elimina acentos, espacios extra, y convierte a minúsculas
    return text
        .toLowerCase()
        .normalize('NFD') // Descompone acentos
        .replace(/[\u0300-\u036f]/g, '') // Elimina acentos
        .replace(/\s+/g, ' ') // Normaliza espacios
        .trim();
}

function checkAnswer() {
    const userAnswer = normalizeText(playerInput.value);
    if (!userAnswer) return;

    // Buscar coincidencia exacta o en sinónimos
    const foundAnswer = currentQuestion.answers.find(ans => {
        const normalizedAnswer = normalizeText(ans.text);
        const normalizedSynonyms = (ans.synonyms || []).map(syn => normalizeText(syn));
        
        // Verifica si la entrada coincide exactamente con la respuesta o un sinónimo
        return (
            normalizedAnswer === userAnswer ||
            normalizedSynonyms.includes(userAnswer) ||
            // Coincidencia parcial solo si es una palabra completa
            normalizedAnswer.split(' ').includes(userAnswer) ||
            normalizedSynonyms.some(syn => syn.split(' ').includes(userAnswer))
        );
    });

    if (foundAnswer) {
        // Verificar si la respuesta ya fue revelada
        const alreadyRevealed = Array.from(document.querySelectorAll('.answer'))
            .some(el => normalizeText(el.textContent) === normalizeText(foundAnswer.text) && !el.classList.contains('hidden'));

        if (alreadyRevealed) {
            playerInput.value = '';
            return;
        }

        // Respuesta válida y nueva
        score += foundAnswer.points;
        scoreElement.textContent = score;
        revealAnswer(foundAnswer.text);

        // Si no quedan respuestas ocultas, avanza
        const unrevealed = document.querySelectorAll('.answer.hidden');
        if (unrevealed.length === 0) {
            setTimeout(() => {
                alert('¡Has encontrado todas las respuestas! Pasando a la siguiente pregunta...');
                nextQuestion();
            }, 1000);
        }
    } else {
        // Respuesta incorrecta
        wrongAttempts++;
        showWrongMark();

        if (wrongAttempts >= MAX_WRONG_ATTEMPTS) {
            setTimeout(() => {
                alert('¡3 errores! Pasando a la siguiente pregunta en 5seg, revisa las respuestas.');
                revealRemainingAnswers();
            }, 1000);
        }
    }

    playerInput.value = '';
}

// Revelar respuesta correcta
function revealAnswer(answerText) {
    const answerElements = document.querySelectorAll('.answer');
    answerElements.forEach(el => {
        if (el.textContent === answerText) {
            el.classList.remove('hidden');
        }
    });
}

// Revelas las respuestas que no fueron adivinadas.
function revealRemainingAnswers() {
    const hiddenAnswers = document.querySelectorAll('.answer.hidden');
    hiddenAnswers.forEach(el => {
        el.classList.remove('hidden');
        el.classList.add('missed'); // estilo opcional
    });

    // Espera 2 segundos antes de pasar a la siguiente pregunta
    setTimeout(() => {
        nextQuestion();
    }, 5000);
}


// Mostrar taché al equivocarse
function showWrongMark() {
    const mark = document.querySelector('.wrong-mark');
    
    // Agrega un nuevo ❌ por cada error
    mark.textContent = '❌'.repeat(wrongAttempts);

    // Animación como ya usabas
    mark.style.animation = 'none';
    void mark.offsetWidth; // Forzar reflow para reiniciar animación
    mark.style.animation = 'showWrong 1s';
}


// Función para manejar el cambio de pregunta
function nextQuestion() {
    wrongAttempts = 0;
    document.querySelector('.wrong-mark').textContent = '';
    currentRound++;
    
    if (currentRound > 3) {
        showScoreForm();
        // Aquí podrías reiniciar el juego o redirigir
    } else {
        clearInterval(timer);
        timeLeft = 60;
        loadQuestion();
        startTimer();
    }
}
// Mostrar formulario para ingresar datos al final del juego
function showScoreForm() {
    const gameContainer = document.querySelector('.game-container');
    gameContainer.innerHTML = `
        <div class="score-form">
            <h2>¡Juego terminado!</h2>
            <p>Puntaje final: ${score}</p>
            <form id="user-data-form">
                <div class="form-group">
                    <label for="career">Carrera:</label>
                    <input type="text" id="career" required>
                </div>
                <div class="form-group">
                    <label for="semester">Semestre:</label>
                    <input type="number" id="semester" min="1" max="12" required>
                </div>
                <button type="submit">Guardar puntaje</button>
            </form>
        </div>
    `;

    document.getElementById('user-data-form').addEventListener('submit', saveScore);
}

// ... (código anterior igual)

function saveScore(e) {
    e.preventDefault();
    
    const career = document.getElementById('career').value;
    const semester = document.getElementById('semester').value;
    
    // Datos a enviar
    const data = {
        career: career,
        semester: semester,
        score: score
    };
    
    // Enviar al servidor PHP
    fetch('guardar_puntaje.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.text())
    .then(result => {
        alert(result); // Mostrar respuesta del servidor
        // Redirigir a index.html después de 2 segundos
        setTimeout(() => {
            window.location.href = 'index.html';
        }, 2000);
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al guardar el puntaje');
        // Redirigir incluso si hay error
        setTimeout(() => {
            window.location.href = 'index.html';
        }, 2000);
    });
}

// ... (resto del código igual)
// Saltar ronda
skipBtn.addEventListener('click', () => {
    alert(`¡Saltando ronda! Pasando a la siguiente pregunta en 5seg, revisa las respuestas.`);
    revealRemainingAnswers();
});


// Iniciar el juego al cargar la página
window.onload = startGame;