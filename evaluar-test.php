<?php
header('Content-Type: application/json');

// Recibir datos del test
$data = json_decode(file_get_contents('php://input'), true);

$puntaje = $data['puntaje_total'];
$total = $data['total_preguntas'];
$porcentaje = $data['porcentaje'];

// Definir nivel y retroalimentación basado en el puntaje
$nivel = '';
$feedback = '';
$recomendaciones = [];

if ($porcentaje < 60) {
    $nivel = 'Principiante';
    $feedback = 'Felicidades por completar el test. Parece que aún estás en las etapas iniciales del aprendizaje sobre conducción segura. La buena noticia es que hay mucho espacio para mejorar. Te recomendamos repasar los conceptos básicos de seguridad vial.';
    
    $recomendaciones = [
        'Estudia las normas básicas de tránsito y señales de carretera',
        'Aprende sobre distancias de seguridad y velocidades permitidas',
        'Entiende la importancia del cinturón de seguridad y equipos de seguridad',
        'Practica en condiciones controladas antes de conducir en vías públicas',
        'Toma un curso de conducción defensiva si es posible'
    ];
} elseif ($porcentaje < 80) {
    $nivel = 'Intermedio';
    $feedback = 'Buen trabajo. Tienes un conocimiento sólido sobre seguridad vial y normas de tránsito. Demuestras entender los principios fundamentales de la conducción segura. Sin embargo, hay algunos temas específicos donde puedes mejorar aún más.';
    
    $recomendaciones = [
        'Refuerza tu conocimiento sobre situaciones especiales (lluvia, niebla, noche)',
        'Estudia técnicas de manejo defensivo en profundidad',
        'Aprende más sobre el comportamiento de otros conductores',
        'Practica identificar riesgos potenciales en diferentes escenarios',
        'Mantente actualizado con cambios en las normas de tránsito'
    ];
} else {
    $nivel = 'Experto';
    $feedback = 'Excelente desempeño. Demuestras tener un conocimiento profundo y completo sobre conducción segura y normas de tránsito. Eres consciente de los riesgos y sabes cómo manejarlos. Continúa aplicando este conocimiento para mantener las carreteras seguras.';
    
    $recomendaciones = [
        'Comparte tus conocimientos con conductores nuevos',
        'Mantente actualizado con regulaciones nuevas y cambios en normas',
        'Sigue practicando técnicas de manejo defensivo',
        'Considera contribuir a programas de educación vial',
        'Inspecciona regularmente tu vehículo para mantener óptimas condiciones'
    ];
}

// Respuesta con evaluación
$respuesta = [
    'nivel' => $nivel,
    'puntaje' => $puntaje,
    'total' => $total,
    'porcentaje' => $porcentaje,
    'feedback' => $feedback,
    'recomendaciones' => $recomendaciones,
    'mensaje_cierre' => 'Gracias por usar el Test de Conducción de Drive Safe. Recuerda que la educación vial continua es clave para mantenerse seguro en la carretera.'
];

echo json_encode($respuesta);
?>
