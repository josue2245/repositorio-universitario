<?php
/**
 * Servicio independiente para previsualizar extracción de metadatos sin insertar en la BD.
 * Usa pdfparser + IA (OpenRouter) y heurísticas de respaldo.
 */
class ServicioExtraccionTesis {
    public function __construct() {
        require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/config/ai_extraction.php';
    }

    public function previsualizar(array $file): array {
        if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['ok'=>false,'msg'=>'Archivo inválido'];
        }
        if (mime_content_type($file['tmp_name']) !== 'application/pdf') {
            return ['ok'=>false,'msg'=>'Debe ser PDF'];
        }
        $tmp = $file['tmp_name'];
        $texto = $this->extraerTextoPDF($tmp);
        $infoPDF = $this->obtenerInfoPDF($tmp);
        $iaMeta = $this->extraerMetadatosIA($texto);
        $usoHeuristica = false;
        $titulo = $iaMeta['titulo'] ?? ($usoHeuristica=true) && $this->heuristicaTitulo($texto);
        $resumen = $iaMeta['resumen'] ?? ($usoHeuristica=true) && $this->heuristicaResumen($texto);
        $autores = $iaMeta['autores'] ?? ($usoHeuristica=true) && [$this->heuristicaAutor($texto)];
        $palabras = $iaMeta['palabras_clave'] ?? [];
        if (!$palabras && $usoHeuristica) $palabras = $this->heuristicaPalabras($texto);
        // Heurísticas para asesores y fecha
        $asesor_interno = $iaMeta['asesor_interno'] ?? $this->heuristicaAsesor($texto, true);
        $asesor_externo = $iaMeta['asesor_externo'] ?? $this->heuristicaAsesor($texto, false);
        $fecha_tesis = $iaMeta['fecha_tesis'] ?? $this->heuristicaFechaTesis($texto);
        return [
            'ok'=>true,
            'titulo'=>$titulo,
            'resumen'=>$resumen,
            'autores'=>$autores,
            'palabras_clave'=>$palabras,
            'asesor_interno'=>$asesor_interno,
            'asesor_externo'=>$asesor_externo,
            'fecha_tesis'=>$fecha_tesis,
            'heuristicas'=>$usoHeuristica,
            'paginas'=>$infoPDF['paginas'] ?? null,
            'size_bytes'=>$infoPDF['size'] ?? null,
            'software'=>$infoPDF['software'] ?? null,
            'creation_date'=>$infoPDF['creation_date'] ?? null,
            'preview_resumen'=>mb_substr($resumen,0,180).'...'
        ];
    }
    // Heurística para extraer asesores
    private function heuristicaAsesor(string $texto, bool $interno): string {
        $label = $interno ? 'interno' : 'externo';
        if (preg_match('/Asesor(?:a)?\s+'.($interno?'Interno':'Externo').':?\s*([A-ZÁÉÍÓÚÑ][A-Za-zÁÉÍÓÚÑ\s\.]{5,60})/iu', $texto, $m)) {
            return trim($m[1]);
        }
        // Buscar solo "Asesor:" si no se encuentra el tipo
        if ($interno && preg_match('/Asesor(?:a)?:\s*([A-ZÁÉÍÓÚÑ][A-Za-zÁÉÍÓÚÑ\s\.]{5,60})/iu', $texto, $m)) {
            return trim($m[1]);
        }
        return '';
    }

    // Heurística para extraer fecha de tesis
    private function heuristicaFechaTesis(string $texto): string {
        // Buscar fechas con formato año completo
        if (preg_match('/(\d{4})[-\/](\d{2})[-\/](\d{2})/', $texto, $m)) {
            return $m[1].'-'.$m[2].'-'.$m[3];
        }
        // Buscar solo año
        if (preg_match('/(20\d{2}|19\d{2})/', $texto, $m)) {
            return $m[1].'-01-01';
        }
        return '';
    }

    private function extraerTextoPDF(string $path): string {
        try {
            if (file_exists($_SERVER['DOCUMENT_ROOT'].'/repositorio/vendor/autoload.php')) require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/vendor/autoload.php';
            if (class_exists('Smalot\\PdfParser\\Parser')) {
                $parser = new Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($path);
                $text = $pdf->getText();
                $text = preg_replace('/[ \t]+/',' ',$text);
                $text = preg_replace('/\n{2,}/',"\n\n",$text);
                return trim($text);
            }
        } catch(\Throwable $e) {}
        return '';
    }

    private function extraerMetadatosIA(string $texto): array {
        if (!$texto) return [];
        if (!defined('EXTRACTION_API_KEY') || !EXTRACTION_API_KEY) return [];
    $fragmento = mb_substr($texto,0,8000,'UTF-8');
    $prompt = "Devuelve SOLO JSON con los campos: titulo, autores (array), resumen (<=400 chars), palabras_clave (array max 8), asesor_interno, asesor_externo, fecha_tesis (YYYY-MM-DD si es posible). Si no encuentras algún campo, déjalo vacío. Texto:\n".$fragmento;
        $payload = [
            'model'=> defined('EXTRACTION_MODEL')?EXTRACTION_MODEL:'openai/gpt-4o-mini',
            'messages'=>[
                ['role'=>'system','content'=>'Extractor académico estricto JSON'],
                ['role'=>'user','content'=>$prompt]
            ],
            'temperature'=>0.2,
            'response_format'=>['type'=>'json_object']
        ];
        $ch = curl_init('https://openrouter.ai/api/v1/chat/completions');
        curl_setopt_array($ch,[
            CURLOPT_RETURNTRANSFER=>true,
            CURLOPT_POST=>true,
            CURLOPT_HTTPHEADER=>[
                'Content-Type: application/json',
                'Authorization: Bearer '.EXTRACTION_API_KEY
            ],
            CURLOPT_POSTFIELDS=>json_encode($payload)
        ]);
        $resp = curl_exec($ch); $code = curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
        if ($resp === false || $code !== 200) return [];
        $json = json_decode($resp,true); $raw = $json['choices'][0]['message']['content'] ?? '';
        $data = json_decode($raw,true);
        if (!is_array($data)) return [];
        if (isset($data['autores']) && is_array($data['autores'])) $data['autores']=array_values(array_filter(array_map('trim',$data['autores'])));
        if (isset($data['palabras_clave']) && is_array($data['palabras_clave'])) $data['palabras_clave']=array_slice(array_values(array_filter(array_map('trim',$data['palabras_clave']))),0,8);
        if (isset($data['resumen'])) $data['resumen']=mb_substr(trim($data['resumen']),0,400);
        if (isset($data['titulo'])) $data['titulo']=mb_substr(trim($data['titulo']),0,120);
        return $data;
    }

    private function heuristicaTitulo(string $texto): string {
        $lines = preg_split('/\n+/',$texto);
        foreach ($lines as $l){
            $l=trim($l); if ($l===''||mb_strlen($l)<5) continue; return $l;
        }
        return 'Título no identificado';
    }
    private function heuristicaResumen(string $texto): string {
        $frag = mb_substr($texto,0,600,'UTF-8');
        if (($p=mb_strrpos($frag,'.'))!==false) $frag=mb_substr($frag,0,$p+1);
        return trim($frag)?:'Resumen no disponible';
    }
    private function heuristicaAutor(string $texto): string {
        if (preg_match('/Autor(?:es)?:\s*([A-ZÁÉÍÓÚÑ][A-Za-zÁÉÍÓÚÑ\s]{3,60})/u',$texto,$m)) return trim($m[1]);
        if (preg_match('/Por\s+([A-ZÁÉÍÓÚÑ][A-Za-zÁÉÍÓÚÑ\s]{5,60})/u',$texto,$m)) return trim($m[1]);
        return 'Autor Desconocido';
    }
    private function heuristicaPalabras(string $texto): array {
        // Extraer palabras frecuentes simples (muy básico)
        $low = mb_strtolower($texto,'UTF-8');
        $low = preg_replace('/[^a-záéíóúñ0-9\s]/u',' ',$low);
        $parts = preg_split('/\s+/',$low); $counts=[];
        $stop = ['de','la','el','en','y','a','que','los','del','un','se','para','con','por','las','una','su','al','es','lo','como','más'];
        foreach ($parts as $w){
            if (mb_strlen($w)<4) continue; if (in_array($w,$stop,true)) continue; $counts[$w]=($counts[$w]??0)+1;
        }
        arsort($counts); return array_slice(array_keys($counts),0,6);
    }

    private function obtenerInfoPDF(string $path): array {
        $out=['size'=>@filesize($path)?:null,'paginas'=>null,'creation_date'=>null,'software'=>null];
        try {
            if (file_exists($_SERVER['DOCUMENT_ROOT'].'/repositorio/vendor/autoload.php')) require_once $_SERVER['DOCUMENT_ROOT'].'/repositorio/vendor/autoload.php';
            if (class_exists('Smalot\\PdfParser\\Parser')) {
                $parser=new Smalot\PdfParser\Parser(); $pdf=$parser->parseFile($path); $details=$pdf->getDetails();
                if (isset($details['Pages'])) $out['paginas']=(int)$details['Pages'];
                if (isset($details['CreationDate']) && preg_match('/D:(\d{4})(\d{2})(\d{2})(\d{2})(\d{2})(\d{2})?/', $details['CreationDate'],$m)) {
                    $out['creation_date']=sprintf('%04d-%02d-%02d %02d:%02d:%02d',$m[1],$m[2],$m[3],$m[4],$m[5],$m[6]??'00');
                }
                if (isset($details['Producer'])) $out['software']=mb_substr((string)$details['Producer'],0,255);
            }
        } catch(\Throwable $e) {}
        return $out;
    }
}
?>