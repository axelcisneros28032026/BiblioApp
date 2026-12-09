# Manual técnico de BiblioApp

## Arquitectura

```mermaid
flowchart LR
 Navegador --> Front[public/index.php: sesión y autorización]
 Front --> Controladores
 Controladores --> Modelos[Modelos PDO: consultas preparadas]
 Modelos --> Conexion[config/conexion.php y .env local]
 Conexion --> MySQL[(MySQL: biblioapp)]
 MySQL --> Vistas[Vistas, rutinas, triggers, bitácora]
 Controladores --> Dompdf[PDF con filtros y paginación]
```

Un controlador frontal protege rutas por rol. Los modelos usan una única conexión PDO con preparaciones nativas. MySQL centraliza disponibilidad, atrasos, validación de préstamos, devoluciones y auditoría. Los PDF consumen vistas a través de Reporte. El manejador general muestra una página comprensible si falla una lectura; los detalles técnicos solo se registran en logs. Los valores de lectores mostrados con innerHTML se escapan antes de interpolar; el resto se renderiza con htmlspecialchars.

## Diccionario de datos

16 tablas InnoDB en utf8mb4. Los identificadores son enteros internos. Todas las restricciones aparecen a continuación, incluidas las acciones referenciales. El ER completo está en README.md.

### Roles

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_rol` | `INT NOT NULL AUTO_INCREMENT` | Rol de la cuenta |
| `nombre` | `VARCHAR(30) NOT NULL` | Nombre del registro |

Restricciones de tabla:

```sql
PRIMARY KEY (id_rol),
UNIQUE (nombre)
```

### Usuarios

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_usuario` | `INT NOT NULL AUTO_INCREMENT` | Cuenta de aplicación |
| `id_rol` | `INT NOT NULL` | Rol de la cuenta |
| `nombre` | `VARCHAR(120) NOT NULL CHECK (CHAR_LENGTH(TRIM(nombre)) > 0)` | Nombre del registro |
| `correo_institucional` | `VARCHAR(120) NOT NULL` | Correo institucional único de acceso |
| `password_hash` | `VARCHAR(255) NOT NULL` | Contraseña con hash bcrypt, nunca texto plano |
| `activo` | `TINYINT(1) NOT NULL DEFAULT 1 CHECK (activo IN (0,1))` | Estado binario activo/inactivo |

Restricciones de tabla:

```sql
PRIMARY KEY (id_usuario),
UNIQUE (correo_institucional),
FOREIGN KEY (id_rol) REFERENCES Roles(id_rol) ON DELETE RESTRICT ON UPDATE CASCADE
```

### Admins

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_admin` | `INT NOT NULL AUTO_INCREMENT` | Administrador que registra |
| `id_usuario` | `INT NOT NULL` | Cuenta de aplicación |

Restricciones de tabla:

```sql
PRIMARY KEY (id_admin),
UNIQUE (id_usuario),
FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario) ON DELETE RESTRICT ON UPDATE CASCADE
```

### Lectores

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_lector` | `INT NOT NULL AUTO_INCREMENT` | Perfil lector |
| `id_usuario` | `INT NOT NULL` | Cuenta de aplicación |

Restricciones de tabla:

```sql
PRIMARY KEY (id_lector),
UNIQUE (id_usuario),
FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario) ON DELETE RESTRICT ON UPDATE CASCADE
```

### Alumnos

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_lector` | `INT NOT NULL` | Perfil lector |
| `carrera` | `VARCHAR(80) NOT NULL` | Carrera del alumno |
| `semestre` | `INT NOT NULL` | Semestre entre 1 y 12 |

Restricciones de tabla:

```sql
PRIMARY KEY (id_lector),
FOREIGN KEY (id_lector) REFERENCES Lectores(id_lector) ON DELETE RESTRICT ON UPDATE CASCADE,
CHECK (semestre BETWEEN 1 AND 12)
```

### Docentes

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_lector` | `INT NOT NULL` | Perfil lector |
| `departamento` | `VARCHAR(80) NOT NULL` | Departamento docente |

Restricciones de tabla:

```sql
PRIMARY KEY (id_lector),
FOREIGN KEY (id_lector) REFERENCES Lectores(id_lector) ON DELETE RESTRICT ON UPDATE CASCADE
```

### Editoriales

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_editorial` | `INT NOT NULL AUTO_INCREMENT` | Editorial del libro |
| `nombre` | `VARCHAR(100) NOT NULL` | Nombre del registro |

Restricciones de tabla:

```sql
PRIMARY KEY (id_editorial),
UNIQUE (nombre)
```

### Categorias

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_categoria` | `INT NOT NULL AUTO_INCREMENT` | Clasificación del libro |
| `nombre` | `VARCHAR(80) NOT NULL` | Nombre del registro |

Restricciones de tabla:

```sql
PRIMARY KEY (id_categoria),
UNIQUE (nombre)
```

### Autores

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_autor` | `INT NOT NULL AUTO_INCREMENT` | Autor de la obra |
| `nombre` | `VARCHAR(120) NOT NULL CHECK (CHAR_LENGTH(TRIM(nombre)) > 0)` | Nombre del registro |

Restricciones de tabla:

```sql
PRIMARY KEY (id_autor)
```

### Libros

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_libro` | `INT NOT NULL AUTO_INCREMENT` | Obra/edición bibliográfica |
| `id_editorial` | `INT NOT NULL` | Editorial del libro |
| `id_categoria` | `INT NOT NULL` | Clasificación del libro |
| `titulo` | `VARCHAR(200) NOT NULL CHECK (CHAR_LENGTH(TRIM(titulo)) > 0)` | Identificador único del registro |
| `isbn` | `VARCHAR(17)` | ISBN único opcional |
| `publicacion` | `SMALLINT UNSIGNED NULL` | Año opcional |
| `edicion` | `VARCHAR(30)` | Edición opcional |
| `activo` | `TINYINT(1) NOT NULL DEFAULT 1 CHECK (activo IN (0,1))` | Estado binario activo/inactivo |

Restricciones de tabla:

```sql
PRIMARY KEY (id_libro),
UNIQUE (isbn),
FOREIGN KEY (id_editorial) REFERENCES Editoriales(id_editorial) ON DELETE RESTRICT ON UPDATE CASCADE,
FOREIGN KEY (id_categoria) REFERENCES Categorias(id_categoria) ON DELETE RESTRICT ON UPDATE CASCADE
```

### Libro_Autor

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_libro` | `INT NOT NULL` | Obra/edición bibliográfica |
| `id_autor` | `INT NOT NULL` | Autor de la obra |

Restricciones de tabla:

```sql
PRIMARY KEY (id_libro, id_autor),
FOREIGN KEY (id_libro) REFERENCES Libros(id_libro) ON DELETE CASCADE ON UPDATE CASCADE,
FOREIGN KEY (id_autor) REFERENCES Autores(id_autor) ON DELETE RESTRICT ON UPDATE CASCADE
```

### Ubicaciones

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_ubicacion` | `INT NOT NULL AUTO_INCREMENT` | Ubicación física |
| `codigo` | `VARCHAR(20) NOT NULL` | Código único de ubicación |
| `descripcion` | `VARCHAR(150)` | Descripción de ubicación |

Restricciones de tabla:

```sql
PRIMARY KEY (id_ubicacion),
UNIQUE (codigo)
```

### Ejemplares

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_ejemplar` | `INT NOT NULL AUTO_INCREMENT` | Copia física |
| `id_libro` | `INT NOT NULL` | Obra/edición bibliográfica |
| `id_ubicacion` | `INT NOT NULL` | Ubicación física |
| `cod_inventario` | `VARCHAR(30) NOT NULL CHECK (CHAR_LENGTH(TRIM(cod_inventario)) > 0)` | Código único de inventario |
| `estado` | `ENUM('habilitado', 'mantenimiento', 'baja') NOT NULL DEFAULT 'habilitado'` | Condición física del ejemplar |

Restricciones de tabla:

```sql
PRIMARY KEY (id_ejemplar),
UNIQUE (cod_inventario),
FOREIGN KEY (id_libro) REFERENCES Libros(id_libro) ON DELETE RESTRICT ON UPDATE CASCADE,
FOREIGN KEY (id_ubicacion) REFERENCES Ubicaciones(id_ubicacion) ON DELETE RESTRICT ON UPDATE CASCADE
```

### Prestamos

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_prestamo` | `INT NOT NULL AUTO_INCREMENT` | Folio de préstamo |
| `id_lector` | `INT NOT NULL` | Perfil lector |
| `id_admin` | `INT NOT NULL` | Administrador que registra |
| `fecha_prestamo` | `DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP` | Instante de registro del folio |

Restricciones de tabla:

```sql
PRIMARY KEY (id_prestamo),
FOREIGN KEY (id_lector) REFERENCES Lectores(id_lector) ON DELETE RESTRICT ON UPDATE CASCADE,
FOREIGN KEY (id_admin) REFERENCES Admins(id_admin) ON DELETE RESTRICT ON UPDATE CASCADE
```

### Detalle_Prestamo

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_detalle` | `INT NOT NULL AUTO_INCREMENT` | Detalle individual del préstamo |
| `id_prestamo` | `INT NOT NULL` | Folio de préstamo |
| `id_ejemplar` | `INT NOT NULL` | Copia física |
| `fecha_vencimiento` | `DATE NOT NULL` | Vencimiento del detalle en días calendario |
| `fecha_devolucion` | `DATETIME` | Instante de devolución o NULL pendiente |
| `id_admin_devolucion` | `INT` | Administrador receptor; nulo mientras está pendiente |
| `observaciones` | `TEXT` | Observaciones opcionales |

Restricciones de tabla:

```sql
PRIMARY KEY (id_detalle),
FOREIGN KEY (id_prestamo) REFERENCES Prestamos(id_prestamo) ON DELETE RESTRICT ON UPDATE CASCADE,
FOREIGN KEY (id_ejemplar) REFERENCES Ejemplares(id_ejemplar) ON DELETE RESTRICT ON UPDATE CASCADE,
FOREIGN KEY (id_admin_devolucion) REFERENCES Admins(id_admin),
CHECK ((fecha_devolucion IS NULL AND id_admin_devolucion IS NULL) OR (fecha_devolucion IS NOT NULL AND id_admin_devolucion IS NOT NULL))
```

### Bitacora_Usuarios

| Campo | Tipo y restricciones de columna | Descripción |
|---|---|---|
| `id_bitacora` | `INT NOT NULL AUTO_INCREMENT` | Identificador del evento |
| `tabla_afectada` | `VARCHAR(50) NOT NULL` | Tabla auditada |
| `operacion` | `VARCHAR(20) NOT NULL` | Operación auditada |
| `id_registro` | `INT NOT NULL` | Cuenta afectada |
| `usuario_bd` | `VARCHAR(100) NOT NULL` | Conexión USER() e id de actor web @actor; SQL si no hay actor |
| `fecha_evento` | `DATETIME NOT NULL` | Fecha/hora del cambio |
| `valor_anterior` | `TEXT` | Datos previos de cuenta |
| `valor_nuevo` | `TEXT` | Datos posteriores de cuenta |

Restricciones de tabla:

```sql
PRIMARY KEY (id_bitacora)
```

## Matriz de permisos

| Acción | Administrador | Alumno | Docente |
|---|---|---|---|
| Iniciar/cerrar sesión, catálogo y consulta de perfil propio | Sí | Sí | Sí |
| Historial personal | — | Sí | Sí |
| Usuarios, catálogos, libros, ejemplares, préstamos/devoluciones e historial general | Sí | No (403) | No (403) |
| Cuatro PDF y filtros | Sí | No (403) | No (403) |

La cuenta MySQL local es `admin` (localhost/127.0.0.1), con rol `biblioapp_rol` activo por defecto. No tiene permisos globales ni ALL PRIVILEGES. Los roles web son diferentes del rol MySQL; los controla la sesión y el controlador frontal. La conexión establece @actor con el id de la sesión, nunca con un dato POST.

| Objeto | Permisos del rol MySQL |
|---|---|
| `biblioapp.Roles` | SELECT |
| `biblioapp.Usuarios` | SELECT, INSERT, UPDATE, DELETE |
| `biblioapp.Admins` | SELECT, INSERT, DELETE |
| `biblioapp.Lectores` | SELECT, INSERT, DELETE |
| `biblioapp.Alumnos` | SELECT, INSERT, DELETE |
| `biblioapp.Docentes` | SELECT, INSERT, DELETE |
| `biblioapp.Libros` | SELECT, INSERT, UPDATE, DELETE |
| `biblioapp.Ejemplares` | SELECT, INSERT, UPDATE, DELETE |
| `biblioapp.Libro_Autor` | SELECT, INSERT, DELETE |
| `biblioapp.Editoriales` | SELECT, INSERT, UPDATE, DELETE |
| `biblioapp.Categorias` | SELECT, INSERT, UPDATE, DELETE |
| `biblioapp.Autores` | SELECT, INSERT, UPDATE, DELETE |
| `biblioapp.Ubicaciones` | SELECT, INSERT, UPDATE, DELETE |
| `biblioapp.Prestamos` | SELECT |
| `biblioapp.Detalle_Prestamo` | SELECT |
| `biblioapp.vw_catalogo_inventario` | SELECT |
| `biblioapp.vw_ejemplares_detalle` | SELECT |
| `biblioapp.vw_detalle_prestamos` | SELECT |
| `biblioapp.vw_prestamos_vencidos` | SELECT |
| `biblioapp.vw_usuarios_completo` | SELECT |
| `FUNCTION biblioapp.fn_dias_atraso` | EXECUTE |
| `PROCEDURE biblioapp.sp_registrar_prestamo` | EXECUTE |
| `PROCEDURE biblioapp.sp_registrar_devolucion` | EXECUTE |

La escritura de Prestamos y Detalle_Prestamo está restringida a procedimientos SQL SECURITY DEFINER (definición predeterminada); la app solo tiene SELECT directo. Los triggers escriben bitácora con permisos de su definidor, sin conceder INSERT de bitácora a la app. Los permisos administrativos del instalador se usan exclusivamente para crear objetos y ejecutar pruebas.

## Lógica en el servidor

| Objeto | Parámetros / evento | Propósito y regla | RF |
|---|---|---|---|
| vw_catalogo_inventario | Vista sin parámetros; filtros en SELECT preparado | Autores concatenados y ejemplares distintos por libro; solo disponibles cuando no tienen pendiente, libro activo y habilitado | RF-06 |
| vw_ejemplares_detalle | Vista; filtros categoría/ubicación/disponibilidad | Inventario y disponibilidad calculada; fuera de servicio incluye libro inactivo | RF-07, REP-03 |
| vw_detalle_prestamos | Vista; filtros fechas/lector/tipo/categoría | Detalle, personas, fechas, estado y atraso calculado | RF-11, REP-01, REP-04 |
| vw_prestamos_vencidos | Vista; filtros mínimo atraso/tipo/categoría | Pendientes vencidos, utiliza fn_dias_atraso | REP-02 |
| vw_usuarios_completo | Vista; filtros de selección de lectores | Perfiles unificados para parámetros de reporte | RF-03/04, REP-01 |
| vw_libros_populares | Vista sin parámetros | Estadística acumulada auxiliar, consultable en MySQL; el PDF por periodo se agrega desde vw_detalle_prestamos | Consulta auxiliar REP-04 |
| fn_dias_atraso | p_fecha DATE | GREATEST(diferencia con CURDATE,0); rechaza NULL con SIGNAL | RF-11, REP-02 |
| sp_registrar_prestamo | p_lector INT, p_admin INT, p_items JSON: array de {id_ejemplar,fecha_vencimiento} | Un encabezado, varios detalles; bloquea cada ejemplar FOR UPDATE, valida mediante triggers y revierte todo ante error | RF-09/10 |
| sp_registrar_devolucion | p_detalle INT, p_admin INT, p_observaciones TEXT, p_estado VARCHAR | Admin activo, detalle pendiente, condición válida; escribe devolución y condición física en una transacción | RF-12/13 |
| trg_validar_lector_activo | BEFORE INSERT Prestamos | Rechaza lector inexistente/inactivo | RF-08/09 |
| trg_validar_disponibilidad | BEFORE INSERT Detalle_Prestamo | Rechaza ocupado, mantenimiento/baja o libro inactivo, independientemente del cliente SQL | RF-10 |
| trg_validar_fecha_vencimiento | BEFORE INSERT Detalle_Prestamo | Rechaza vencimiento nulo/anterior a la fecha del préstamo | RF-09 |
| trg_auditoria_usuario | AFTER UPDATE Usuarios | Registra USER(), @actor, fecha, tabla, registro y valores; rechaza actor web inexistente | RF-03/04 |
| trg_validar_desactivar_libro | BEFORE UPDATE Libros | Rechaza desactivar con ejemplares pendientes | RF-05 |
| trg_validar_cambio_libro_ejemplar | BEFORE UPDATE Ejemplares | Rechaza reasignar libro si el ejemplar tiene historial | RF-07 |
| trg_perfil_admin | BEFORE INSERT Admins | Exige que la cuenta tenga rol Administrador | RF-03 |
| trg_rol_coherente | BEFORE UPDATE Usuarios | Impide cambiar de rol una cuenta que ya tiene perfil | RF-03/04 |

El instalador carga datos históricos recreando temporalmente los triggers de lector activo y fechas; al terminar quedan activos. La semilla conserva fechas relativas coherentes y todos los lectores tienen especialización. CHECK protege títulos/nombres/códigos no vacíos, estado binario y coherencia devolución/administrador.

## Transacciones

1. **Préstamo múltiple, MySQL:** valida administrador y colección; START TRANSACTION; inserta encabezado; por cada elemento bloquea ejemplar, inserta detalle y dispara reglas; COMMIT. EXIT HANDLER ejecuta ROLLBACK/RESIGNAL. Si falla el segundo ejemplar, no queda folio ni primer detalle.
2. **Devolución, MySQL:** valida condición/admin; inicia transacción; bloquea detalle pendiente; actualiza devolución/admin/observaciones; actualiza condición de Ejemplares; COMMIT. Si falla la segunda tabla, se deshace la devolución. 99_pruebas simula precisamente ese fallo.
3. **Usuarios, PDO:** alta inserta Usuarios y Admins o Lectores + Alumnos/Docentes dentro de beginTransaction/commit. El borrado elimina especializaciones y cuenta en una transacción; las FK protegen historial y los errores provocan rollBack.
4. **Libros, PDO:** alta/edición del libro y reemplazo de asociaciones Libro_Autor bajo la misma transacción. Un autor inexistente provoca rollback sin dejar asociaciones parciales.

La bitácora participa en la misma transacción que Usuarios: un rechazo de actor no deja actualización ni evento parcial.

## Instalación

Requisitos: MySQL 8.0.16+ (no MariaDB), PHP 8.1+, Composer, pdo_mysql, mbstring y dom. Dependencias bloqueadas en composer.lock: phpdotenv y dompdf.

1. Extraer el ZIP o clonar el repositorio del equipo. Entrar en bd.
2. `mysql --default-character-set=utf8mb4 -u root -p < instalar.sql`. Repetir para probar idempotencia. **Recrea biblioapp y usuarios de aplicación**: solo hacerlo sobre datos de demostración o tras respaldar.
3. `mysql --default-character-set=utf8mb4 -u root -p --force -t biblioapp < 99_pruebas.sql`. El resultado final debe indicar 0 fallos. Reinstalar después para restablecer datos demo.
4. Entrar en codigo; ejecutar `composer install --no-dev`; copiar .env.example a .env.
5. Configurar DB_HOST (127.0.0.1), DB_PORT (3306), DB_NAME (biblioapp), DB_USER (admin), DB_PASSWORD (admin para el instalador demo; reemplazar junto con el SQL de usuarios para otro entorno). El .env real no se incluye ni se versiona.
6. Ejecutar `php -S 127.0.0.1:8000 -t public`. Abrir http://127.0.0.1:8000. Apache también es válido si su DocumentRoot apunta a codigo/public; no requiere mod_rewrite.
7. Ingresar con los correos del README; contraseña de demostración Venados2024 para los tres roles. Abrir catálogos para mantener autores/ubicaciones; alta libro exige autores; préstamos permite selección múltiple; devoluciones exige condición.

instalar.sql usa SOURCE de rutas relativas, por eso debe ejecutarse desde bd. El orden carga esquema, rutinas, vistas, triggers, permisos y datos: la función debe existir antes de las vistas. Los archivos conservan la numeración requerida por tipo.

Git: el paquete excluye .git, vendor y .env. No se han creado commits ni tags. El equipo debe verificar colaboración real, acceso del docente, publicación de main y etiqueta v1.0-final dentro del plazo. La defensa oral y esos controles remotos no quedan certificados por las pruebas locales.
