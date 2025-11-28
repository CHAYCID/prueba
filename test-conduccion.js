// Preguntas del test de conducción
const preguntasTest = [
  {
    id: 1,
    pregunta: "¿Qué distancia de seguridad debes mantener con el vehículo de adelante?",
    opciones: ["3 segundos de distancia", "1 metro", "5 metros", "La menor posible"],
    correcta: 0,
    icon: "🚗",
  },
  {
    id: 2,
    pregunta: "¿Qué significa una señal de ALTO (🛑)?",
    opciones: ["Detenerse completamente", "Ceder el paso", "Precaución", "Zona de escuela"],
    correcta: 0,
    icon: "🛑",
  },
  {
    id: 3,
    pregunta: "¿Cuándo debes usar el cinturón de seguridad?",
    opciones: ["Solo en autopista", "Solo el conductor", "Siempre, conductor y pasajeros", "Solo en viajes largos"],
    correcta: 2,
    icon: "🔒",
  },
  {
    id: 4,
    pregunta: "¿Cuál es el límite de velocidad en zonas urbanas normalmente?",
    opciones: ["80 km/h", "50-60 km/h", "100 km/h", "40 km/h"],
    correcta: 1,
    icon: "⚡",
  },
  {
    id: 5,
    pregunta: "¿Es seguro conducir después de consumir alcohol?",
    opciones: ["Sí, si es poco", "No, nunca", "Solo una bebida", "Si comes algo"],
    correcta: 1,
    icon: "🚫",
  },
  {
    id: 6,
    pregunta: "¿Qué significan líneas blancas continuas en el carril?",
    opciones: [
      "Puedes cambiar de carril libremente",
      "Solo para estacionar",
      "No se puede cambiar de carril",
      "Zona de escuela",
    ],
    correcta: 2,
    icon: "↔️",
  },
  {
    id: 7,
    pregunta: "¿Con qué frecuencia debes revisar tus espejos?",
    opciones: [
      "Constantemente cada 5-10 segundos",
      "Solo al cambiar de carril",
      "Una vez por hora",
      "Al llegar a destino",
    ],
    correcta: 0,
    icon: "👀",
  },
  {
    id: 8,
    pregunta: "¿Cuál es la conducta más peligrosa al volante?",
    opciones: ["Respetar límites", "Mantener distancia", "Usar cinturón", "Usar celular y conducir"],
    correcta: 3,
    icon: "📱",
  },
  {
    id: 9,
    pregunta: "¿Qué es la fatiga al volante?",
    opciones: ["Estrés emocional", "Adormecimiento y falta de concentración", "Ansiedad", "Miedo a conducir"],
    correcta: 1,
    icon: "😴",
  },
  {
    id: 10,
    pregunta: "¿Cómo debes actuar ante un accidente de tránsito?",
    opciones: [
      "Irte del lugar",
      "Esperar a que se vaya",
      "Llamar a emergencias, documentar y ayudar",
      "Discutir con el otro conductor",
    ],
    correcta: 2,
    icon: "🚨",
  },
]

let testActual = {
  nombre: "",
  email: "",
  preguntaActual: 0,
  respuestas: {},
  comenzo: false,
}

function iniciarTest() {
  const nombre = document.getElementById("test-nombre").value.trim()

  if (!nombre) {
    alert("Por favor ingresa tu nombre para comenzar")
    return
  }

  testActual.nombre = nombre
  testActual.email = document.getElementById("test-email").value.trim()
  testActual.preguntaActual = 0
  testActual.respuestas = {}
  testActual.comenzo = true

  document.getElementById("test-inicio").classList.remove("active")
  document.getElementById("test-preguntas").classList.add("active")

  mostrarPregunta(0)
}

function mostrarPregunta(indice) {
  if (indice >= preguntasTest.length) {
    finalizarTest()
    return
  }

  const pregunta = preguntasTest[indice]
  const contenedor = document.getElementById("pregunta-contenedor")
  const porcentajeProgreso = (indice / preguntasTest.length) * 100

  document.getElementById("progress-fill").style.width = porcentajeProgreso + "%"
  document.getElementById("pregunta-actual").textContent = indice + 1

  let botonesNavegacion = ``

  if (indice > 0) {
    botonesNavegacion += `<button class="btn-anterior" onclick="irPreguntaAnterior()">← Anterior</button>`
  }

  if (indice < preguntasTest.length - 1) {
    botonesNavegacion += `<button class="btn-siguiente" onclick="irPreguntaSiguiente()" id="btn-siguiente">Siguiente →</button>`
  } else {
    botonesNavegacion += `<button class="btn-finalizar" onclick="finalizarTest()">Finalizar Test</button>`
  }

  contenedor.innerHTML = `
    <div class="pregunta-card">
      <div class="pregunta-numero">Pregunta ${indice + 1} de 10</div>
      <div class="pregunta-icon">${pregunta.icon}</div>
      <h3 class="pregunta-texto">${pregunta.pregunta}</h3>
      <div class="opciones-container">
        ${pregunta.opciones
          .map(
            (opcion, idx) => `
          <button class="opcion-btn" onclick="seleccionarRespuesta(${indice}, ${idx})" data-index="${idx}">
            <span class="opcion-letra">${String.fromCharCode(65 + idx)}</span>
            <span class="opcion-texto">${opcion}</span>
          </button>
        `,
          )
          .join("")}
      </div>
      <div class="pregunta-footer">
        ${botonesNavegacion}
      </div>
    </div>
  `

  testActual.preguntaActual = indice

  if (testActual.respuestas.hasOwnProperty(indice)) {
    const btnAnterior = document.querySelector(`[data-index="${testActual.respuestas[indice]}"]`)
    if (btnAnterior) {
      btnAnterior.classList.add("seleccionada")
    }
  }
}

function seleccionarRespuesta(indice, opcionIdx) {
  // Guardar respuesta
  testActual.respuestas[indice] = opcionIdx
  console.log("[v0] Respuesta guardada - Pregunta " + indice + ": opción " + opcionIdx)
  console.log("[v0] Todas las respuestas:", testActual.respuestas)

  // Actualizar UI - Remover clase seleccionada de todos los botones
  document.querySelectorAll(".opcion-btn").forEach((btn) => btn.classList.remove("seleccionada"))

  // Agregar clase seleccionada al botón clickeado
  const botonesActuales = document.querySelectorAll(".opcion-btn")
  if (botonesActuales[opcionIdx]) {
    botonesActuales[opcionIdx].classList.add("seleccionada")
  }
}

function irPreguntaSiguiente() {
  mostrarPregunta(testActual.preguntaActual + 1)
}

function irPreguntaAnterior() {
  if (testActual.preguntaActual > 0) {
    mostrarPregunta(testActual.preguntaActual - 1)
  }
}

async function finalizarTest() {
  console.log("[v0] Finalizando test con respuestas:", testActual.respuestas)

  const todasRespondidas = Object.keys(testActual.respuestas).length === preguntasTest.length

  if (!todasRespondidas) {
    alert(
      `Por favor responde todas las preguntas antes de finalizar. Respondidas: ${Object.keys(testActual.respuestas).length} de ${preguntasTest.length}`,
    )
    return
  }

  document.getElementById("test-preguntas").classList.remove("active")
  document.getElementById("test-resultados").classList.add("active")

  // Mostrar cargando
  document.getElementById("resultado-retroalimentacion").innerHTML = '<div class="loading">Evaluando tu test...</div>'

  try {
    const payload = {
      respuestas: Object.keys(testActual.respuestas).reduce((acc, key) => {
        acc[Number.parseInt(key) + 1] = { seleccionada: testActual.respuestas[key] }
        return acc
      }, {}),
      nombre_usuario: testActual.nombre,
      email_usuario: testActual.email,
    }

    console.log("[v0] Enviando payload:", JSON.stringify(payload, null, 2))

    const response = await fetch("evaluar-test-ia.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    })

    console.log("[v0] Response status:", response.status)
    const responseText = await response.text()
    console.log("[v0] Response text:", responseText)

    const resultado = JSON.parse(responseText)
    console.log("[v0] Respuesta parseada:", resultado)

    if (resultado.success) {
      mostrarResultados(resultado)
      console.log("[v0] Test evaluado correctamente")
    } else {
      console.log("[v0] Error response:", resultado)
      document.getElementById("resultado-retroalimentacion").innerHTML =
        '<p class="error">Error: ' + (resultado.message || "Error al evaluar el test") + "</p>"
    }
  } catch (error) {
    console.log("[v0] Fetch error:", error.message)
    document.getElementById("resultado-retroalimentacion").innerHTML =
      '<p class="error">Error de conexión: ' + error.message + "</p>"
  }
}

function mostrarResultados(resultado) {
  document.getElementById("resultado-aciertos").textContent = resultado.aciertos
  document.getElementById("resultado-porcentaje").textContent = resultado.porcentaje + "%"

  const nivelBadge = document.querySelector(".nivel-badge")
  nivelBadge.textContent = resultado.nivel
  nivelBadge.style.backgroundColor = resultado.color_nivel

  const iconMap = {
    Experto: "🏆",
    Intermedio: "📈",
    Principiante: "🌱",
  }

  document.getElementById("resultado-icon").textContent = iconMap[resultado.nivel]

  // Mostrar retroalimentación
  const retroDiv = document.getElementById("resultado-retroalimentacion")
  retroDiv.innerHTML = resultado.retroalimentacion.replace(/\n/g, "<br>")

  // Mostrar respuestas detalladas
  const respuestasDiv = document.getElementById("resultado-respuestas")
  respuestasDiv.innerHTML = resultado.respuestas_detalladas
    .map(
      (r) => `
    <div class="respuesta-item ${r.es_correcta ? "correcta" : "incorrecta"}">
      <div class="respuesta-pregunta">${r.pregunta}</div>
      <div class="respuesta-feedback">
        <span>${r.es_correcta ? "✓ Correcto" : "✗ Incorrecto"}</span>
        ${!r.es_correcta ? `<span class="respuesta-correcta">Respuesta correcta: ${preguntasTest[r.id - 1].opciones[r.respuesta_correcta]}</span>` : ""}
      </div>
    </div>
  `,
    )
    .join("")
}

function reiniciarTest() {
  document.getElementById("test-resultados").classList.remove("active")
  document.getElementById("test-inicio").classList.add("active")

  document.getElementById("test-nombre").value = ""
  document.getElementById("test-email").value = ""

  testActual = {
    nombre: "",
    email: "",
    preguntaActual: 0,
    respuestas: {},
    comenzo: false,
  }
}

function compartirResultado() {
  const nivel = document.querySelector(".nivel-badge").textContent
  const porcentaje = document.getElementById("resultado-porcentaje").textContent
  const texto = `¡He completado el Test de Conducción de Drive Safe! Obtuve ${porcentaje} y alcancé nivel ${nivel}. ¿Te animas a intentarlo?`

  if (navigator.share) {
    navigator.share({
      title: "Drive Safe - Test de Conducción",
      text: texto,
      url: window.location.href,
    })
  } else {
    alert(texto)
  }
}
