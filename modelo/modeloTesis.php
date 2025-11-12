<?php
/**
 * Modelo para gestión de Tesis: inserción de PDF, extracción de metadatos y guardado en BD.
 * Requisitos previos:
 *  - Tabla `tesis`, `autor`, `metadatos_tesis` existentes (ya en repositorio.sql)
 *  - Librería smalot/pdfparser instalada (vendor/smalot/pdfparser)
 *  - (Opcional) Extensión Imagick + Ghostscript para generar imágenes de páginas.
 *  - Clave IA en config/ai_extraction.php (EXTRACTION_API_KEY) para extraer metadatos enriquecidos.
 */

class ModeloTesis {
    private $db;

    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/config/connect_db.php';
        require_once $_SERVER['DOCUMENT_ROOT'] . '/repositorio/config/ai_extraction.php';
        $this->db = Conectar::conexion();
        if (!$this->db) {
            throw new Exception('No se pudo conectar a la base de datos');
        }
    }

    /* ===================== MÉTODOS PÚBLICOS PRINCIPALES ===================== */

    /**
     * Retorna categorías para poblar select.
     */
    public function obtenerCategorias(): array {
        $data = [];
        $res = $this->db->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC");
        if ($res) { while ($row = $res->fetch_assoc()) $data[] = $row; }
        return $data;
    }

    /**
     * Retorna tipos de autor (usado como tipo de documento en este contexto simplificado).
     */
    public function obtenerTiposAutor(): array {
        $data = [];
        // La tabla real en el esquema es `roles_autor` con columnas `id_rol_autor` y `rol`.
        // Retornamos las filas con keys `id_tipo` y `tipo` para compatibilidad con la vista.
        $res = $this->db->query("SELECT id_rol_autor AS id_tipo, rol AS tipo FROM roles_autor ORDER BY id_rol_autor ASC");
        if ($res) { while ($row = $res->fetch_assoc()) $data[] = $row; }
        return $data;
    }

    /**
     * Proceso completo: guardar archivo, extraer metadatos, insertar registros y devolver ID de tesis.
     * @param array $file  $_FILES['archivo_tesis']
     * @param int $idUsuario Usuario que sube
     * @param array $datos  Arreglo con keys: categoria, tipo, titulo, resumen, autor, asesor_interno, asesor_externo, fecha_publicacion, palabras_clave
     * @return array [ok=>bool, id_tesis|null, msg=>string]
     */
    public function procesarNuevaTesis(array $file, int $idUsuario, array $datos): array {
        // Normalizar entradas del arreglo
        $idCategoria = (int)($datos['categoria'] ?? 0);
        $idTipoAutor = (int)($datos['tipo'] ?? 0);
        $tituloForm = trim((string)($datos['titulo'] ?? ''));
        $resumenForm = trim((string)($datos['resumen'] ?? ''));
        $autorForm = trim((string)($datos['autor'] ?? ''));
        $asesorInternoForm = trim((string)($datos['asesor_interno'] ?? ''));
        $asesorExternoForm = trim((string)($datos['asesor_externo'] ?? ''));
        $fechaPublicacionForm = trim((string)($datos['fecha_publicacion'] ?? ''));
        $palabrasClaveForm = trim((string)($datos['palabras_clave'] ?? ''));
        // Validaciones básicas archivo
        if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['ok'=>false,'id_tesis'=>null,'msg'=>'Archivo no recibido correctamente'];
        }
        if (mime_content_type($file['tmp_name']) !== 'application/pdf') {
            return ['ok'=>false,'id_tesis'=>null,'msg'=>'El archivo debe ser PDF'];
        }
        if ($file['size'] > 50 * 1024 * 1024) { // 50MB
            return ['ok'=>false,'id_tesis'=>null,'msg'=>'El archivo excede 50MB'];
        }

        // Directorios destino
        $root = $_SERVER['DOCUMENT_ROOT'] . '/repositorio';
        $dirPdf = $root . '/uploads/tesis';
        $dirImg = $root . '/uploads/imagenes_tesis';
        if (!is_dir($dirPdf)) @mkdir($dirPdf, 0775, true);
        if (!is_dir($dirImg)) @mkdir($dirImg, 0775, true);

        $nombreBase = 'tesis_' . bin2hex(random_bytes(5));
        $pdfFilename = $nombreBase . '.pdf';
        $destino = $dirPdf . '/' . $pdfFilename;
        if (!@move_uploaded_file($file['tmp_name'], $destino)) {
            return ['ok'=>false,'id_tesis'=>null,'msg'=>'No se pudo mover el archivo'];
        }

    // Extraer texto del PDF
        $contenidoPlano = $this->extraerTextoPDF($destino);
        // Llamar a IA (si hay clave) para obtener metadatos enriquecidos
        $iaMeta = $this->extraerMetadatosIA($contenidoPlano);

    // Heurísticas fallback (solo si no se proporcionaron por el formulario)
    $titulo = $tituloForm ?: ($iaMeta['titulo'] ?? $this->heuristicaTitulo($contenidoPlano));
    $resumen = $resumenForm ?: ($iaMeta['resumen'] ?? $this->heuristicaResumen($contenidoPlano));
    $palabrasClave = $palabrasClaveForm ?: implode(', ', $iaMeta['palabras_clave'] ?? []);
    if ($palabrasClave === '') $palabrasClave = null;

    // Autor principal: usar campo del formulario si existe, si no usar IA o heurística
    $autorNombre = $autorForm ?: ($iaMeta['autores'][0] ?? $this->heuristicaAutor($contenidoPlano));
    $idAutor = $this->findOrCreateAutor($autorNombre);
    if (!$idAutor) $idAutor = $this->getPlaceholderAutorId();

    // Asesores: buscar o crear (pueden quedar en 0 si no se llenan)
    $idAsesorInterno = $asesorInternoForm ? $this->findOrCreateAsesor($asesorInternoForm) : $this->getPlaceholderAsesorId();
    $idAsesorExterno = $asesorExternoForm ? $this->findOrCreateAsesor($asesorExternoForm) : $this->getPlaceholderAsesorId();

        // Datos metadatos técnicos PDF
        $infoPDF = $this->obtenerInfoPDF($destino);

        // Generar vistas previas (opcional)
        $previewPaths = $this->generarPreviews($destino, $dirImg, $nombreBase);

        // Preparar y limitar campos
        $tituloDB = mb_substr($titulo ?: ('Tesis ' . substr($nombreBase,6)), 0, 255);
        $resumenDB = mb_substr($resumen ?: 'Resumen no disponible', 0, 65535);
        $palabrasDB = $palabrasClave ? mb_substr($palabrasClave, 0, 255) : null;

        $this->db->begin_transaction();
        try {
            // Alinear con la estructura real de la tabla `tesis` en el SQL
            $sqlInsert = "INSERT INTO tesis (titulo,resumen,ruta_archivo_pdf,fecha_publicacion,palabras_clave,id_autor,id_rol_autor,id_asesor_interno,id_asesor_externo,id_categoria,id_usuario_sube,id_estado) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = $this->db->prepare($sqlInsert);
            if ($stmt === false) {
                throw new Exception('Prepare failed (tesis): '.$this->db->error . ' -- SQL: '. $sqlInsert);
            }
            $fechaPublicacion = $fechaPublicacionForm ?: date('Y-m-d');
            $idEstado = 2; // Pendiente por defecto (según tabla estado_tesis)
            $rutaArchivo = $pdfFilename;
            $stmt->bind_param('sssssiiiiiii', $tituloDB,$resumenDB,$rutaArchivo,$fechaPublicacion,$palabrasDB,$idAutor,$idTipoAutor,$idAsesorInterno,$idAsesorExterno,$idCategoria,$idUsuario,$idEstado);
            if (!$stmt->execute()) throw new Exception('Error insert tesis: '.$stmt->error);
            $idTesis = $stmt->insert_id;
            $stmt->close();

            // Insertar metadatos técnicos (si la tabla existe)
            $this->insertarMetadatosTecnicos($idTesis, $infoPDF);

            $this->db->commit();
            return ['ok'=>true,'id_tesis'=>$idTesis,'msg'=>'Tesis registrada'];
        } catch (\Throwable $e) {
            $this->db->rollback();
            return ['ok'=>false,'id_tesis'=>null,'msg'=>'Transacción fallida: '.$e->getMessage()];
        }
    }

    /* ===================== EXTRACCIÓN / IA ===================== */

    private function extraerTextoPDF(string $path): string {
        try {
            if (!file_exists($path)) return '';
            if (file_exists($_SERVER['DOCUMENT_ROOT'].'/repositorio/vendor/autoload.php')) {
                require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/vendor/autoload.php';
            }
            if (class_exists('Smalot\\PdfParser\\Parser')) {
                $parser = new Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($path);
                $text = $pdf->getText();
                // Normalizar espacios
                $text = preg_replace('/[ \t]+/', ' ', $text);
                $text = preg_replace('/\n{2,}/', "\n\n", $text);
                return trim($text);
            }
        } catch (\Throwable $e) {
            // ignorar y retornar parcial
        }
        return '';
    }

    private function extraerMetadatosIA(string $texto): array {
        if (!$texto) return [];
        if (!defined('EXTRACTION_API_KEY') || !EXTRACTION_API_KEY) return [];

        $fragmento = mb_substr($texto, 0, 8000, 'UTF-8'); // Limitar
        $prompt = "Extrae en JSON estricto los campos: titulo, autores (array de nombres completos), resumen (max 400 chars), palabras_clave (array max 8). Texto:\n".
                  $fragmento . "\nResponde SOLO JSON válido.";

        $payload = [
            'model' => defined('EXTRACTION_MODEL') ? EXTRACTION_MODEL : 'openai/gpt-4o-mini',
            'messages' => [
                ['role'=>'system','content'=>'Eres un extractor de metadatos académico.'],
                ['role'=>'user','content'=>$prompt]
            ],
            'temperature' => 0.2,
            'response_format' => ['type'=>'json_object']
        ];

        $ch = curl_init('https://openrouter.ai/api/v1/chat/completions');
        curl_setopt_array($ch,[
            CURLOPT_RETURNTRANSFER=>true,
            CURLOPT_HTTPHEADER=>[
                'Content-Type: application/json',
                'Authorization: Bearer '.EXTRACTION_API_KEY,
            ],
            CURLOPT_POST=>true,
            CURLOPT_POSTFIELDS=>json_encode($payload)
        ]);
        $resp = curl_exec($ch);
        if ($resp === false) { curl_close($ch); return []; }
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
        if ($code !== 200) return [];
        $json = json_decode($resp, true);
        $raw = $json['choices'][0]['message']['content'] ?? '';
        $data = json_decode($raw, true);
        if (!is_array($data)) return [];
        // Sanitizar
        if (isset($data['autores']) && is_array($data['autores'])) {
            $data['autores'] = array_values(array_filter(array_map('trim',$data['autores'])));
        }
        if (isset($data['palabras_clave']) && is_array($data['palabras_clave'])) {
            $data['palabras_clave'] = array_slice(array_values(array_filter(array_map('trim',$data['palabras_clave']))),0,8);
        }
        if (isset($data['resumen'])) $data['resumen'] = mb_substr(trim($data['resumen']),0,400);
        if (isset($data['titulo'])) $data['titulo'] = mb_substr(trim($data['titulo']),0,120);
        return $data;
    }

    /* ===================== HEURÍSTICAS SIMPLES ===================== */

    private function heuristicaTitulo(string $texto): string {
        $lines = preg_split('/\n+/',$texto);
        foreach ($lines as $l){
            $l = trim($l);
            if ($l === '' || mb_strlen($l) < 5) continue;
            // Saltar líneas de disclaimer comunes
            if (preg_match('/^(UNIVERSIDAD|FACULTAD|INSTITUTO|TESIS|REPORTE|RESUMEN)/i',$l)) {
                // Podría ser título; lo aceptamos si no es muy genérico
                if (mb_strlen($l) >= 10) return $l; else continue;
            }
            return $l;
        }
        return 'Título no identificado';
    }

    private function heuristicaResumen(string $texto): string {
        // Tomar primeros 600 caracteres y cortar en el último punto
        $frag = mb_substr($texto,0,600,'UTF-8');
        if (($p = mb_strrpos($frag,'.')) !== false) $frag = mb_substr($frag,0,$p+1);
        return trim($frag) ?: 'Resumen no disponible';
    }

    private function heuristicaAutor(string $texto): string {
        // Buscar patrón simple "Autor:" o "Por" o similar
        if (preg_match('/Autor(?:es)?:\s*([A-ZÁÉÍÓÚÑ][A-Za-zÁÉÍÓÚÑäëïöüñ\s]{3,60})/u',$texto,$m)) return trim($m[1]);
        if (preg_match('/Por\s+([A-ZÁÉÍÓÚÑ][A-Za-zÁÉÍÓÚÑ\s]{5,60})/u',$texto,$m)) return trim($m[1]);
        return 'Autor Desconocido';
    }

    /* ===================== BASE DE DATOS AUXILIARES ===================== */

    private function insertarAutorDesdeNombre(string $nombreCompleto): int {
        // Reutilizar la implementación de autores genérica (tabla `autores`).
        // Esto evita referencias a la tabla legacy `autor` que no existe en el esquema.
        $nombre = trim(preg_replace('/\s+/',' ',$nombreCompleto));
        if ($nombre === '') return $this->getPlaceholderAutorId();
        $id = $this->findOrCreateAutor($nombre);
        return $id ?: $this->getPlaceholderAutorId();
    }

    /**
     * Busca un autor por nombre_completo en la tabla `autores`. Si no existe, lo crea y retorna su id.
     */
    private function findOrCreateAutor(string $nombreCompleto): int {
        $nombre = trim($nombreCompleto);
        if ($nombre === '') return 0;
    $stmt = $this->db->prepare('SELECT id_autor FROM autores WHERE nombre_completo = ? LIMIT 1');
    if ($stmt === false) throw new Exception('Prepare failed (select autores): '.$this->db->error);
    $stmt->bind_param('s', $nombre); $stmt->execute(); $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) { $stmt->close(); return (int)$row['id_autor']; }
        $stmt->close();

    $stmt2 = $this->db->prepare('INSERT INTO autores (nombre_completo) VALUES (?)');
    if ($stmt2 === false) throw new Exception('Prepare failed (insert autores): '.$this->db->error);
    $stmt2->bind_param('s', $nombre); $stmt2->execute();
        $id = $stmt2->insert_id; $stmt2->close();
        return (int)($id ?: 0);
    }

    /** Asegura que exista un autor placeholder y retorna su id */
    private function getPlaceholderAutorId(): int {
        $placeholder = 'Autor Desconocido';
    $stmt = $this->db->prepare('SELECT id_autor FROM autores WHERE nombre_completo = ? LIMIT 1');
    if ($stmt === false) throw new Exception('Prepare failed (select autores placeholder): '.$this->db->error);
    $stmt->bind_param('s', $placeholder); $stmt->execute(); $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) { $stmt->close(); return (int)$row['id_autor']; }
        $stmt->close();
    $stmt2 = $this->db->prepare('INSERT INTO autores (nombre_completo) VALUES (?)');
    if ($stmt2 === false) throw new Exception('Prepare failed (insert autores placeholder): '.$this->db->error);
    $stmt2->bind_param('s', $placeholder); $stmt2->execute(); $id = $stmt2->insert_id; $stmt2->close();
        return (int)($id ?: 0);
    }

    /**
     * Busca un asesor por nombre_completo en la tabla `asesores`. Si no existe, lo crea y retorna su id.
     */
    private function findOrCreateAsesor(string $nombreCompleto): int {
        $nombre = trim($nombreCompleto);
        if ($nombre === '') return 0;
    $stmt = $this->db->prepare('SELECT id_asesor FROM asesores WHERE nombre_completo = ? LIMIT 1');
    if ($stmt === false) throw new Exception('Prepare failed (select asesores): '.$this->db->error);
    $stmt->bind_param('s', $nombre); $stmt->execute(); $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) { $stmt->close(); return (int)$row['id_asesor']; }
        $stmt->close();

    $stmt2 = $this->db->prepare('INSERT INTO asesores (nombre_completo) VALUES (?)');
    if ($stmt2 === false) throw new Exception('Prepare failed (insert asesores): '.$this->db->error);
    $stmt2->bind_param('s', $nombre); $stmt2->execute();
        $id = $stmt2->insert_id; $stmt2->close();
        return (int)($id ?: 0);
    }

    /** Asegura que exista un asesor placeholder y retorna su id */
    private function getPlaceholderAsesorId(): int {
        $placeholder = 'Asesor No Especificado';
    $stmt = $this->db->prepare('SELECT id_asesor FROM asesores WHERE nombre_completo = ? LIMIT 1');
    if ($stmt === false) throw new Exception('Prepare failed (select asesores placeholder): '.$this->db->error);
    $stmt->bind_param('s', $placeholder); $stmt->execute(); $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) { $stmt->close(); return (int)$row['id_asesor']; }
        $stmt->close();
    $stmt2 = $this->db->prepare('INSERT INTO asesores (nombre_completo) VALUES (?)');
    if ($stmt2 === false) throw new Exception('Prepare failed (insert asesores placeholder): '.$this->db->error);
    $stmt2->bind_param('s', $placeholder); $stmt2->execute(); $id = $stmt2->insert_id; $stmt2->close();
        return (int)($id ?: 0);
    }

    private function insertarMetadatosTecnicos(int $idTesis, array $info): void {
        // Intentar insertar metadatos si la tabla existe. Si la tabla no existe, no debe romper el flujo principal.
        $sql = 'INSERT INTO metadatos_tesis (id_tesis,paginas_totales,tamano_archivo,fecha_creacion_pdf,software_creacion) VALUES (?,?,?,?,?)';
        $stmt = $this->db->prepare($sql);
        if ($stmt === false) {
            // Si la tabla no existe, ignoramos silenciosamente (opcional).
            $err = $this->db->error;
            if (stripos($err, 'doesn\'t exist') !== false || stripos($err, 'does not exist') !== false) {
                return;
            }
            // Para otros errores, lanzar excepción para facilitar debugging
            throw new Exception('Prepare failed (metadatos): '.$err);
        }
        $pag = $info['paginas'] ?? null;
        $size = $info['size'] ?? null;
        $fechaC = $info['creation_date'] ?? null; // datetime o null
        $soft = $info['software'] ?? null;
        $stmt->bind_param('iiiss',$idTesis,$pag,$size,$fechaC,$soft);
        $stmt->execute();
        $stmt->close();
    }

    /* ===================== PDF INFO & PREVIEWS ===================== */

    private function obtenerInfoPDF(string $path): array {
        $out = [
            'size' => @filesize($path) ?: null,
            'paginas' => null,
            'creation_date' => null,
            'software' => null,
        ];
        try {
            if (file_exists($_SERVER['DOCUMENT_ROOT'].'/repositorio/vendor/autoload.php')) require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/vendor/autoload.php';
            if (class_exists('Smalot\\PdfParser\\Parser')) {
                $parser = new Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($path);
                $details = $pdf->getDetails();
                if (isset($details['Pages'])) $out['paginas'] = (int)$details['Pages'];
                if (isset($details['CreationDate'])) {
                    $raw = $details['CreationDate'];
                    // Formato típico D:YYYYMMDDHHmmSS
                    if (preg_match('/D:(\d{4})(\d{2})(\d{2})(\d{2})(\d{2})(\d{2})?/', $raw, $m)) {
                        $out['creation_date'] = sprintf('%04d-%02d-%02d %02d:%02d:%02d',$m[1],$m[2],$m[3],$m[4],$m[5], $m[6]??'00');
                    }
                }
                if (isset($details['Producer'])) $out['software'] = mb_substr((string)$details['Producer'],0,255);
            }
        } catch (\Throwable $e) {
            // ignorar
        }
        return $out;
    }

    private function generarPreviews(string $pdfPath, string $dirImg, string $nombreBase): array {
        $paths = [];
        if (!extension_loaded('imagick')) return $paths; // Requiere Imagick
        try {
            $imagick = new Imagick();
            $imagick->setResolution(120, 120);
            $imagick->readImage($pdfPath.'[0-2]'); // Primeras 3 páginas
            $i = 1;
            foreach ($imagick as $page) {
                $page->setImageFormat('jpg');
                $page->setImageCompressionQuality(82);
                $filename = 'pdf_page_'.$nombreBase.'_'.time().'_page_'.$i.'.jpg';
                $full = $dirImg . '/' . $filename;
                $page->writeImage($full);
                $paths[] = '/repositorio/uploads/imagenes_tesis/'.$filename;
                $i++;
            }
            $imagick->clear(); $imagick->destroy();
        } catch (\Throwable $e) {
            // Sin previews
        }
        return $paths;
    }
}
?>
