SET NAMES utf8mb4;
DROP DATABASE IF EXISTS biblioapp;
CREATE DATABASE biblioapp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioapp;

CREATE TABLE Roles (
    id_rol INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(30) NOT NULL,
    PRIMARY KEY (id_rol),
    UNIQUE (nombre)
);

CREATE TABLE Usuarios (
    id_usuario INT NOT NULL AUTO_INCREMENT,
    id_rol INT NOT NULL,
    nombre VARCHAR(120) NOT NULL CHECK (CHAR_LENGTH(TRIM(nombre)) > 0),
    correo_institucional VARCHAR(120) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1 CHECK (activo IN (0,1)),
    PRIMARY KEY (id_usuario),
    UNIQUE (correo_institucional),
    FOREIGN KEY (id_rol) REFERENCES Roles(id_rol) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE Admins (
    id_admin INT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    PRIMARY KEY (id_admin),
    UNIQUE (id_usuario),
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE Lectores (
    id_lector INT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    PRIMARY KEY (id_lector),
    UNIQUE (id_usuario),
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE Alumnos (
    id_lector INT NOT NULL,
    carrera VARCHAR(80) NOT NULL,
    semestre INT NOT NULL,
    PRIMARY KEY (id_lector),
    FOREIGN KEY (id_lector) REFERENCES Lectores(id_lector) ON DELETE RESTRICT ON UPDATE CASCADE,
    CHECK (semestre BETWEEN 1 AND 12)
);

CREATE TABLE Docentes (
    id_lector INT NOT NULL,
    departamento VARCHAR(80) NOT NULL,
    PRIMARY KEY (id_lector),
    FOREIGN KEY (id_lector) REFERENCES Lectores(id_lector) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE Editoriales (
    id_editorial INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_editorial),
    UNIQUE (nombre)
);

CREATE TABLE Categorias (
    id_categoria INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(80) NOT NULL,
    PRIMARY KEY (id_categoria),
    UNIQUE (nombre)
);

CREATE TABLE Autores (
    id_autor INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL CHECK (CHAR_LENGTH(TRIM(nombre)) > 0),
    PRIMARY KEY (id_autor)
);

CREATE TABLE Libros (
    id_libro INT NOT NULL AUTO_INCREMENT,
    id_editorial INT NOT NULL,
    id_categoria INT NOT NULL,
    titulo VARCHAR(200) NOT NULL CHECK (CHAR_LENGTH(TRIM(titulo)) > 0),
    isbn VARCHAR(17),
    publicacion SMALLINT UNSIGNED NULL,
    edicion VARCHAR(30),
    activo TINYINT(1) NOT NULL DEFAULT 1 CHECK (activo IN (0,1)),
    PRIMARY KEY (id_libro),
    UNIQUE (isbn),
    FOREIGN KEY (id_editorial) REFERENCES Editoriales(id_editorial) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_categoria) REFERENCES Categorias(id_categoria) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE Libro_Autor (
    id_libro INT NOT NULL,
    id_autor INT NOT NULL,
    PRIMARY KEY (id_libro, id_autor),
    FOREIGN KEY (id_libro) REFERENCES Libros(id_libro) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_autor) REFERENCES Autores(id_autor) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE Ubicaciones (
    id_ubicacion INT NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(20) NOT NULL,
    descripcion VARCHAR(150),
    PRIMARY KEY (id_ubicacion),
    UNIQUE (codigo)
);

CREATE TABLE Ejemplares (
    id_ejemplar INT NOT NULL AUTO_INCREMENT,
    id_libro INT NOT NULL,
    id_ubicacion INT NOT NULL,
    cod_inventario VARCHAR(30) NOT NULL CHECK (CHAR_LENGTH(TRIM(cod_inventario)) > 0),
    estado ENUM('habilitado', 'mantenimiento', 'baja') NOT NULL DEFAULT 'habilitado',
    PRIMARY KEY (id_ejemplar),
    UNIQUE (cod_inventario),
    FOREIGN KEY (id_libro) REFERENCES Libros(id_libro) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_ubicacion) REFERENCES Ubicaciones(id_ubicacion) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE Prestamos (
    id_prestamo INT NOT NULL AUTO_INCREMENT,
    id_lector INT NOT NULL,
    id_admin INT NOT NULL,
    fecha_prestamo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_prestamo),
    FOREIGN KEY (id_lector) REFERENCES Lectores(id_lector) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_admin) REFERENCES Admins(id_admin) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE Detalle_Prestamo (
    id_detalle INT NOT NULL AUTO_INCREMENT,
    id_prestamo INT NOT NULL,
    id_ejemplar INT NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    fecha_devolucion DATETIME,
    id_admin_devolucion INT,
    observaciones TEXT,
    PRIMARY KEY (id_detalle),
    FOREIGN KEY (id_prestamo) REFERENCES Prestamos(id_prestamo) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_ejemplar) REFERENCES Ejemplares(id_ejemplar) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_admin_devolucion) REFERENCES Admins(id_admin),
    CHECK ((fecha_devolucion IS NULL AND id_admin_devolucion IS NULL) OR (fecha_devolucion IS NOT NULL AND id_admin_devolucion IS NOT NULL))
);

CREATE TABLE Bitacora_Usuarios (
    id_bitacora INT NOT NULL AUTO_INCREMENT,
    tabla_afectada VARCHAR(50) NOT NULL,
    operacion VARCHAR(20) NOT NULL,
    id_registro INT NOT NULL,
    usuario_bd VARCHAR(100) NOT NULL,
    fecha_evento DATETIME NOT NULL,
    valor_anterior TEXT,
    valor_nuevo TEXT,
    PRIMARY KEY (id_bitacora)
);