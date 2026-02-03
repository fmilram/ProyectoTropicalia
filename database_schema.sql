CREATE DATABASE IF NOT EXISTS tropicalia
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE tropicalia;


CREATE TABLE viajes (
    id_viaje INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    destacado BOOLEAN DEFAULT FALSE,
    tipo_viaje ENUM(
        'Perú',
        'México',
        'Guatemala',
        'Colombia',
        'Bolivia',
        'Chile'
    ) NOT NULL,
    plazas INT NOT NULL,
    imagen VARCHAR(255) NOT NULL
);


CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','usuario') DEFAULT 'usuario',
    favorito BOOLEAN DEFAULT FALSE,
    viaje_favorito_id INT,
    CONSTRAINT fk_viaje_favorito
        FOREIGN KEY (viaje_favorito_id)
        REFERENCES viajes(id_viaje)
        ON DELETE SET NULL
);

CREATE TABLE favoritos (
    id_favorito INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_viaje INT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_viaje) REFERENCES viajes(id_viaje) ON DELETE CASCADE,
    UNIQUE KEY (id_usuario, id_viaje)
);

INSERT INTO usuarios (nombre, apellidos, email, password, rol)
VALUES
('Admin', 'Sistema', 'admin@tropicalia.com', 'admin', 'admin'),
('Juan', 'Pérez López', 'usuario@tropicalia.com', 'usuario', 'usuario');


INSERT INTO viajes 
(titulo, descripcion, fecha_inicio, fecha_fin, precio, destacado, tipo_viaje, plazas, imagen)
VALUES

-- PERÚ
('Machu Picchu', 'Explora la ciudad sagrada del Imperio Inca.', '2026-03-10', '2026-03-20', 1899.99, TRUE, 'Perú', 20, 'img/machu_picchu.jpg'),
('Cusco y Valle Sagrado', 'Descubre la capital histórica del Imperio Inca.', '2026-05-05', '2026-05-15', 1599.99, FALSE, 'Perú', 25, 'img/cusco.jpg'),

-- MÉXICO
('Chichén Itzá', 'Viaje al corazón de la civilización maya.', '2026-04-01', '2026-04-10', 1799.99, TRUE, 'México', 30, 'img/chichen_itza.jpg'),
('Tulum Maya', 'Ruinas mayas frente al mar Caribe.', '2026-06-10', '2026-06-20', 1499.99, FALSE, 'México', 28, 'img/tulum.jpg'),

-- GUATEMALA
('Tikal', 'Explora una de las ciudades mayas más importantes.', '2026-03-15', '2026-03-25', 1699.99, TRUE, 'Guatemala', 22, 'img/tikal.jpg'),
('Antigua Guatemala', 'Historia colonial y legado maya.', '2026-07-01', '2026-07-10', 1399.99, FALSE, 'Guatemala', 20, 'img/antigua.jpg'),

-- COLOMBIA
('Ciudad Perdida', 'La joya arqueológica de la Sierra Nevada.', '2026-04-20', '2026-04-30', 1599.99, TRUE, 'Colombia', 18, 'img/ciudad_perdida.jpg'),
('Cartagena Histórica', 'Historia colonial y cultura caribeña.', '2026-08-05', '2026-08-15', 1299.99, FALSE, 'Colombia', 25, 'img/cartagena.jpg'),

-- BOLIVIA
('Tiwanaku', 'Centro del antiguo imperio preincaico.', '2026-05-10', '2026-05-20', 1699.99, TRUE, 'Bolivia', 20, 'img/tiwanaku.jpg'),
('Lago Titicaca', 'Cuna de las leyendas incas.', '2026-09-01', '2026-09-10', 1499.99, FALSE, 'Bolivia', 24, 'img/titicaca.jpg'),

-- CHILE
('Isla de Pascua', 'Misterio de los moáis y cultura ancestral.', '2026-06-15', '2026-06-25', 1999.99, TRUE, 'Chile', 15, 'img/isla_pascua.jpg'),
('Valle del Elqui', 'Historia, astronomía y cultura ancestral.', '2026-10-05', '2026-10-15', 1399.99, FALSE, 'Chile', 20, 'img/elqui.jpg');
