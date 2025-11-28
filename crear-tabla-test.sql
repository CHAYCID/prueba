-- Crear tabla para guardar resultados del test de conducción
CREATE TABLE IF NOT EXISTS test_conduccion_resultados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(255) NOT NULL,
    email_usuario VARCHAR(255),
    respuestas LONGTEXT NOT NULL,
    puntaje INT NOT NULL,
    nivel VARCHAR(50) NOT NULL,
    retroalimentacion LONGTEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
