-- =============================================================================
-- Ejemplo de tabla para el tutorial /posts/{id}
-- =============================================================================
-- 1) Crea la base: CREATE DATABASE mvc_app CHARACTER SET utf8mb4;
-- 2) Usa el mismo nombre en DB_DATABASE dentro de .env
-- 3) Ejecuta este script: mysql -u usuario -p mvc_app < database/schema.sql
-- =============================================================================

CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    body TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO posts (id, title, body) VALUES
(1, 'Bienvenido', 'Esta fila es de ejemplo. Añade más desde tu aplicación.')
ON DUPLICATE KEY UPDATE title = VALUES(title);
