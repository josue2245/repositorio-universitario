<?php
/**
 * Configuración independiente para la API de Extracción de Metadatos (separada del chatbot).
 * 
 * Buenas prácticas:
 * 1. NO coloques directamente aquí la clave definitiva en producción.
 * 2. Usa variable de entorno: EXTRACTION_API_KEY
 * 3. Como fallback (solo entorno local), puedes definir la constante.
 * 4. Añade este archivo a .gitignore si vas a poner la clave real.
 */

// Intentar primero variable de entorno
$__envKey = getenv('EXTRACTION_API_KEY');
if ($__envKey) {
    define('EXTRACTION_API_KEY', $__envKey);
} else {
    // Fallback: reemplaza "PON_AQUI_LA_CLAVE" localmente si no usas .env.
    // IMPORTANTE: No subas tu clave real al repositorio público.
    if (!defined('EXTRACTION_API_KEY')) {
        // CLAVE LOCAL (NO SUBIR A REPOSITORIO PÚBLICO)
        define('EXTRACTION_API_KEY', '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');
    }
}

define('EXTRACTION_MODEL', 'openai/gpt-4o-mini'); // Modelo sugerido en OpenRouter

define('EXTRACTION_PROVIDER', 'openrouter'); // Por ahora asumimos prefijo sk-or-
