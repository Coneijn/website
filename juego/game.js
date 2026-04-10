document.addEventListener('DOMContentLoaded', function() {
    // Referencias a elementos del DOM
    const scoreElement = document.getElementById('score');
    const levelElement = document.getElementById('level');
    const correctElement = document.getElementById('correct');
    const restartBtn = document.getElementById('restart-btn');
    const instructionsBtn = document.getElementById('instructions-btn');
    const closeInstructionsBtn = document.getElementById('close-instructions');
    const instructionsPanel = document.getElementById('instructions');
    
    // Variables del juego
    let score = 0;
    let level = 1;
    let correctAnswers = 0;
    let totalAnswers = 0;
    let correctAnswer = 0;
    let gameActive = true;
    
    // Actualizar la interfaz de usuario
    function updateUI() {
        scoreElement.textContent = score;
        levelElement.textContent = level;
        correctElement.textContent = `${correctAnswers}/${totalAnswers}`;
    }
    
    // Configuración del juego Phaser
    const config = {
        type: Phaser.AUTO,
        width: 800,
        height: 500,
        parent: 'game-container',
        backgroundColor: '#f0f8ff',
        scene: {
            preload: preload,
            create: create,
            update: update
        },
        scale: {
            mode: Phaser.Scale.FIT,
            autoCenter: Phaser.Scale.CENTER_BOTH
        }
    };
    
    // Elementos disponibles para contar
    const elements = ['star', 'circle', 'triangle', 'square', 'diamond'];
    const colors = [0xFF6B6B, 0x4ECDC4, 0xFFD166, 0x06D6A0, 0x118AB2, 0xEF476F];
    
    // Instancia del juego
    const game = new Phaser.Game(config);
    
    // Variables de la escena
    let currentElements = [];
    let buttons = [];
    let questionText;
    let feedbackText;
    
    function preload() {
        // Cargar recursos gráficos simples (usaremos formas geométricas)
        this.load.image('star', 'https://png.pngtree.com/png-vector/20190223/ourmid/pngtree-star-vector-icon-png-image_696411.jpg');
        this.load.image('circle', 'https://png.pngtree.com/png-vector/20190223/ourmid/pngtree-star-vector-icon-png-image_696411.jpg');
        this.load.image('triangle', 'https://png.pngtree.com/png-vector/20190223/ourmid/pngtree-star-vector-icon-png-image_696411.jpg');
        this.load.image('square', 'https://png.pngtree.com/png-vector/20190223/ourmid/pngtree-star-vector-icon-png-image_696411.jpg');
        this.load.image('diamond', 'https://png.pngtree.com/png-vector/20190223/ourmid/pngtree-star-vector-icon-png-image_696411.jpg');
    }
    
    function create() {
        // Texto de la pregunta
        questionText = this.add.text(400, 80, '¿Cuántos elementos ves?', {
            font: '32px Arial',
            fill: '#2575fc',
            fontWeight: 'bold'
        }).setOrigin(0.5);
        
        // Texto de feedback
        feedbackText = this.add.text(400, 430, '', {
            font: '24px Arial',
            fill: '#333',
            fontWeight: 'bold'
        }).setOrigin(0.5).setVisible(false);
        
        // Generar un nuevo desafío
        generateNewChallenge(this);
        
        // Configurar botones de reinicio y ayuda
        restartBtn.addEventListener('click', () => {
            resetGame();
            generateNewChallenge(this);
        });
        
        instructionsBtn.addEventListener('click', () => {
            instructionsPanel.style.display = 'block';
        });
        
        closeInstructionsBtn.addEventListener('click', () => {
            instructionsPanel.style.display = 'none';
        });
        
        updateUI();
    }
    
    function update() {
        // Lógica de actualización (si es necesaria)
    }
    
    function generateNewChallenge(scene) {
        // Limpiar elementos anteriores
        currentElements.forEach(element => element.destroy());
        currentElements = [];
        
        buttons.forEach(button => button.destroy());
        buttons = [];
        
        feedbackText.setVisible(false);
        
        if (!gameActive) return;
        
        // Determinar cantidad de elementos según el nivel
        const maxElements = Math.min(5 + level * 2, 20);
        const elementCount = Phaser.Math.Between(1, maxElements);
        correctAnswer = elementCount;
        
        // Determinar elemento a mostrar
        const elementType = Phaser.Utils.Array.GetRandom(elements);
        
        // Generar posiciones aleatorias para los elementos
        const positions = [];
        for (let i = 0; i < elementCount; i++) {
            let x, y;
            let validPosition = false;
            
            // Buscar una posición que no se solape demasiado
            while (!validPosition) {
                x = Phaser.Math.Between(100, 700);
                y = Phaser.Math.Between(120, 320);
                
                validPosition = true;
                for (const pos of positions) {
                    const distance = Phaser.Math.Distance.Between(x, y, pos.x, pos.y);
                    if (distance < 60) {
                        validPosition = false;
                        break;
                    }
                }
                
                if (validPosition) {
                    positions.push({x, y});
                }
            }
        }
        
        // Crear los elementos en pantalla
        for (let i = 0; i < elementCount; i++) {
            const element = scene.add.image(positions[i].x, positions[i].y, elementType);
            const color = Phaser.Utils.Array.GetRandom(colors);
            element.setTint(color);
            element.setScale(0.8 + Math.random() * 0.4);
            element.setInteractive();
            
            // Añadir animación de aparición
            scene.tweens.add({
                targets: element,
                scale: element.scale,
                from: 0,
                duration: 500,
                delay: i * 100,
                ease: 'Back.out'
            });
            
            currentElements.push(element);
        }
        
        // Generar respuestas incorrectas
        let answers = [correctAnswer];
        
        // Asegurarse de que las respuestas incorrectas sean diferentes y positivas
        while (answers.length < 3) {
            let wrongAnswer;
            
            // Diferentes estrategias según el nivel
            if (level < 3) {
                // En niveles bajos, errores cercanos
                wrongAnswer = correctAnswer + Phaser.Math.Between(-2, 2);
            } else if (level < 6) {
                // En niveles medios, errores más variados
                wrongAnswer = correctAnswer + Phaser.Math.Between(-3, 3);
            } else {
                // En niveles altos, errores más desafiantes
                const offset = Phaser.Math.Between(-4, 4);
                wrongAnswer = correctAnswer + offset;
            }
            
            // Asegurar que sea positivo y diferente
            if (wrongAnswer > 0 && wrongAnswer !== correctAnswer && !answers.includes(wrongAnswer)) {
                answers.push(wrongAnswer);
            }
        }
        
        // Mezclar las respuestas
        answers = Phaser.Utils.Array.Shuffle(answers);
        
        // Crear botones de respuesta
        const buttonWidth = 180;
        const buttonHeight = 70;
        const buttonSpacing = 20;
        const totalWidth = buttonWidth * 3 + buttonSpacing * 2;
        const startX = 400 - totalWidth / 2 + buttonWidth / 2;
        
        for (let i = 0; i < 3; i++) {
            const x = startX + i * (buttonWidth + buttonSpacing);
            const y = 380;
            
            // Crear fondo del botón
            const buttonBg = scene.add.graphics();
            buttonBg.fillStyle(0x2575fc, 1);
            buttonBg.fillRoundedRect(x - buttonWidth/2, y - buttonHeight/2, buttonWidth, buttonHeight, 15);
            buttonBg.lineStyle(4, 0x1a5fd8, 1);
            buttonBg.strokeRoundedRect(x - buttonWidth/2, y - buttonHeight/2, buttonWidth, buttonHeight, 15);
            
            // Crear texto del botón
            const buttonText = scene.add.text(x, y, answers[i].toString(), {
                font: '32px Arial',
                fill: '#ffffff',
                fontWeight: 'bold'
            }).setOrigin(0.5);
            
            // Crear zona interactiva
            const buttonZone = scene.add.zone(x, y, buttonWidth, buttonHeight).setInteractive();
            
            // Almacenar referencia al botón
            const button = {
                bg: buttonBg,
                text: buttonText,
                zone: buttonZone,
                value: answers[i]
            };
            
            buttons.push(button);
            
            // Configurar interacción
            buttonZone.on('pointerover', () => {
                if (gameActive) {
                    buttonBg.clear();
                    buttonBg.fillStyle(0x1a5fd8, 1);
                    buttonBg.fillRoundedRect(x - buttonWidth/2, y - buttonHeight/2, buttonWidth, buttonHeight, 15);
                    buttonBg.lineStyle(4, 0x154fbd, 1);
                    buttonBg.strokeRoundedRect(x - buttonWidth/2, y - buttonHeight/2, buttonWidth, buttonHeight, 15);
                }
            });
            
            buttonZone.on('pointerout', () => {
                if (gameActive) {
                    buttonBg.clear();
                    buttonBg.fillStyle(0x2575fc, 1);
                    buttonBg.fillRoundedRect(x - buttonWidth/2, y - buttonHeight/2, buttonWidth, buttonHeight, 15);
                    buttonBg.lineStyle(4, 0x1a5fd8, 1);
                    buttonBg.strokeRoundedRect(x - buttonWidth/2, y - buttonHeight/2, buttonWidth, buttonHeight, 15);
                }
            });
            
            buttonZone.on('pointerdown', () => {
                if (gameActive) {
                    handleAnswer(scene, button.value);
                }
            });
        }
    }
    
    function handleAnswer(scene, selectedAnswer) {
        totalAnswers++;
        gameActive = false;
        
        // Deshabilitar botones
        buttons.forEach(button => {
            button.zone.disableInteractive();
        });
        
        // Verificar respuesta
        if (selectedAnswer === correctAnswer) {
            // Respuesta correcta
            score += 10;
            correctAnswers++;
            
            // Mostrar feedback positivo
            feedbackText.setText('¡Correcto! 🎉');
            feedbackText.setFill('#06D6A0');
            feedbackText.setVisible(true);
            
            // Efecto visual para los elementos
            currentElements.forEach(element => {
                scene.tweens.add({
                    targets: element,
                    scale: element.scale * 1.2,
                    duration: 300,
                    yoyo: true,
                    ease: 'Sine.easeInOut'
                });
            });
            
            // Comprobar si sube de nivel
            if (correctAnswers % 5 === 0) {
                level++;
                scene.time.delayedCall(1000, () => {
                    feedbackText.setText(`¡Subiste al nivel ${level}! ⬆`);
                    feedbackText.setFill('#6a11cb');
                });
            }
        } else {
            // Respuesta incorrecta
            feedbackText.setText(`Incorrecto. La respuesta era ${correctAnswer} 😕`);
            feedbackText.setFill('#EF476F');
            feedbackText.setVisible(true);
            
            // Efecto visual para los elementos
            currentElements.forEach(element => {
                scene.tweens.add({
                    targets: element,
                    alpha: 0.5,
                    duration: 300,
                    ease: 'Power2'
                });
            });
        }
        
        updateUI();
        
        // Esperar y generar nuevo desafío
        scene.time.delayedCall(2000, () => {
            gameActive = true;
            generateNewChallenge(scene);
        });
    }
    
    function resetGame() {
        score = 0;
        level = 1;
        correctAnswers = 0;
        totalAnswers = 0;
        gameActive = true;
        updateUI();
    }
});