-- Nueva tabla para guardar resultados del test de conducción
USE cultura_vial;

-- Tabla para guardar respuestas y resultados del test de conducción
CREATE TABLE IF NOT EXISTS test_conduccion_resultados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    nombre_usuario VARCHAR(100) NOT NULL,
    email_usuario VARCHAR(100),
    respuestas JSON NOT NULL,
    puntaje INT NOT NULL,
    nivel VARCHAR(50) NOT NULL,
    retroalimentacion LONGTEXT,
    fecha_test TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_nivel (nivel),
    INDEX idx_fecha (fecha_test),
    INDEX idx_puntaje (puntaje DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
