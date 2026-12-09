<?php

require_once dirname(__DIR__) . '/models/Reporte.php';
require_once dirname(__DIR__) . '/models/Categoria.php';
require_once dirname(__DIR__) . '/models/Ubicacion.php';

use Dompdf\Dompdf;

class ReporteController
{
    public static function index()
    {
        require dirname(__DIR__) . '/views/admin/reportes/index.php';
    }

    private static function renderizarPdf($html, $nombreArchivo, $orientacion = 'landscape')
    {
        require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', $orientacion);
        $dompdf->render();

        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->getFont('Arial', 'normal');
        $width = $canvas->get_width();
        $height = $canvas->get_height();

        $canvas->page_text(
            $width - 120,
            $height - 28,
            'Página {PAGE_NUM} de {PAGE_COUNT}',
            $font,
            9,
            [0.3, 0.3, 0.3]
        );

        $dompdf->stream($nombreArchivo, ['Attachment' => false]);
        exit;
    }

    public static function inventario()
    {
        $categorias = Categoria::obtenerTodas();
        $ubicaciones = Ubicacion::obtenerTodas();
        $resultado = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (($_POST['accion'] ?? '') == 'pdf') {
                self::generarPdfInventario();
                exit;
            }

            $resultado = Reporte::inventario(
                $_POST['categoria'] ?? '',
                $_POST['ubicacion'] ?? '',
                $_POST['disponibilidad'] ?? 'todos'
            );
        }

        require dirname(__DIR__) . '/views/admin/reportes/reporte_inventario.php';
    }

    public static function generarPdfInventario()
    {
        $categoriaId = $_POST['categoria'] ?? '';
        $ubicacionId = $_POST['ubicacion'] ?? '';
        $disponibilidad = $_POST['disponibilidad'] ?? 'todos';

        $resultado = Reporte::inventario($categoriaId, $ubicacionId, $disponibilidad);

        $categoriaTexto = 'Todas';
        if ($categoriaId !== '') {
            foreach (Categoria::obtenerTodas() as $cat) {
                if ($cat['id_categoria'] == $categoriaId) {
                    $categoriaTexto = $cat['nombre'];
                    break;
                }
            }
        }

        $ubicacionTexto = 'Todas';
        if ($ubicacionId !== '') {
            foreach (Ubicacion::obtenerTodas() as $ubi) {
                if ($ubi['id_ubicacion'] == $ubicacionId) {
                    $ubicacionTexto = $ubi['codigo'];
                    break;
                }
            }
        }

        switch ($disponibilidad) {
            case 'Disponible':
                $disponibilidadTexto = 'Disponibles';
                break;
            case 'Prestado':
                $disponibilidadTexto = 'Prestados';
                break;
            case 'Fuera de servicio':
                $disponibilidadTexto = 'Fuera de servicio';
                break;
            default:
                $disponibilidadTexto = 'Todos';
                break;
        }

        $totalDisponibles = 0;
        $totalPrestados = 0;
        $totalFueraServicio = 0;

        foreach ($resultado as $fila) {
            switch ($fila['disponibilidad']) {
                case 'Disponible':
                    $totalDisponibles++;
                    break;
                case 'Prestado':
                    $totalPrestados++;
                    break;
                default:
                    $totalFueraServicio++;
                    break;
            }
        }

        $html = '
        <style>
            body{ font-family:Arial, sans-serif; font-size:11px; }
            h1,h2{ text-align:center; }
            table{ width:100%; border-collapse:collapse; margin-top:15px; }
            th{ background:#bf0000; color:white; text-align:left; }
            th,td{ border:1px solid #000; padding:5px; }
            .info{ margin-bottom:15px; }
            .resumen{ margin-top:18px; border-top:1px solid #000; padding-top:10px; }
        </style>

        <h1>BiblioApp</h1>
        <h2>REP-03 Inventario de Ejemplares</h2>

        <div class="info">
            <strong>Fecha y hora de generación:</strong> ' . date('d/m/Y H:i:s') . '<br>
            <strong>Categoría:</strong> ' . htmlspecialchars($categoriaTexto) . '<br>
            <strong>Ubicación:</strong> ' . htmlspecialchars($ubicacionTexto) . '<br>
            <strong>Disponibilidad:</strong> ' . htmlspecialchars($disponibilidadTexto) . '
        </div>';

        if (empty($resultado)) {
            $html .= '<p>No se encontraron registros para los filtros seleccionados.</p>';
        } else {
            $html .= '
            <table>
                <tr>
                    <th>Código</th>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Ubicación</th>
                    <th>Condición operativa</th>
                    <th>Disponibilidad</th>
                </tr>';

            foreach ($resultado as $fila) {
                $html .= '
                <tr>
                    <td>' . htmlspecialchars($fila['cod_inventario']) . '</td>
                    <td>' . htmlspecialchars($fila['titulo']) . '</td>
                    <td>' . htmlspecialchars($fila['categoria']) . '</td>
                    <td>' . htmlspecialchars($fila['ubicacion']) . '</td>
                    <td>' . htmlspecialchars($fila['estado']) . '</td>
                    <td>' . htmlspecialchars($fila['disponibilidad']) . '</td>
                </tr>';
            }

            $html .= '
            </table>
            <div class="resumen">
                <p>Total de ejemplares: <strong>' . count($resultado) . '</strong></p>
                <p>Disponibles: <strong>' . $totalDisponibles . '</strong></p>
                <p>Prestados: <strong>' . $totalPrestados . '</strong></p>
                <p>Fuera de servicio: <strong>' . $totalFueraServicio . '</strong></p>
            </div>';
        }

        self::renderizarPdf($html, 'REP-03_Inventario_' . date('Ymd_His') . '.pdf', 'landscape');
    }

    public static function prestamos()
    {
        $lectores = Reporte::obtenerLectores();
        $resultado = [];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fechaInicial = $_POST['fecha_inicial'] ?? '';
            $fechaFinal = $_POST['fecha_final'] ?? '';
            $tipoLector = $_POST['tipo_lector'] ?? 'todos';
            $idLector = !empty($_POST['id_lector']) ? (int) $_POST['id_lector'] : null;

            if ($fechaInicial === '' || $fechaFinal === '') {
                $error = 'Las fechas inicial y final son obligatorias.';
            } elseif ($fechaInicial > $fechaFinal) {
                $error = 'La fecha inicial no puede ser posterior a la final.';
            } else {
                if (($_POST['accion'] ?? '') == 'pdf') {
                    self::generarPdfPrestamos($lectores);
                    exit;
                }

                $resultado = Reporte::prestamosRealizados($fechaInicial, $fechaFinal, $tipoLector, $idLector);
            }
        }

        require dirname(__DIR__) . '/views/admin/reportes/reporte_prestamos.php';
    }

    public static function generarPdfPrestamos($lectores = [])
    {
        if (empty($lectores)) {
            $lectores = Reporte::obtenerLectores();
        }

        $fechaInicial = $_POST['fecha_inicial'] ?? '';
        $fechaFinal = $_POST['fecha_final'] ?? '';
        $tipoLector = $_POST['tipo_lector'] ?? 'todos';
        $idLector = !empty($_POST['id_lector']) ? (int) $_POST['id_lector'] : null;

        $resultado = Reporte::prestamosRealizados($fechaInicial, $fechaFinal, $tipoLector, $idLector);

        $lectorTexto = 'Todos';
        if ($idLector !== null) {
            foreach ($lectores as $lec) {
                if ((int) $lec['id_lector'] === $idLector) {
                    $lectorTexto = $lec['nombre'] . ' (' . $lec['correo_institucional'] . ')';
                    break;
                }
            }
        }

        switch ($tipoLector) {
            case 'Alumno':
                $tipoTexto = 'Alumnos';
                break;
            case 'Docente':
                $tipoTexto = 'Maestros (Docentes)';
                break;
            default:
                $tipoTexto = 'Todos';
                break;
        }

        $html = '
        <style>
            body{ font-family:Arial,sans-serif; font-size:11px; }
            h1,h2{ text-align:center; }
            table{ width:100%; border-collapse:collapse; margin-top:15px; }
            th{ background:#bf0000; color:white; text-align:left; }
            th,td{ border:1px solid #000; padding:5px; }
            .info{ margin-bottom:15px; }
            .resumen{ margin-top:18px; border-top:1px solid #000; padding-top:10px; }
        </style>

        <h1>BiblioApp</h1>
        <h2>REP-01 Préstamos realizados</h2>

        <div class="info">
            <strong>Fecha y hora de generación:</strong> ' . date('d/m/Y H:i:s') . '<br>
            <strong>Periodo:</strong> ' . htmlspecialchars($fechaInicial) . ' al ' . htmlspecialchars($fechaFinal) . '<br>
            <strong>Tipo de lector:</strong> ' . htmlspecialchars($tipoTexto) . '<br>
            <strong>Lector específico:</strong> ' . htmlspecialchars($lectorTexto) . '
        </div>';

        if (empty($resultado)) {
            $html .= '<p>No se encontraron registros para los filtros seleccionados.</p>';
        } else {
            $foliosUnicos = array_unique(array_column($resultado, 'id_prestamo'));
            $totalPrestamos = count($foliosUnicos);
            $totalEjemplares = count($resultado);

            $html .= '
            <table>
                <tr>
                    <th>Folio</th>
                    <th>Fecha préstamo</th>
                    <th>Lector</th>
                    <th>Tipo perfil</th>
                    <th>Identificador institucional</th>
                    <th>Administrador</th>
                    <th>Libro</th>
                    <th>Código ejemplar</th>
                </tr>';

            foreach ($resultado as $fila) {
                $html .= '
                <tr>
                    <td>' . htmlspecialchars((string) $fila['id_prestamo']) . '</td>
                    <td>' . htmlspecialchars($fila['fecha_prestamo']) . '</td>
                    <td>' . htmlspecialchars($fila['lector']) . '</td>
                    <td>' . htmlspecialchars($fila['tipo_lector']) . '</td>
                    <td>' . htmlspecialchars($fila['identificador_institucional'] ?? '') . '</td>
                    <td>' . htmlspecialchars($fila['administrador'] ?? '') . '</td>
                    <td>' . htmlspecialchars($fila['titulo']) . '</td>
                    <td>' . htmlspecialchars($fila['cod_inventario']) . '</td>
                </tr>';
            }

            $html .= '
            </table>

            <div class="resumen">
                <p>Total de préstamos realizados: <strong>' . $totalPrestamos . '</strong></p>
                <p>Total de ejemplares prestados: <strong>' . $totalEjemplares . '</strong></p>
            </div>';
        }

        self::renderizarPdf($html, 'REP-01_Prestamos_' . date('Ymd_His') . '.pdf', 'landscape');
    }

    public static function vencidos()
    {
        $categorias = Categoria::obtenerTodas();
        $resultado = [];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipoLector = $_POST['tipo_lector'] ?? 'todos';
            $categoria = $_POST['categoria'] ?? '';
            $diasMinimos = filter_var($_POST['dias_minimos'] ?? null, FILTER_VALIDATE_INT);

            if ($diasMinimos === false || $diasMinimos < 1) {
                $error = 'El mínimo de días de atraso es obligatorio y debe ser un número entero mayor o igual que 1.';
            } else {
                if (($_POST['accion'] ?? '') == 'pdf') {
                    self::generarPdfVencidos();
                    exit;
                }

                $resultado = Reporte::prestamosVencidos($tipoLector, $categoria, $diasMinimos);
            }
        }

        require dirname(__DIR__) . '/views/admin/reportes/reporte_vencidos.php';
    }

    public static function generarPdfVencidos()
    {
        $tipoLector = $_POST['tipo_lector'] ?? 'todos';
        $categoria = $_POST['categoria'] ?? '';
        $diasMinimos = (int) ($_POST['dias_minimos'] ?? 1);
        if ($diasMinimos < 1) {
            $diasMinimos = 1;
        }

        $resultado = Reporte::prestamosVencidos($tipoLector, $categoria, $diasMinimos);

        switch ($tipoLector) {
            case 'Alumno':
                $tipoTexto = 'Alumnos';
                break;
            case 'Docente':
                $tipoTexto = 'Maestros (Docentes)';
                break;
            default:
                $tipoTexto = 'Todos';
                break;
        }

        $categoriaTexto = 'Todas';
        if ($categoria !== '') {
            foreach (Categoria::obtenerTodas() as $cat) {
                if ($cat['id_categoria'] == $categoria) {
                    $categoriaTexto = $cat['nombre'];
                    break;
                }
            }
        }

        $html = '
        <style>
            body{ font-family:Arial,sans-serif; font-size:11px; }
            h1,h2{ text-align:center; }
            table{ width:100%; border-collapse:collapse; margin-top:15px; }
            th{ background:#bf0000; color:white; text-align:left; }
            th,td{ border:1px solid #000; padding:5px; }
            .info{ margin-bottom:15px; }
            .resumen{ margin-top:18px; border-top:1px solid #000; padding-top:10px; }
        </style>

        <h1>BiblioApp</h1>
        <h2>REP-02 Préstamos vencidos pendientes</h2>

        <div class="info">
            <strong>Fecha y hora de generación:</strong> ' . date('d/m/Y H:i:s') . '<br>
            <strong>Tipo de lector:</strong> ' . htmlspecialchars($tipoTexto) . '<br>
            <strong>Categoría:</strong> ' . htmlspecialchars($categoriaTexto) . '<br>
            <strong>Días mínimos de atraso:</strong> ' . $diasMinimos . '
        </div>';

        if (empty($resultado)) {
            $html .= '<p>No se encontraron registros para los filtros seleccionados.</p>';
        } else {
            $html .= '
            <table>
                <tr>
                    <th>Lector</th>
                    <th>Tipo perfil</th>
                    <th>Identificador institucional</th>
                    <th>Libro</th>
                    <th>Código ejemplar</th>
                    <th>Fecha vencimiento</th>
                    <th>Días de atraso</th>
                </tr>';

            foreach ($resultado as $fila) {
                $html .= '
                <tr>
                    <td>' . htmlspecialchars($fila['lector']) . '</td>
                    <td>' . htmlspecialchars($fila['tipo_lector']) . '</td>
                    <td>' . htmlspecialchars($fila['identificador_institucional'] ?? '') . '</td>
                    <td>' . htmlspecialchars($fila['titulo']) . '</td>
                    <td>' . htmlspecialchars($fila['cod_inventario']) . '</td>
                    <td>' . htmlspecialchars($fila['fecha_vencimiento']) . '</td>
                    <td>' . htmlspecialchars((string) $fila['dias_atraso']) . ' días</td>
                </tr>';
            }

            $html .= '
            </table>

            <div class="resumen">
                <p>Total de ejemplares vencidos: <strong>' . count($resultado) . '</strong></p>
            </div>';
        }

        self::renderizarPdf($html, 'REP-02_Vencidos_' . date('Ymd_His') . '.pdf', 'landscape');
    }

    public static function populares()
    {
        $categorias = Categoria::obtenerTodas();
        $resultado = [];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fechaInicial = $_POST['fecha_inicial'] ?? '';
            $fechaFinal = $_POST['fecha_final'] ?? '';
            $categoria = $_POST['categoria'] ?? '';
            $tipoLector = $_POST['tipo_lector'] ?? 'todos';
            $limite = (int) ($_POST['limite'] ?? 10);

            if (!in_array($limite, [5, 10, 20])) {
                $limite = 10;
            }

            if ($fechaInicial === '' || $fechaFinal === '') {
                $error = 'Las fechas inicial y final son obligatorias.';
            } elseif ($fechaInicial > $fechaFinal) {
                $error = 'La fecha inicial no puede ser posterior a la final.';
            } else {
                if (($_POST['accion'] ?? '') == 'pdf') {
                    self::generarPdfPopulares();
                    exit;
                }

                $resultado = Reporte::librosMasSolicitados($fechaInicial, $fechaFinal, $categoria, $tipoLector, $limite);
            }
        }

        require dirname(__DIR__) . '/views/admin/reportes/reporte_populares.php';
    }

    public static function generarPdfPopulares()
    {
        $fechaInicial = $_POST['fecha_inicial'] ?? '';
        $fechaFinal = $_POST['fecha_final'] ?? '';
        $categoria = $_POST['categoria'] ?? '';
        $tipoLector = $_POST['tipo_lector'] ?? 'todos';
        $limite = (int) ($_POST['limite'] ?? 10);

        if (!in_array($limite, [5, 10, 20])) {
            $limite = 10;
        }

        $resultado = Reporte::librosMasSolicitados($fechaInicial, $fechaFinal, $categoria, $tipoLector, $limite);

        $categoriaTexto = 'Todas';
        if ($categoria !== '') {
            foreach (Categoria::obtenerTodas() as $cat) {
                if ($cat['id_categoria'] == $categoria) {
                    $categoriaTexto = $cat['nombre'];
                    break;
                }
            }
        }

        switch ($tipoLector) {
            case 'Alumno':
                $tipoTexto = 'Alumnos';
                break;
            case 'Docente':
                $tipoTexto = 'Maestros (Docentes)';
                break;
            default:
                $tipoTexto = 'Todos';
                break;
        }

        $html = '
        <style>
            body { font-family: Arial, sans-serif; font-size: 11px; }
            h1, h2 { text-align: center; }
            table { width: 100%; border-collapse: collapse; margin-top: 15px; }
            th { background: #bf0000; color: white; }
            th, td { border: 1px solid #000; padding: 6px; text-align: left; }
            th:first-child, td:first-child { text-align: center; width: 8%; }
            th:last-child, td:last-child { text-align: center; width: 18%; }
            .info { margin-bottom: 15px; }
            .resumen { margin-top: 18px; border-top: 1px solid #000; padding-top: 10px; }
        </style>

        <h1>BiblioApp</h1>
        <h2>REP-04 Libros más solicitados</h2>

        <div class="info">
            <strong>Fecha y hora de generación:</strong> ' . date('d/m/Y H:i:s') . '<br>
            <strong>Periodo:</strong> ' . htmlspecialchars($fechaInicial) . ' al ' . htmlspecialchars($fechaFinal) . '<br>
            <strong>Categoría:</strong> ' . htmlspecialchars($categoriaTexto) . '<br>
            <strong>Tipo de lector:</strong> ' . htmlspecialchars($tipoTexto) . '<br>
            <strong>Cantidad máxima de resultados:</strong> Top ' . $limite . '
        </div>';

        if (empty($resultado)) {
            $html .= '<p>No se encontraron registros para los filtros seleccionados.</p>';
        } else {
            $totalSolicitudes = array_sum(array_column($resultado, 'cantidad'));

            $html .= '
            <table>
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>ISBN</th>
                    <th>Ejemplares prestados</th>
                </tr>';

            $i = 1;
            foreach ($resultado as $fila) {
                $isbn = !empty($fila['isbn']) ? $fila['isbn'] : '-';

                $html .= '
                <tr>
                    <td>' . $i++ . '</td>
                    <td>' . htmlspecialchars($fila['titulo']) . '</td>
                    <td>' . htmlspecialchars($isbn) . '</td>
                    <td>' . htmlspecialchars((string) $fila['cantidad']) . '</td>
                </tr>';
            }

            $html .= '
            </table>

            <div class="resumen">
                <p>Total de libros en el ranking: <strong>' . count($resultado) . '</strong></p>
                <p>Total de ejemplares prestados (top seleccionado): <strong>' . $totalSolicitudes . '</strong></p>
            </div>';
        }

        self::renderizarPdf($html, 'REP-04_MasSolicitados_' . date('Ymd_His') . '.pdf', 'portrait');
    }
}