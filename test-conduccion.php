<?php
session_start();

$page_title = "Test de Conducción - Drive Safe";
$page_description = "Evalúa tu nivel de conocimiento en conducción, normas de tránsito y cultura vial";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $page_description; ?>">
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Estilos específicos para el test */
        .test-container {
            max-width: 900px;
            margin: 120px auto 60px;
            padding: 0 20px;
        }

        .test-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .test-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 15px;
        }

        .test-subtitle {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 10px;
        }

        .test-info {
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-light);
        }

        .info-icon {
            font-size: 1.5rem;
        }

        /* Contenedor del test */
        .test-wrapper {
            background: var(--surface);
            border-radius: 30px;
            padding: 50px;
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--border);
            margin-bottom: 60px;
        }

        /* Barra de progreso */
        .progress-bar {
            width: 100%;
            height: 8px;
            background: var(--border);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 40px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            width: 0%;
            transition: width 0.3s ease;
            border-radius: 10px;
        }

        .progress-text {
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 20px;
            font-weight: 600;
        }

        /* Pregunta */
        .question-container {
            margin-bottom: 40px;
        }

        .question-number {
            display: inline-block;
            padding: 8px 16px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .question-text {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 25px;
            line-height: 1.5;
        }

        /* Opciones de respuesta */
        .options-container {
            display: grid;
            gap: 15px;
            margin-bottom: 30px;
        }

        .option {
            padding: 18px 24px;
            background: var(--background);
            border: 2px solid var(--border);
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .option input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .option:hover {
            border-color: var(--primary);
            background: rgba(99, 102, 241, 0.05);
            transform: translateX(5px);
        }

        .option input[type="radio"]:checked + label {
            color: var(--primary);
            font-weight: 700;
        }

        /* Botones de navegación */
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: space-between;
            margin-top: 40px;
        }

        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: "Poppins", sans-serif;
        }

        .btn-secondary {
            background: var(--border);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: var(--text-lighter);
            color: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
        }

        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        /* Resultados */
        .results-container {
            text-align: center;
        }

        .result-badge {
            display: inline-block;
            padding: 20px 40px;
            background: linear-gradient(135deg, var(--accent), var(--accent-hover));
            color: white;
            border-radius: 20px;
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.3);
        }

        .score-display {
            font-size: 4rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .score-label {
            font-size: 1.2rem;
            color: var(--text-light);
            margin-bottom: 30px;
        }

        .level-badge {
            display: inline-block;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .level-principiante {
            background: linear-gradient(135deg, #f97316, #fb923c);
        }

        .level-intermedio {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
        }

        .level-experto {
            background: linear-gradient(135deg, #10b981, #34d399);
        }

        .feedback-container {
            background: var(--background);
            border-radius: 20px;
            padding: 30px;
            margin: 30px 0;
            border-left: 5px solid var(--primary);
        }

        .feedback-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 15px;
        }

        .feedback-text {
            font-size: 1rem;
            color: var(--text-light);
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .recommendations {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
        }

        .recommendations-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 15px;
        }

        .recommendation-item {
            padding: 12px;
            background: var(--background);
            border-radius: 10px;
            margin-bottom: 10px;
            color: var(--text-light);
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .recommendation-icon {
            font-size: 1.2rem;
            margin-top: 2px;
        }

        .restart-button {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-dark));
            color: white;
            padding: 16px 40px;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: "Poppins", sans-serif;
            margin-top: 30px;
        }

        .restart-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(6, 182, 212, 0.3);
        }

        .loading {
            text-align: center;
            padding: 40px;
        }

        .loading-spinner {
            display: inline-block;
            width: 40px;
            height: 40px;
            border: 4px solid var(--border);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading-text {
            margin-top: 15px;
            color: var(--text-light);
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Navbar flotante -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <img src="safe-drive-logo-icon-driving-school-vector-symbol-features-car-steering-wheel-green-shield-symbolize-driver-protection-safety-313180268-Photoroom.png" alt="Drive Safe Logo" class="logo-img">
                <span class="logo-text">Drive Safe</span>
            </div>
            <div class="nav-links">
                <a href="index.php" class="nav-link">Inicio</a>
                <a href="index.php#registro" class="nav-link">Registro</a>
                <a href="index.php#noticias" class="nav-link">Noticias</a>
                <a href="index.php#tips" class="nav-link">Tips</a>
            </div>
        </div>
    </nav>

    <div class="test-container">
        <div class="test-header">
            <h1 class="test-title">Test de Conducción</h1>
            <p class="test-subtitle">Evalúa tu nivel de conocimiento sobre seguridad vial</p>
            <div class="test-info">
                <div class="info-item">
                    <span class="info-icon">❓</span>
                    <span>10 preguntas</span>
                </div>
                <div class="info-item">
                    <span class="info-icon">⏱️</span>
                    <span>5-10 minutos</span>
                </div>
                <div class="info-item">
                    <span class="info-icon">🤖</span>
                    <span>Evaluación con IA</span>
                </div>
            </div>
        </div>

        <div class="test-wrapper" id="testContainer">
            <!-- Contenedor dinámico del test -->
        </div>
    </div>

    <footer class="footer">
        <div class="footer-wave">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25"></path>
                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5"></path>
                <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"></path>
            </svg>
        </div>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>
                        <img src="safe-drive-logo-icon-driving-school-vector-symbol-features-car-steering-wheel-green-shield-symbolize-driver-protection-safety-313180268-Photoroom.png" alt="Drive Safe" class="footer-logo">
                        Drive Safe
                    </h4>
                    <p>Educación y seguridad en las carreteras para todos.</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Drive Safe. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        const preguntas = [
            {
                id: 1,
                pregunta: "¿Cuál es la distancia de seguridad recomendada entre vehículos en una autopista?",
                opciones: [
                    "1 segundo",
                    "2-3 segundos",
                    "5 segundos",
                    "No hay distancia obligatoria"
                ],
                respuesta_correcta: 1,
                categoria: "Seguridad"
            },
            {
                id: 2,
                pregunta: "¿Qué significa una línea blanca discontinua en la carretera?",
                opciones: [
                    "No se puede adelantar",
                    "Se puede adelantar si es seguro",
                    "Estacionamiento prohibido",
                    "Zona de peatones"
                ],
                respuesta_correcta: 1,
                categoria: "Normas de tránsito"
            },
            {
                id: 3,
                pregunta: "¿A partir de qué nivel de alcohol en sangre se considera conducción bajo la influencia?",
                opciones: [
                    "0.2 mg/ml",
                    "0.5 mg/ml",
                    "1.0 mg/ml",
                    "1.5 mg/ml"
                ],
                respuesta_correcta: 1,
                categoria: "Seguridad"
            },
            {
                id: 4,
                pregunta: "¿Cuándo debe usar el cinturón de seguridad?",
                opciones: [
                    "Solo en autopistas",
                    "Solo si hay pasajeros",
                    "Siempre, en todos los trayectos",
                    "Solo en la noche"
                ],
                respuesta_correcta: 2,
                categoria: "Seguridad"
            },
            {
                id: 5,
                pregunta: "¿Qué debes hacer si experimentas aquaplaning (pérdida de tracción en lluvia)?",
                opciones: [
                    "Frenar bruscamente",
                    "Mantener la calma y no frenar bruscamente",
                    "Acelerar para recuperar el control",
                    "Girar el volante hacia un lado"
                ],
                respuesta_correcta: 1,
                categoria: "Seguridad"
            },
            {
                id: 6,
                pregunta: "¿Cuál es la velocidad máxima permitida en zona residencial?",
                opciones: [
                    "80 km/h",
                    "60 km/h",
                    "40 km/h",
                    "20 km/h"
                ],
                respuesta_correcta: 2,
                categoria: "Normas de tránsito"
            },
            {
                id: 7,
                pregunta: "¿Qué indica una señal de tránsito de forma octagonal?",
                opciones: [
                    "Precaución",
                    "Alto obligatorio",
                    "Ceda el paso",
                    "Prohibido estacionar"
                ],
                respuesta_correcta: 1,
                categoria: "Normas de tránsito"
            },
            {
                id: 8,
                pregunta: "¿Cuál es el efecto principal de la fatiga en la conducción?",
                opciones: [
                    "Mayor concentración",
                    "Tiempo de reacción más rápido",
                    "Disminución del tiempo de reacción",
                    "Mejor visión periférica"
                ],
                respuesta_correcta: 2,
                categoria: "Cultura vial"
            },
            {
                id: 9,
                pregunta: "¿Qué significa una línea amarilla doble en la carretera?",
                opciones: [
                    "Estacionamiento permitido",
                    "No se puede adelantar en ninguna dirección",
                    "Se puede adelantar desde un lado",
                    "Zona escolar"
                ],
                respuesta_correcta: 1,
                categoria: "Normas de tránsito"
            },
            {
                id: 10,
                pregunta: "¿A qué distancia mínima del semáforo debe frenar un vehículo en luz roja?",
                opciones: [
                    "Justo antes de la línea",
                    "1-2 metros antes de la línea",
                    "En cualquier punto después de verlo",
                    "No hay distancia específica"
                ],
                respuesta_correcta: 1,
                categoria: "Seguridad"
            }
        ];

        let respuestas_usuario = {};
        let pregunta_actual = 0;
        let puntaje_total = 0;

        function renderizarPregunta() {
            const container = document.getElementById('testContainer');
            const pregunta = preguntas[pregunta_actual];
            const porcentaje = ((pregunta_actual + 1) / preguntas.length) * 100;

            let html = `
                <div class="progress-text">Pregunta ${pregunta_actual + 1} de ${preguntas.length}</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: ${porcentaje}%"></div>
                </div>

                <div class="question-container">
                    <span class="question-number">Pregunta ${pregunta_actual + 1}</span>
                    <p class="question-text">${pregunta.pregunta}</p>
                    
                    <form class="options-container">
            `;

            pregunta.opciones.forEach((opcion, index) => {
                html += `
                    <label class="option">
                        <input type="radio" name="respuesta" value="${index}" 
                               ${respuestas_usuario[pregunta_actual] === index ? 'checked' : ''}>
                        <span>${opcion}</span>
                    </label>
                `;
            });

            html += `
                    </form>
                </div>

                <div class="button-group">
                    <button class="btn btn-secondary" onclick="preguntaAnterior()" 
                            ${pregunta_actual === 0 ? 'disabled' : ''}>
                        ← Anterior
                    </button>
                    <button class="btn btn-primary" onclick="siguientePregunta()">
                        ${pregunta_actual === preguntas.length - 1 ? 'Finalizar Test' : 'Siguiente →'}
                    </button>
                </div>
            `;

            container.innerHTML = html;

            // Agregar event listeners
            const radios = container.querySelectorAll('input[type="radio"]');
            radios.forEach(radio => {
                radio.addEventListener('change', (e) => {
                    respuestas_usuario[pregunta_actual] = parseInt(e.target.value);
                });
            });
        }

        function siguientePregunta() {
            if (pregunta_actual === preguntas.length - 1) {
                calcularResultados();
            } else {
                pregunta_actual++;
                renderizarPregunta();
            }
        }

        function preguntaAnterior() {
            if (pregunta_actual > 0) {
                pregunta_actual--;
                renderizarPregunta();
            }
        }

        function calcularResultados() {
            puntaje_total = 0;
            preguntas.forEach((pregunta, index) => {
                if (respuestas_usuario[index] === pregunta.respuesta_correcta) {
                    puntaje_total++;
                }
            });

            const porcentaje = (puntaje_total / preguntas.length) * 100;
            evaluarConIA(porcentaje);
        }

        function evaluarConIA(porcentaje) {
            const container = document.getElementById('testContainer');
            container.innerHTML = `
                <div class="loading">
                    <div class="loading-spinner"></div>
                    <p class="loading-text">Evaluando tus respuestas con IA...</p>
                </div>
            `;

            // Enviar a API para evaluación con IA
            fetch('evaluar-test.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    puntaje_total: puntaje_total,
                    total_preguntas: preguntas.length,
                    porcentaje: porcentaje,
                    respuestas: respuestas_usuario,
                    preguntas: preguntas
                })
            })
            .then(response => response.json())
            .then(data => {
                mostrarResultados(porcentaje, data);
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarResultados(porcentaje, {feedback: 'Error al evaluar. Por favor, intenta nuevamente.'});
            });
        }

        function mostrarResultados(porcentaje, evaluacion) {
            const container = document.getElementById('testContainer');
            let nivelTexto, nivelClase;

            if (porcentaje < 60) {
                nivelTexto = "Principiante";
                nivelClase = "level-principiante";
            } else if (porcentaje < 80) {
                nivelTexto = "Intermedio";
                nivelClase = "level-intermedio";
            } else {
                nivelTexto = "Experto";
                nivelClase = "level-experto";
            }

            let html = `
                <div class="results-container">
                    <div class="result-badge">✅ Test Completado</div>
                    <div class="score-display">${puntaje_total}/${preguntas.length}</div>
                    <div class="score-label">${porcentaje.toFixed(0)}% de respuestas correctas</div>
                    
                    <div class="level-badge ${nivelClase}">
                        ${nivelTexto}
                    </div>

                    <div class="feedback-container">
                        <div class="feedback-title">📊 Evaluación de IA</div>
                        <div class="feedback-text">${evaluacion.feedback || 'Evaluación completada'}</div>
                        
                        <div class="recommendations">
                            <div class="recommendations-title">💡 Recomendaciones para mejorar:</div>
            `;

            if (evaluacion.recomendaciones) {
                evaluacion.recomendaciones.forEach(rec => {
                    html += `<div class="recommendation-item">
                        <span class="recommendation-icon">→</span>
                        <span>${rec}</span>
                    </div>`;
                });
            }

            html += `
                        </div>
                    </div>

                    <button class="restart-button" onclick="reiniciarTest()">
                        Hacer el Test Nuevamente
                    </button>
                </div>
            `;

            container.innerHTML = html;
        }

        function reiniciarTest() {
            pregunta_actual = 0;
            respuestas_usuario = {};
            puntaje_total = 0;
            renderizarPregunta();
        }

        // Inicializar el test
        renderizarPregunta();
    </script>
</body>
</html>
