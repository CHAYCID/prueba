<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
    exit;
}

$respuestas = $data['respuestas'] ?? [];
$nombre_usuario = filter_var($data['nombre_usuario'] ?? 'Anónimo', FILTER_SANITIZE_STRING);
$email_usuario = filter_var($data['email_usuario'] ?? '', FILTER_SANITIZE_EMAIL);

// Definir preguntas del test con respuestas correctas
$preguntas = [
    ['id' => 1, 'pregunta' => '¿Qué distancia de seguridad debes mantener con el vehículo de adelante?', 'correcta' => 0, 'opciones' => ['3 segundos de distancia', '1 metro', '5 metros', 'La menor posible']],
    ['id' => 2, 'pregunta' => '¿Qué significa una señal de ALTO (🛑)?', 'correcta' => 0, 'opciones' => ['Detenerse completamente', 'Ceder el paso', 'Precaución', 'Zona de escuela']],
    ['id' => 3, 'pregunta' => '¿Cuándo debes usar el cinturón de seguridad?', 'correcta' => 2, 'opciones' => ['Solo en autopista', 'Solo el conductor', 'Siempre, conductor y pasajeros', 'Solo en viajes largos']],
    ['id' => 4, 'pregunta' => '¿Cuál es el límite de velocidad en zonas urbanas normalmente?', 'correcta' => 1, 'opciones' => ['80 km/h', '50-60 km/h', '100 km/h', '40 km/h']],
    ['id' => 5, 'pregunta' => '¿Es seguro conducir después de consumir alcohol?', 'correcta' => 1, 'opciones' => ['Sí, si es poco', 'No, nunca', 'Solo una bebida', 'Si comes algo']],
    ['id' => 6, 'pregunta' => '¿Qué significan líneas blancas continuas en el carril?', 'correcta' => 2, 'opciones' => ['Puedes cambiar de carril libremente', 'Solo para estacionar', 'No se puede cambiar de carril', 'Zona de escuela']],
    ['id' => 7, 'pregunta' => '¿Con qué frecuencia debes revisar tus espejos?', 'correcta' => 0, 'opciones' => ['Constantemente cada 5-10 segundos', 'Solo al cambiar de carril', 'Una vez por hora', 'Al llegar a destino']],
    ['id' => 8, 'pregunta' => '¿Cuál es la conducta más peligrosa al volante?', 'correcta' => 3, 'opciones' => ['Respetar límites', 'Mantener distancia', 'Usar cinturón', 'Usar celular y conducir']],
    ['id' => 9, 'pregunta' => '¿Qué es la fatiga al volante?', 'correcta' => 1, 'opciones' => ['Estrés emocional', 'Adormecimiento y falta de concentración', 'Ansiedad', 'Miedo a conducir']],
    ['id' => 10, 'pregunta' => '¿Cómo debes actuar ante un accidente de tránsito?', 'correcta' => 2, 'opciones' => ['Irte del lugar', 'Esperar a que se vaya', 'Llamar a emergencias, documentar y ayudar', 'Discutir con el otro conductor']]
];

// Calcular puntaje
$aciertos = 0;
$respuestas_evaluadas = [];

foreach ($respuestas as $id => $respuesta_usuario) {
    $id_pregunta = intval($id);
    if ($id_pregunta >= 1 && $id_pregunta <= count($preguntas)) {
        $pregunta = $preguntas[$id_pregunta - 1];
        
        if (isset($respuesta_usuario['seleccionada']) && is_numeric($respuesta_usuario['seleccionada'])) {
            $respuesta_seleccionada = intval($respuesta_usuario['seleccionada']);
            $es_correcta = ($respuesta_seleccionada === $pregunta['correcta']);
            
            if ($es_correcta) {
                $aciertos++;
            }
            
            $respuestas_evaluadas[] = [
                'id' => $id_pregunta,
                'respuesta_usuario' => $respuesta_seleccionada,
                'respuesta_correcta' => $pregunta['correcta'],
                'es_correcta' => $es_correcta,
                'pregunta' => $pregunta['pregunta'],
                'opcion_usuario' => $pregunta['opciones'][$respuesta_seleccionada] ?? 'No respondida'
            ];
        }
    }
}

$puntaje_total = 10;
$porcentaje = ($aciertos / $puntaje_total) * 100;

// Determinar nivel
if ($porcentaje >= 80) {
    $nivel = 'Experto';
    $color_nivel = '#10b981';
} elseif ($porcentaje >= 60) {
    $nivel = 'Intermedio';
    $color_nivel = '#f59e0b';
} else {
    $nivel = 'Principiante';
    $color_nivel = '#ef4444';
}

$retroalimentacion = generarRetroalimentacionLocal($aciertos, $puntaje_total, $nivel, $respuestas_evaluadas);

try {
    $pdo = conectarDB();
    
    // Crear tabla si no existe
    $crearTabla = "CREATE TABLE IF NOT EXISTS test_conduccion_resultados (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre_usuario VARCHAR(255) NOT NULL,
        email_usuario VARCHAR(255),
        respuestas LONGTEXT NOT NULL,
        puntaje INT NOT NULL,
        nivel VARCHAR(50) NOT NULL,
        retroalimentacion LONGTEXT,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($crearTabla);
    
    // Guardar resultado
    $stmt = $pdo->prepare("
        INSERT INTO test_conduccion_resultados 
        (nombre_usuario, email_usuario, respuestas, puntaje, nivel, retroalimentacion) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $nombre_usuario,
        $email_usuario,
        json_encode($respuestas_evaluadas),
        $aciertos,
        $nivel,
        $retroalimentacion
    ]);
    
    error_log("Test guardado exitosamente para: " . $nombre_usuario);
} catch (Exception $e) {
    error_log("Error al guardar test: " . $e->getMessage());
    // No interrumpir - continuar mostrando resultados aunque falle la BD
}

$respuesta = [
    'success' => true,
    'aciertos' => $aciertos,
    'total' => $puntaje_total,
    'porcentaje' => round($porcentaje, 1),
    'nivel' => $nivel,
    'color_nivel' => $color_nivel,
    'retroalimentacion' => $retroalimentacion,
    'respuestas_detalladas' => array_map(function($r) use ($preguntas) {
        return [
            'id' => $r['id'],
            'pregunta' => $r['pregunta'],
            'es_correcta' => $r['es_correcta'],
            'respuesta_usuario' => $r['opcion_usuario'],
            'respuesta_correcta' => $preguntas[$r['id'] - 1]['opciones'][$r['respuesta_correcta']] ?? '',
            'explicacion' => $r['es_correcta'] ? 'Respuesta correcta' : 'Respuesta incorrecta'
        ];
    }, $respuestas_evaluadas)
];

echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);
exit;

function generarRetroalimentacionLocal($aciertos, $total, $nivel, $respuestas) {
    $errores = array_filter($respuestas, function($r) { return !$r['es_correcta']; });
    $retroalimentacion = "";
    
    if ($nivel === 'Experto') {
        $retroalimentacion = "<strong>¡Felicitaciones!</strong><br><br>";
        $retroalimentacion .= "Obtuviste <strong>$aciertos de $total puntos</strong> - Nivel: <strong style='color: #10b981;'>Experto</strong><br><br>";
        $retroalimentacion .= "Demuestras tener un excelente conocimiento sobre seguridad vial y normas de tránsito. Tu comprensión de los principios de conducción defensiva es sólida.<br><br>";
        $retroalimentacion .= "<strong>Recomendaciones para mantener tu excelencia:</strong><br>";
        $retroalimentacion .= "• Continúa practicando conducción defensiva<br>";
        $retroalimentacion .= "• Actualízate con cambios en las regulaciones de tránsito<br>";
        $retroalimentacion .= "• Sé un modelo a seguir para otros conductores<br>";
        $retroalimentacion .= "• Ayuda a otros a mejorar sus conocimientos<br>";
    } elseif ($nivel === 'Intermedio') {
        $retroalimentacion = "<strong>Buen trabajo</strong><br><br>";
        $retroalimentacion .= "Obtuviste <strong>$aciertos de $total puntos</strong> - Nivel: <strong style='color: #f59e0b;'>Intermedio</strong><br><br>";
        $retroalimentacion .= "Tienes un conocimiento intermedio. Con más estudio y práctica, puedes alcanzar el nivel de experto.<br><br>";
        $retroalimentacion .= "<strong>Áreas a mejorar:</strong><br>";
        foreach (array_slice($errores, 0, 3) as $error) {
            $retroalimentacion .= "• " . htmlspecialchars($error['pregunta']) . "<br>";
        }
        $retroalimentacion .= "<br><strong>Próximos pasos:</strong><br>";
        $retroalimentacion .= "• Revisa los temas donde fallaste<br>";
        $retroalimentacion .= "• Estudia más sobre conducción defensiva<br>";
        $retroalimentacion .= "• Intenta el test nuevamente<br>";
    } else {
        $retroalimentacion = "<strong>Necesitas reforzar tus conocimientos</strong><br><br>";
        $retroalimentacion .= "Obtuviste <strong>$aciertos de $total puntos</strong> - Nivel: <strong style='color: #ef4444;'>Principiante</strong><br><br>";
        $retroalimentacion .= "No te desanimes, con dedicación y estudio puedes mejorar significativamente tu conocimiento sobre seguridad vial.<br><br>";
        $retroalimentacion .= "<strong>Temas clave a estudiar:</strong><br>";
        $retroalimentacion .= "• Distancias de seguridad y regla de los 3 segundos<br>";
        $retroalimentacion .= "• Significado de señales de tránsito<br>";
        $retroalimentacion .= "• Normas de cinturón de seguridad<br>";
        $retroalimentacion .= "• Límites de velocidad en diferentes zonas<br>";
        $retroalimentacion .= "• Conducción bajo influencia de alcohol<br>";
        $retroalimentacion .= "<br><strong>Plan de acción:</strong><br>";
        $retroalimentacion .= "• Lee el material de estudio cuidadosamente<br>";
        $retroalimentacion .= "• Practica en diferentes condiciones<br>";
        $retroalimentacion .= "• Intenta el test nuevamente después de estudiar<br>";
    }
    
    return $retroalimentacion;
}
?>
