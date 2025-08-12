-- Script SQL completo para el sistema de bienes raíces
-- Base de datos: bienesraices

-- Eliminar base de datos si existe y crearla nuevamente
DROP DATABASE IF EXISTS bienesraices;
CREATE DATABASE bienesraices CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bienesraices;

-- Tabla de administradores
CREATE TABLE usuarios_admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de categorías de propiedades
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    icono VARCHAR(50)
);

-- Tabla de propiedades mejorada
CREATE TABLE propiedades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(12,2) NOT NULL,
    habitaciones INT NOT NULL,
    banos INT NOT NULL,
    estacionamientos INT DEFAULT 0,
    metros INT NOT NULL,
    direccion VARCHAR(255),
    ciudad VARCHAR(100),
    estado VARCHAR(50),
    codigo_postal VARCHAR(10),
    tipo ENUM('casa', 'departamento', 'terreno', 'oficina', 'local') DEFAULT 'casa',
    operacion ENUM('venta', 'renta') DEFAULT 'venta',
    categoria_id INT,
    imagen VARCHAR(255),
    galeria JSON,
    caracteristicas JSON,
    latitud DECIMAL(10, 8),
    longitud DECIMAL(11, 8),
    destacada BOOLEAN DEFAULT FALSE,
    activa BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
);

-- Tabla de contactos mejorada
CREATE TABLE contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    mensaje TEXT NOT NULL,
    propiedad_id INT NULL,
    tipo_consulta ENUM('general', 'propiedad', 'venta', 'renta') DEFAULT 'general',
    estado ENUM('pendiente', 'contactado', 'cerrado') DEFAULT 'pendiente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (propiedad_id) REFERENCES propiedades(id) ON DELETE SET NULL
);

-- Tabla de favoritos
CREATE TABLE favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(128) NOT NULL,
    propiedad_id INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (propiedad_id) REFERENCES propiedades(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (session_id, propiedad_id)
);

-- Insertar usuario administrador por defecto (password: admin123)
INSERT INTO usuarios_admin (usuario, password, email, nombre) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@bienesraices.com', 'Administrador');

-- Insertar categorías
INSERT INTO categorias (nombre, descripcion, icono) VALUES 
('Residencial', 'Casas y departamentos para vivir', 'home'),
('Comercial', 'Oficinas y locales comerciales', 'building'),
('Terrenos', 'Terrenos y lotes', 'map'),
('Lujo', 'Propiedades de lujo y exclusivas', 'star'),
('Inversión', 'Propiedades para invertir', 'trending-up');

-- Insertar propiedades de ejemplo
INSERT INTO propiedades (titulo, descripcion, precio, habitaciones, banos, estacionamientos, metros, direccion, ciudad, estado, codigo_postal, tipo, operacion, categoria_id, imagen, galeria, caracteristicas, destacada, activa) VALUES 

('Casa Moderna en Polanco', 'Hermosa casa moderna con acabados de lujo, cocina integral, jardín privado y ubicación privilegiada en Polanco.', 8500000.00, 4, 3, 2, 250, 'Av. Presidente Masaryk 123', 'Ciudad de México', 'CDMX', '11560', 'casa', 'venta', 4, 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800', '["https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800", "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800", "https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=800"]', '{"alberca": true, "jardin": true, "seguridad": true, "gym": false, "terraza": true}', TRUE, TRUE),

('Departamento Ejecutivo Santa Fe', 'Moderno departamento ejecutivo con vista panorámica, amenidades completas y excelente ubicación para profesionistas.', 4200000.00, 2, 2, 1, 120, 'Av. Santa Fe 482', 'Ciudad de México', 'CDMX', '01219', 'departamento', 'venta', 1, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800', '["https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800", "https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800"]', '{"alberca": true, "jardin": false, "seguridad": true, "gym": true, "terraza": true}', TRUE, TRUE),

('Terreno Comercial Interlomas', 'Excelente terreno comercial en zona de alto crecimiento, ideal para desarrollo habitacional o comercial.', 12000000.00, 0, 0, 0, 2000, 'Blvd. Interlomas 50', 'Huixquilucan', 'Estado de México', '52787', 'terreno', 'venta', 3, 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800', '["https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800"]', '{"uso_comercial": true, "servicios": true, "acceso_carretera": true}', TRUE, TRUE),

('Casa Colonial Centro Histórico', 'Hermosa casona colonial completamente restaurada, conservando elementos arquitectónicos originales.', 6800000.00, 5, 4, 0, 380, 'Calle Moneda 45', 'Ciudad de México', 'CDMX', '06060', 'casa', 'venta', 4, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800', '["https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800", "https://images.unsplash.com/photo-1600566752355-35792bedcfea?w=800"]', '{"valor_historico": true, "jardin": true, "seguridad": false, "terraza": true}', FALSE, TRUE),

('Oficina Corporativa World Trade Center', 'Moderna oficina en el corazón financiero de la ciudad, completamente equipada y lista para usar.', 3500000.00, 0, 2, 2, 180, 'Montecito 38', 'Ciudad de México', 'CDMX', '03810', 'oficina', 'venta', 2, 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=800', '["https://images.unsplash.com/photo-1497366216548-37526070297c?w=800"]', '{"aire_acondicionado": true, "internet": true, "seguridad": true, "elevador": true}', FALSE, TRUE),

('Casa Familiar Coyoacán', 'Acogedora casa familiar en una de las colonias más tradicionales de la ciudad, perfecta para familias.', 4800000.00, 3, 2, 1, 180, 'Av. Francisco Sosa 123', 'Ciudad de México', 'CDMX', '04000', 'casa', 'venta', 1, 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?w=800', '["https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?w=800"]', '{"alberca": false, "jardin": true, "seguridad": false, "terraza": false}', FALSE, TRUE),

('Departamento en Renta Roma Norte', 'Departamento amueblado en la trendy Roma Norte, perfecto para jóvenes profesionistas.', 25000.00, 2, 1, 0, 85, 'Calle Orizaba 45', 'Ciudad de México', 'CDMX', '06700', 'departamento', 'renta', 1, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800', '["https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800"]', '{"amueblado": true, "internet": true, "cerca_metro": true}', FALSE, TRUE),

('Local Comercial Zona Rosa', 'Excelente local comercial en planta baja, ideal para restaurante, tienda o negocio.', 45000.00, 0, 2, 0, 150, 'Paseo de la Reforma 350', 'Ciudad de México', 'CDMX', '06600', 'local', 'renta', 2, 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800', '["https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800"]', '{"planta_baja": true, "estacionamiento": false, "alto_flujo": true}', FALSE, TRUE);

-- Insertar algunos contactos de ejemplo
INSERT INTO contactos (nombre, email, telefono, mensaje, propiedad_id, tipo_consulta, estado) VALUES 
('María González', 'maria@email.com', '5555-1234', 'Me interesa conocer más detalles sobre esta propiedad', 1, 'propiedad', 'pendiente'),
('Carlos Rodríguez', 'carlos@email.com', '5555-5678', 'Quisiera agendar una cita para ver la casa', 2, 'propiedad', 'contactado'),
('Ana Martínez', 'ana@email.com', NULL, '¿Tienen propiedades en renta en la zona sur?', NULL, 'general', 'pendiente');
