<?php
// controlador/chatbot_endpoint.php
// Endpoint JSON para atender el chatbot con IA (OpenAI u OpenRouter)

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

// Cargar configuración de IA (clave por entorno o config)
$apiKey = getenv('OPENAI_API_KEY');
if (empty($apiKey)) {
    $aiConfigPath = __DIR__ . '/../config/ai.php';
    if (file_exists($aiConfigPath)) {
        require_once $aiConfigPath;
        if (defined('OPENAI_API_KEY') && OPENAI_API_KEY) {
            $apiKey = OPENAI_API_KEY;
        }
    }
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
$message = isset($payload['message']) ? trim((string)$payload['message']) : '';
// historial conversacional opcional
$history = isset($payload['history']) && is_array($payload['history']) ? $payload['history'] : [];
// preferencia de idioma enviada por el frontend (auto/en/es/pt/fr)
$lang = isset($payload['lang']) ? strtolower(preg_replace('/[^a-z]/i','', (string)$payload['lang'])) : 'auto';
$lang = in_array($lang, ['es','en','pt','fr','auto']) ? $lang : 'auto';

// Utilidades de localización simples
function langName($l){
    switch ($l) { case 'en': return 'inglés'; case 'pt': return 'portugués'; case 'fr': return 'francés'; default: return 'español'; }
}
function t($key, $lang){
    $map = [
        'nav_lead' => ['es'=>'Te puedo llevar a: ', 'en'=>'I can take you to: ', 'pt'=>'Posso levar você a: ', 'fr'=>'Je peux vous amener à : '],
        'nav_hint' => ['es'=>'Abre el menú o haz clic aquí: ', 'en'=>'Open the menu or click here: ', 'pt'=>'Abra o menu ou clique aqui: ', 'fr'=>'Ouvrez le menu ou cliquez ici : '],
        'empty'    => [
            'es'=>'Escribe una pregunta o elige una opción.',
            'en'=>'Type a question or pick an option.',
            'pt'=>'Digite uma pergunta ou escolha uma opção.',
            'fr'=>'Saisissez une question ou choisissez une option.'
        ]
    ];
    $l = in_array($lang,['es','en','pt','fr']) ? $lang : 'es';
    return $map[$key][$l] ?? ($map[$key]['es'] ?? '');
}

// Normalizar texto (minusculas y sin acentos)
function normalize_txt($s){
    $s = mb_strtolower((string)$s, 'UTF-8');
    $s = strtr($s, [
        'á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n',
        'ã'=>'a','õ'=>'o','ç'=>'c','â'=>'a','ê'=>'e','ô'=>'o','î'=>'i','û'=>'u','è'=>'e','à'=>'a','ù'=>'u','ï'=>'i','ë'=>'e','œ'=>'oe'
    ]);
    // eliminar signos de puntuación especiales
    $s = preg_replace('/[\x{0300}-\x{036f}]/u','',$s);
    return $s;
}

// Detección explícita de idioma solicitado
function detectRequestedLang($text){
    $t = normalize_txt($text);
    $patterns = [
        'en' => [' in english',' en ingles',' speak in english',' answer in english',' speak english',' responde en english',' habla en english'],
        'pt' => [' em portugues',' in portuguese',' fala portugues',' falar portugues',' responder em portugues',' responde em portugues'],
        'fr' => [' en frances',' en francais',' in french',' parle francais',' repond en francais',' reponds en francais',' parle en francais'],
        'es' => [' en espanol',' in spanish',' habla espanol',' responde en espanol']
    ];
    foreach ($patterns as $code=>$list){
        foreach ($list as $p){ if (mb_strpos($t, $p) !== false) return $code; }
    }
    return null;
}

// Detección automática por vocabulario básico
function detectMessageLang($text){
    $t = ' '.normalize_txt($text).' ';
    $scores = ['es'=>0,'en'=>0,'pt'=>0,'fr'=>0];
    $dict = [
        'es'=>[' hola ',' que ',' como ',' gracias ',' por favor ',' menú ',' tesis ',' autor ',' autores ',' nuevas ',' proyecto ',' buscar ',' catálogo ',' iniciar sesión ',' contacto '],
        'en'=>[' hello ',' hi ',' thanks ',' please ',' thesis ',' theses ',' author ',' authors ',' search ',' catalog ',' login ',' contact ',' home '],
        'pt'=>[' ola ',' olá ',' obrigado ',' por favor ',' voce ',' você ',' tese ',' teses ',' autor ',' autores ',' pesquisar ',' catalogo ',' entrar ',' contato '],
        'fr'=>[' bonjour ',' salut ',' merci ',' s il ',' vous ',' thèse ',' theses ',' auteur ',' auteurs ',' recherche ',' catalogue ',' connexion ',' contact ']
    ];
    foreach ($dict as $code=>$words){
        foreach ($words as $w){ if (mb_strpos($t, $w) !== false) $scores[$code]++; }
    }
    arsort($scores);
    $best = array_key_first($scores);
    // si todos 0, sin detección
    if ($scores[$best] <= 0) return null;
    // en caso de empate con español por default, selecciona el mayor
    return $best;
}

if ($message === '') {
    // si el frontend sugiere auto, usa español por defecto
    $l = in_array($lang,['es','en','pt','fr']) ? $lang : 'es';
    echo json_encode(['reply' => t('empty', $l)]);
    exit;
}

// Normalizar entrada
if (mb_strlen($message) > 500) { $message = mb_substr($message, 0, 500); }

// Ajustar idioma según la petición explícita o detección automática del texto
$explicit = detectRequestedLang($message);
if ($explicit) {
    $lang = $explicit; // respeta petición explícita
} else {
    $auto = detectMessageLang($message);
    if ($auto) $lang = $auto; // ajusta por idioma detectado del mensaje
}

// Rutas disponibles para navegación (coinciden con inicio.php)
$routes = [
    // Catálogo
    [ 'keys' => ['catalogo','catálogo','tesis','buscar','catalog','theses','search'], 'url' => '/repositorio/vista/catalogo.php', 'label' => 'Catálogo de Tesis' ],
    // Autores
    [ 'keys' => ['autor','autores','author','authors'], 'url' => '/repositorio/vista/autores.php', 'label' => 'Autores' ],
    // Temas
    [ 'keys' => ['tema','temas','topics','research topics'], 'url' => '/repositorio/vista/temas.php', 'label' => 'Temas de Investigación' ],
    // Nuevas publicaciones
    [ 'keys' => ['nueva','nuevas','publicaciones','new','latest','publications'], 'url' => '/repositorio/vista/nuevas.php', 'label' => 'Nuevas Publicaciones' ],
    // Proyectos
    [ 'keys' => ['proyecto','proyectos','investigación','project','projects','research'], 'url' => '/repositorio/vista/proyectos.php', 'label' => 'Proyectos' ],
    // Revistas
    [ 'keys' => ['revista','revistas','journal','journals'], 'url' => '/repositorio/vista/revistas.php', 'label' => 'Revistas Académicas' ],
    // Conferencias
    [ 'keys' => ['conferencia','conferencias','eventos','conference','conferences','events'], 'url' => '/repositorio/vista/conferencias.php', 'label' => 'Conferencias' ],
    // Contacto
    [ 'keys' => ['contacto','contactar','correo','contact','email','support'], 'url' => '/repositorio/vista/contactos.php', 'label' => 'Contacto' ],
    // Login
    [ 'keys' => ['iniciar','login','sesion','sesión','entrar','sign in','log in'], 'url' => '/repositorio/vista/login.php', 'label' => 'Iniciar sesión' ],
    // Inicio
    [ 'keys' => ['inicio','home','menú','menu','start'], 'url' => '/repositorio/vista/menu.php', 'label' => 'Inicio' ],
];

function tryLocalRoute(string $text, array $routes): ?array {
    $t = mb_strtolower($text);
    foreach ($routes as $r) {
        foreach ($r['keys'] as $k) {
            if (mb_strpos($t, $k) !== false) { return $r; }
        }
    }
    return null;
}

if ($hit = tryLocalRoute($message, $routes)) {
    echo json_encode(['reply' => t('nav_lead',$lang) . $hit['label'] . '. ' . t('nav_hint',$lang) . $hit['url']]);
    exit;
}

// Si hay clave, intentar respuesta con IA
if (!empty($apiKey)) {
    try {
        // Instrucción de idioma dinámica (según preferencia del frontend o lo detectado del mensaje)
        $langInstruction = ($lang==='auto')
            ? 'Responde en el mismo idioma del usuario; si no se detecta, usa español.'
            : ('Responde SIEMPRE en ' . langName($lang) . '.');
        $system = 'Eres un asistente conversacional, breve, claro y útil. '
                . $langInstruction . ' '
                . 'Puedes responder preguntas de conocimiento general y también ayudar a navegar el “Repositorio de Tesis”. '
                . 'Si la consulta es sobre el sitio, sugiere secciones relevantes (Catálogo, Autores, Temas, Nuevas, Proyectos, Revistas, Conferencias, Contacto, Iniciar sesión) y NO inventes enlaces. '
                . 'Si la consulta es general (no del sitio), responde en 1-3 oraciones con una explicación útil. '
                . 'Cuando sea oportuno, termina con una línea de sugerencias de navegación en el idioma de la respuesta.';

        // Construir mensajes con historial y contexto del sitio
        $messages = [ ['role' => 'system', 'content' => $system] ];
        $messages[] = [
            'role' => 'system',
            'content' => 'Contexto del sitio: Páginas -> catalogo.php, autores.php, temas.php, nuevas.php, proyectos.php, revistas.php, conferencias.php, contactos.php, login.php, menu.php.'
        ];
        foreach (array_slice($history, -8) as $h) {
            if (!isset($h['role'], $h['content'])) continue;
            $role = $h['role'] === 'assistant' ? 'assistant' : ($h['role'] === 'user' ? 'user' : null);
            if (!$role) continue;
            $content = trim((string)$h['content']);
            if ($content === '') continue;
            if (mb_strlen($content) > 500) $content = mb_substr($content, 0, 500);
            $messages[] = ['role' => $role, 'content' => $content];
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        // Detectar proveedor por prefijo de clave
        $isOpenRouter = stripos($apiKey, 'sk-or-') === 0;
        $apiUrl = $isOpenRouter
            ? 'https://openrouter.ai/api/v1/chat/completions'
            : 'https://api.openai.com/v1/chat/completions';
        $model = $isOpenRouter ? 'openai/gpt-4o-mini' : 'gpt-4o-mini';

        $body = [
            'model' => $model,
            'messages' => $messages,
            'temperature' => 0.5,
            'max_tokens' => 350
        ];

        // Encabezados
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ];
        if ($isOpenRouter) {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $headers[] = 'HTTP-Referer: ' . $scheme . '://' . $host;
            $headers[] = 'X-Title: Repositorio de Tesis';
        }

        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($body),
            CURLOPT_TIMEOUT => 25,
        ]);
        $resp = curl_exec($ch);
        if ($resp === false) {
            $err = curl_error($ch);
            curl_close($ch);
            throw new Exception('cURL error: ' . $err);
        }
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status >= 200 && $status < 300) {
            $j = json_decode($resp, true);
            $text = $j['choices'][0]['message']['content'] ?? null;
            if ($text) { echo json_encode(['reply' => trim($text)]); exit; }
        } else if ($status === 401) {
            echo json_encode(['reply' => 'La clave o el proveedor de IA no es válido. Verifica tu API Key y proveedor (OpenAI u OpenRouter).']);
            exit;
        } else if ($status === 429) {
            echo json_encode(['reply' => 'Límite de uso alcanzado. Intenta nuevamente en unos minutos.']);
            exit;
        } else {
            echo json_encode(['reply' => 'El servicio de IA no respondió correctamente (' . $status . '). Intenta de nuevo.']);
            exit;
        }

        echo json_encode(['reply' => 'No pude obtener respuesta ahora. Usa el menú o intenta de nuevo.']);
        exit;
    } catch (Throwable $e) {
        echo json_encode(['reply' => 'Hubo un problema con el servicio de IA. Intenta más tarde.']);
        exit;
    }
}

// Fallback sin IA
echo json_encode([
    'reply' => 'Activa la IA con OPENAI_API_KEY. Mientras tanto, usa el menú: Catálogo, Autores, Temas, Nuevas, Proyectos, Revistas, Conferencias, Contacto o Iniciar sesión.'
]);
