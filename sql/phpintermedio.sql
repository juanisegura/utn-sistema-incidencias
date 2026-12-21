-- Mesa de ayuda · Laboratorio de Informática
-- Estructura y datos de prueba. Se puede importar más de una vez: borra y vuelve a crear las tablas.
--
-- Usuarios de prueba:
--   admin       / admin123     (administrador)
--   lfernandez  / alumna2026   (cliente)
--   mgomez      / docente2026  (cliente)

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS phpintermedio
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE phpintermedio;

DROP TABLE IF EXISTS incidencias;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS categorias;

CREATE TABLE categorias (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(50) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categorias_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE usuarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(80) NOT NULL,
  usuario VARCHAR(30) NOT NULL,
  clave_hash VARCHAR(255) NOT NULL,
  rol ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  creado_en DATETIME NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_usuario (usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE incidencias (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  categoria_id INT UNSIGNED NOT NULL,
  titulo VARCHAR(120) NOT NULL,
  descripcion TEXT NOT NULL,
  prioridad ENUM('baja','media','alta') NOT NULL,
  estado ENUM('pendiente','en_proceso','resuelta','rechazada') NOT NULL DEFAULT 'pendiente',
  imagen VARCHAR(255) NULL,
  respuesta TEXT NULL,
  creada_en DATETIME NOT NULL,
  finalizada_en DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_incidencias_estado (estado),
  KEY idx_incidencias_creada_en (creada_en),
  CONSTRAINT fk_incidencias_usuario FOREIGN KEY (usuario_id)
    REFERENCES usuarios (id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_incidencias_categoria FOREIGN KEY (categoria_id)
    REFERENCES categorias (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categorias (id, nombre) VALUES
  (1, 'Hardware'),
  (2, 'Red y Wi-Fi'),
  (3, 'Impresoras'),
  (4, 'Software y licencias'),
  (5, 'Cuentas y accesos');

INSERT INTO usuarios (id, nombre, usuario, clave_hash, rol, creado_en) VALUES
  (1, 'Encargado del laboratorio', 'admin',
   '$2y$12$nI/XYpkeo2kwx1mE075kMO/UrRzvKmv5vCJUbJbV9ETZjMP1nfLuK', 'admin', '2026-12-01 08:00:00'),
  (2, 'Lucía Fernández', 'lfernandez',
   '$2y$12$kj6ekB9APoOKt4wQA84gE.UoNow9sGsObLqt/P7BCpdvOkNqjpJ1C', 'cliente', '2026-12-02 10:15:00'),
  (3, 'Martín Gómez', 'mgomez',
   '$2y$12$a7qRpOnSSC31npZl/A5qP.qHils1zs9OyuxroWqRaDmUpmIYYCWvi', 'cliente', '2026-12-02 11:40:00');

INSERT INTO incidencias
  (usuario_id, categoria_id, titulo, descripcion, prioridad, estado, respuesta, creada_en, finalizada_en)
VALUES
  (2, 2, 'El Wi-Fi del aula 3 se corta cada pocos minutos',
   'Desde el lunes la red del aula 3 se cae cada cinco o diez minutos. Les pasa a todos los que estamos en la mitad de atrás del aula, con notebooks y celulares.',
   'media', 'resuelta',
   'Se reemplazó el access point del aula 3, que se estaba reiniciando solo. Si vuelve a pasar, anotá la hora y avisá.',
   '2026-12-09 14:20:00', '2026-12-11 09:05:00'),
  (3, 3, 'La impresora del laboratorio imprime con una franja gris',
   'Todas las hojas salen con una franja gris vertical del lado izquierdo, también en las impresiones de prueba.',
   'baja', 'resuelta',
   'Se cambió el tambor. La franja venía del tambor gastado, no del tóner.',
   '2026-12-10 10:02:00', '2026-12-12 16:30:00'),
  (3, 5, 'No puedo entrar al campus virtual con mi usuario nuevo',
   'Me dieron un usuario nuevo la semana pasada y el campus me dice que la cuenta no existe.',
   'alta', 'rechazada',
   'Las cuentas del campus las administra Secretaría Académica, no el laboratorio. Escribiles con tu número de legajo y te la activan.',
   '2026-12-11 08:45:00', '2026-12-11 12:10:00'),
  (2, 4, 'XAMPP no arranca Apache en la PC 07',
   'Al iniciar Apache aparece que el puerto 80 está en uso y se detiene. En la PC 08 funciona bien.',
   'media', 'en_proceso',
   'Hay otro servicio usando el puerto 80 en esa máquina. Lo reviso el martes en el horario de mantenimiento.',
   '2026-12-15 15:30:00', NULL),
  (3, 1, 'El proyector del aula 3 no toma la entrada HDMI',
   'Con el cable HDMI del aula el proyector muestra "sin señal". Probé con dos notebooks distintas.',
   'alta', 'en_proceso', NULL,
   '2026-12-17 09:10:00', NULL),
  (2, 1, 'La PC 14 no da video',
   'La PC 14 enciende (se escucha el ventilador y prende la luz) pero el monitor queda en negro. Probé cambiando el cable del monitor y sigue igual.',
   'alta', 'pendiente', NULL,
   '2026-12-18 09:12:00', NULL),
  (3, 2, 'Sin internet en las PC 01 a 05',
   'Las cinco primeras máquinas de la fila A no tienen internet. La red local funciona porque se ven entre ellas.',
   'alta', 'pendiente', NULL,
   '2026-12-19 08:05:00', NULL),
  (2, 2, 'La notebook no se conecta a la red del laboratorio',
   'Mi notebook encuentra la red LAB-ALUMNOS pero al poner la clave dice que no se puede conectar. Con el celular entro sin problema.',
   'baja', 'pendiente', NULL,
   '2026-12-19 17:40:00', NULL);
