# 📊 Changelog

Todos los cambios notables de este proyecto serán documentados en este archivo.

El formato está basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.0.0/),
y este proyecto adhiere a [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-11-12

### 🎉 Initial Release

#### ✨ Agregado
- **Sistema de Autenticación Completo**
  - Registro de usuarios con verificación por email
  - Login/logout seguro con sesiones PHP
  - Recuperación de contraseñas vía email
  - Sistema de roles (Administrador, Profesor, Estudiante)

- **Gestión de Tesis**
  - Subida de archivos PDF con metadatos completos
  - Categorización por áreas de conocimiento (5 categorías)
  - Sistema de estados (Aprobada, Pendiente, Rechazada, En Revisión)
  - Búsqueda avanzada por título, autor, categoría y palabras clave
  - Visualización integrada de PDFs en el navegador

- **Sistema Social Académico**
  - Comentarios en tiempo real en las tesis
  - Sistema de favoritos para marcar tesis de interés
  - Interacción entre usuarios académicos

- **Panel Administrativo**
  - Gestión completa de usuarios del sistema
  - Aprobación/rechazo de tesis pendientes
  - Estadísticas del sistema en tiempo real
  - Generación de reportes básicos

- **API RESTful**
  - Endpoints para comentarios (GET, POST)
  - Endpoints para favoritos (GET, POST)
  - Respuestas en formato JSON
  - Validación y sanitización de datos

- **Interfaz de Usuario**
  - Diseño responsive compatible con móviles, tablets y escritorio
  - Interfaz moderna con Bootstrap 5.3
  - Navegación intuitiva y accesible
  - Componentes interactivos con JavaScript ES6+

- **Base de Datos**
  - 12 tablas relacionales optimizadas
  - Índices para mejorar rendimiento
  - Charset UTF8MB4 para soporte completo de caracteres
  - Integridad referencial con claves foráneas

- **Seguridad**
  - Passwords hasheadas con PHP password_hash()
  - Prevención de SQL Injection con PDO prepared statements
  - Validación y sanitización de datos de entrada
  - Control de acceso basado en roles

- **Documentación**
  - README.md completo con instalación y características
  - Documentación de API con ejemplos
  - Guía de contribución
  - Roadmap del proyecto

#### 📊 Estadísticas Iniciales
- 19 tesis almacenadas y categorizadas
- 5 usuarios registrados con diferentes roles
- 36 comentarios de interacción académica
- 5 categorías de conocimiento
- 10 autores documentados

#### 🔧 Tecnologías Utilizadas
- **Backend:** PHP 8.2, MySQL/MariaDB, PDO, PHPMailer
- **Frontend:** HTML5, CSS3, JavaScript ES6+, Bootstrap 5.3, FontAwesome
- **Herramientas:** Composer, XAMPP
- **Arquitectura:** Patrón MVC (Modelo-Vista-Controlador)

#### 📁 Estructura del Proyecto
```
repositorio/
├── config/          # Configuraciones del sistema
├── controlador/     # Controladores MVC
├── modelo/         # Modelos de datos
├── vista/          # Vistas y templates
├── estilos/        # Archivos CSS
├── js/            # Scripts JavaScript
├── uploads/       # Archivos subidos (PDFs, imágenes)
├── framework/     # Bootstrap y librerías
└── docs/          # Documentación y demo
```

---

## 🔮 Próximas Versiones

### [1.1.0] - Planificado para Q1 2026
- Sistema de calificaciones por estrellas
- Notificaciones en tiempo real
- Búsqueda con filtros avanzados
- Sistema de etiquetas personalizables
- Exportación de reportes en PDF/Excel

### [1.2.0] - Planificado para Q2 2026
- Análisis de plagio básico
- Dashboard con métricas avanzadas
- Sistema de recomendaciones
- API REST completa documentada
- Optimización de rendimiento

---

## 📝 Tipos de Cambios
- **Agregado** para nuevas características
- **Cambiado** para cambios en funcionalidad existente
- **Obsoleto** para características que serán removidas
- **Removido** para características removidas
- **Corregido** para corrección de bugs
- **Seguridad** para vulnerabilidades

---

*Para ver todos los commits y cambios detallados, visita el [historial de commits](https://github.com/tu-usuario/repositorio-universitario/commits/main).*