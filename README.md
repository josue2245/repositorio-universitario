# 🎓 Repositorio Digital Universitario

Sistema web completo para la gestión, almacenamiento y consulta de tesis universitarias con funcionalidades avanzadas de búsqueda, comentarios y administración.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?logo=javascript&logoColor=black)

## 📋 Tabla de Contenido

- [Características](#-características)
- [Tecnologías](#-tecnologías)
- [Instalación](#-instalación)
- [Configuración](#-configuración)
- [Uso](#-uso)
- [API](#-api)
- [Estructura del Proyecto](#-estructura-del-proyecto)
- [Base de Datos](#-base-de-datos)
- [Capturas de Pantalla](#-capturas-de-pantalla)
- [Contribuir](#-contribuir)
- [Licencia](#-licencia)

## ✨ Características

### 👥 Gestión de Usuarios
- ✅ Registro con verificación por email
- ✅ Sistema de autenticación seguro
- ✅ Recuperación de contraseñas
- ✅ Roles diferenciados (Administrador, Profesor, Estudiante)

### 📚 Gestión de Tesis
- ✅ Subida de archivos PDF con metadatos
- ✅ Búsqueda avanzada por título, autor, categoría
- ✅ Visualización integrada de PDFs
- ✅ Categorización por áreas de conocimiento
- ✅ Sistema de estados (Aprobada, Pendiente, Rechazada)

### 💬 Sistema Social
- ✅ Comentarios en tiempo real
- ✅ Sistema de favoritos
- ✅ Interacción entre usuarios

### ⚙️ Panel Administrativo
- ✅ Gestión completa de usuarios
- ✅ Aprobación/rechazo de tesis
- ✅ Estadísticas del sistema
- ✅ Generación de reportes

### 🎨 Interfaz de Usuario
- ✅ Diseño responsive (móvil, tablet, escritorio)
- ✅ Interfaz moderna con Bootstrap 5
- ✅ Accesibilidad web (ARIA, HTML semántico)

## 💻 Tecnologías

### Backend
- **PHP 8.2+** - Lenguaje de programación principal
- **MySQL/MariaDB** - Base de datos relacional
- **PDO** - Acceso seguro a base de datos
- **PHPMailer** - Sistema de correos electrónicos

### Frontend
- **HTML5** - Estructura semántica
- **CSS3** - Estilos modernos con flexbox/grid
- **JavaScript ES6+** - Interactividad del cliente
- **Bootstrap 5.3** - Framework CSS responsive
- **FontAwesome** - Iconografía

### Herramientas
- **Composer** - Gestión de dependencias PHP
- **XAMPP** - Entorno de desarrollo local

## 🚀 Instalación

### Prerrequisitos
- PHP 8.2 o superior
- MySQL 8.0 o MariaDB
- Servidor web (Apache/Nginx)
- Composer

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone https://github.com/tu-usuario/repositorio-universitario.git
cd repositorio-universitario
```

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar base de datos**
   - Importar `repositorio.sql` en MySQL
   - Crear base de datos llamada `repositorio`

4. **Configurar conexión a BD**
   - Editar `config/connect_db.php`
   - Configurar credenciales de base de datos

5. **Configurar servidor web**
   - Apuntar DocumentRoot a la carpeta del proyecto
   - Habilitar mod_rewrite si usas Apache

6. **Configurar correo (opcional)**
   - Editar `config/mail.php`
   - Configurar SMTP para envío de emails

## ⚙️ Configuración

### Base de Datos
```sql
-- Importar el archivo SQL
mysql -u root -p repositorio < repositorio.sql
```

### Archivo de Configuración
```php
// config/connect_db.php
$host = 'localhost';
$dbname = 'repositorio';
$username = 'tu_usuario';
$password = 'tu_password';
```

### Configuración de Correo
```php
// config/mail.php
$mail_host = 'smtp.gmail.com';
$mail_username = 'tu-email@gmail.com';
$mail_password = 'tu-password-app';
```

## 📖 Uso

### Para Estudiantes
1. Registrarse en el sistema
2. Buscar tesis por categoría o palabras clave
3. Visualizar y descargar PDFs
4. Comentar en las tesis
5. Marcar tesis como favoritas

### Para Profesores
- Todas las funciones de estudiante
- Subir nuevas tesis
- Gestionar sus proyectos

### Para Administradores
- Todas las funciones anteriores
- Gestionar usuarios del sistema
- Aprobar/rechazar tesis pendientes
- Ver estadísticas del sistema
- Generar reportes

## 🔌 API

### Endpoints Principales

#### Comentarios
```http
GET /controlador/api.php?accion=obtener&id_tesis=1
POST /controlador/api.php
{
  "accion": "agregar",
  "id_tesis": 1,
  "comentario": "Excelente trabajo"
}
```

#### Favoritos
```http
GET /controlador/api.php?accion=favorito_check&id_tesis=1
POST /controlador/api.php
{
  "accion": "favorito_toggle",
  "id_tesis": 1
}
```

### Estructura de Respuesta
```json
{
  "success": true,
  "comentarios": [
    {
      "id": 1,
      "comentario": "Muy buen trabajo",
      "nombre": "Usuario",
      "fecha": "2025-11-06 10:30:00"
    }
  ]
}
```

## 📁 Estructura del Proyecto

```
repositorio/
├── config/                 # Configuraciones
│   ├── connect_db.php      # Conexión BD
│   ├── mail.php           # Config email
│   └── ai.php             # Config IA
├── controlador/           # Controladores MVC
│   ├── api.php           # API REST
│   ├── controladorLogin.php
│   └── ...
├── modelo/               # Modelos de datos
│   ├── modeloTesis.php
│   ├── modeloUsuarios.php
│   └── ...
├── vista/                # Vistas/Templates
│   ├── inicio.php
│   ├── verTesis.php
│   └── ...
├── estilos/              # Archivos CSS
├── js/                   # Scripts JavaScript
├── uploads/              # Archivos subidos
│   ├── tesis/           # PDFs de tesis
│   └── imagenes_tesis/   # Portadas
├── framework/            # Bootstrap y librerías
├── vendor/               # Dependencias Composer
└── repositorio.sql       # Base de datos
```

## 🗄️ Base de Datos

### Tablas Principales
- **usuario** (5 registros) - Gestión de usuarios
- **tesis** (19 registros) - Información de tesis
- **comentarios_tesis** (36 registros) - Sistema de comentarios
- **favoritos_usuario** - Sistema de favoritos
- **categorias** (5 registros) - Áreas de conocimiento
- **autores** (10 registros) - Información de autores

### Relaciones
```sql
tesis → categorias (id_categoria)
tesis → autores (id_autor)
tesis → usuario (id_usuario_sube)
comentarios_tesis → tesis (id_tesis)
favoritos_usuario → tesis (id_tesis)
```

## 📊 Estadísticas del Sistema

- **📚 19 Tesis** almacenadas y categorizadas
- **👥 5 Usuarios** registrados con diferentes roles
- **💬 36 Comentarios** de interacción académica
- **🏷️ 5 Categorías** de conocimiento
- **👨‍🎓 10 Autores** documentados

## 📸 Capturas de Pantalla

### Página de Inicio
![Inicio](docs/screenshots/inicio.png)

### Búsqueda de Tesis
![Búsqueda](docs/screenshots/busqueda.png)

### Visualización de Tesis
![Ver Tesis](docs/screenshots/ver-tesis.png)

### Panel Administrativo
![Admin](docs/screenshots/admin.png)

## 🔒 Seguridad

- **Autenticación:** Sistema de sesiones PHP seguro
- **Autorización:** Control de acceso por roles
- **Sanitización:** Validación y limpieza de datos de entrada
- **Encriptación:** Contraseñas hasheadas con PHP password_hash()
- **Prevención SQL Injection:** Uso de PDO con prepared statements
- **CSRF Protection:** Tokens de validación en formularios

## 🧪 Testing

Para ejecutar las pruebas del sistema:

```bash
# Verificar funcionamiento básico
php -S localhost:8000
```

Navegar a `http://localhost:8000` y probar:
- ✅ Registro de usuario
- ✅ Login/logout
- ✅ Subida de tesis
- ✅ Sistema de comentarios
- ✅ Búsqueda

## 🚀 Deployment

### Servidor Local (XAMPP)
1. Copiar proyecto a `htdocs/repositorio`
2. Importar base de datos
3. Configurar `config/connect_db.php`
4. Acceder via `http://localhost/repositorio`

### Servidor Web
1. Subir archivos via FTP/SSH
2. Configurar base de datos remota
3. Actualizar configuraciones
4. Configurar permisos de carpetas (`uploads/`, `vendor/`)

## 🤝 Contribuir

1. Fork el proyecto
2. Crear una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add: AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abrir un Pull Request

### Roadmap
- [ ] Sistema de calificaciones por estrellas
- [ ] Análisis de plagio
- [ ] API REST completa
- [ ] Dashboard con métricas avanzadas
- [ ] Aplicación móvil nativa

## 📄 Licencia

Este proyecto está bajo la Licencia MIT - ver el archivo [LICENSE](LICENSE) para detalles.

## 👨‍💻 Autor

**Tu Nombre**
- GitHub: [@tu-usuario](https://github.com/tu-usuario)
- Email: tu-email@ejemplo.com

## 🙏 Agradecimientos

- Bootstrap Team por el framework CSS
- PHPMailer contributors
- FontAwesome por los iconos
- Comunidad PHP por la documentación

---

⭐ **¡Dale una estrella al proyecto si te ha sido útil!** ⭐