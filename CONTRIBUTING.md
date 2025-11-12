# 🤝 Guía de Contribución

¡Gracias por tu interés en contribuir al Repositorio Digital Universitario! Esta guía te ayudará a comenzar.

## 📋 Tabla de Contenido

- [Cómo Contribuir](#cómo-contribuir)
- [Reportar Bugs](#reportar-bugs)
- [Sugerir Características](#sugerir-características)
- [Desarrollo Local](#desarrollo-local)
- [Estándares de Código](#estándares-de-código)
- [Proceso de Pull Request](#proceso-de-pull-request)

## 🚀 Cómo Contribuir

### 1. Fork del Repositorio
```bash
# Clonar tu fork
git clone https://github.com/TU-USUARIO/repositorio-universitario.git
cd repositorio-universitario

# Agregar upstream
git remote add upstream https://github.com/repositorio-original/repositorio-universitario.git
```

### 2. Crear una Rama
```bash
# Crear rama para tu característica
git checkout -b feature/nueva-caracteristica

# O para arreglar un bug
git checkout -b bugfix/nombre-del-bug
```

### 3. Realizar Cambios
- Sigue los estándares de código
- Agrega pruebas si es necesario
- Actualiza la documentación

### 4. Commit y Push
```bash
git add .
git commit -m "Add: descripción clara del cambio"
git push origin feature/nueva-caracteristica
```

### 5. Crear Pull Request
- Ve a GitHub y crea un Pull Request
- Describe claramente los cambios
- Referencia issues relacionados

## 🐛 Reportar Bugs

### Antes de Reportar
- ✅ Busca en issues existentes
- ✅ Verifica que sea reproducible
- ✅ Prueba en la última versión

### Template de Bug Report
```markdown
**Descripción del Bug**
Descripción clara y concisa del problema.

**Pasos para Reproducir**
1. Ir a '...'
2. Hacer clic en '...'
3. Ver error

**Comportamiento Esperado**
Lo que esperabas que pasara.

**Screenshots**
Si aplica, agregar capturas de pantalla.

**Entorno**
- OS: [e.g., Windows 10]
- Navegador: [e.g., Chrome 91]
- PHP: [e.g., 8.2]
- MySQL: [e.g., 8.0]
```

## 💡 Sugerir Características

### Template de Feature Request
```markdown
**¿Tu solicitud está relacionada con un problema?**
Descripción clara del problema.

**Describe la solución que te gustaría**
Descripción clara de lo que quieres que pase.

**Describe alternativas consideradas**
Cualquier solución alternativa que hayas considerado.

**Contexto adicional**
Cualquier otro contexto o capturas de pantalla.
```

## 💻 Desarrollo Local

### Prerrequisitos
- PHP 8.2+
- MySQL 8.0+
- Composer
- XAMPP/WAMP/LAMP

### Configuración
```bash
# Instalar dependencias
composer install

# Configurar base de datos
mysql -u root -p < repositorio.sql

# Configurar ambiente
cp config/connect_db.example.php config/connect_db.php
# Editar credenciales de BD
```

### Estructura de Desarrollo
```
repositorio/
├── config/          # Configuraciones
├── controlador/     # Controladores MVC
├── modelo/         # Modelos de datos
├── vista/          # Vistas/Templates
├── estilos/        # CSS
├── js/            # JavaScript
└── uploads/       # Archivos subidos
```

## 📝 Estándares de Código

### PHP
```php
<?php
// Usar PSR-12 coding standard
class NombreClase
{
    private $propiedad;
    
    public function metodoEjemplo(): string
    {
        return $this->propiedad;
    }
}
```

### JavaScript
```javascript
// Usar ES6+
const funcionEjemplo = async (parametro) => {
    try {
        const resultado = await fetch('/api/endpoint');
        return resultado.json();
    } catch (error) {
        console.error('Error:', error);
    }
};
```

### CSS
```css
/* Usar BEM methodology */
.componente {
    /* Propiedades */
}

.componente__elemento {
    /* Propiedades */
}

.componente--modificador {
    /* Propiedades */
}
```

## 🔄 Proceso de Pull Request

### Checklist antes de PR
- [ ] El código pasa todas las pruebas
- [ ] Se agregaron pruebas para nuevas características
- [ ] La documentación está actualizada
- [ ] Los commits tienen mensajes descriptivos
- [ ] Se siguieron los estándares de código

### Revisión de Código
- Será revisado por mantenedores
- Se pueden solicitar cambios
- Una vez aprobado, será merged

### Tipos de Commits
```
feat: nueva característica
fix: corrección de bug
docs: cambios en documentación
style: cambios de formato
refactor: refactorización de código
test: agregar o corregir pruebas
chore: cambios en build/tools
```

## 🏷️ Etiquetas de Issues

- `bug` - Algo no funciona
- `enhancement` - Nueva característica
- `documentation` - Mejoras en docs
- `good first issue` - Bueno para principiantes
- `help wanted` - Se necesita ayuda
- `question` - Pregunta o discusión

## 📞 Contacto

¿Tienes preguntas? ¡Contáctanos!

- 📧 Email: repositorio@universidad.edu
- 💬 Discord: [Servidor del Proyecto]
- 🐦 Twitter: [@repositorio_edu]

## 📄 Licencia

Al contribuir, aceptas que tus contribuciones serán licenciadas bajo la Licencia MIT.

---

¡Gracias por contribuir al Repositorio Digital Universitario! 🎓