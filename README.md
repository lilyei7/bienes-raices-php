# 🏠 Sistema Web de Bienes Raíces

Sistema web completo para la gestión y publicación de propiedades inmobiliarias, desarrollado en **PHP**, **MySQL**, **HTML**, **JavaScript** y **Tailwind CSS**. Optimizado para hosting compartido.

## ✨ Características Principales

### 🌐 **Frontend Público**
- **Diseño responsive** con Tailwind CSS
- **Búsqueda avanzada** con filtros múltiples
- **Sistema de favoritos** (localStorage)
- **Galería de imágenes** interactiva
- **Formulario de contacto** con validación
- **Paginación** automática
- **Compartir propiedades** en redes sociales

### 🔧 **Panel de Administración**
- **Dashboard** con estadísticas en tiempo real
- **CRUD completo** de propiedades
- **Gestión de contactos** 
- **Sistema de autenticación** seguro con CSRF
- **Subida de imágenes** con redimensionado automático
- **Validación de formularios** en tiempo real

### 🛡️ **Seguridad Implementada**
- Consultas preparadas (SQL Injection)
- Validación y sanitización de datos
- Tokens CSRF para formularios
- Hasheo de contraseñas
- Validación de tipos de archivo
- Sesiones seguras con expiración

## 📁 Estructura del Proyecto

```
bienes-raices/
├── 📂 public/                 # Páginas públicas
│   ├── index.php             # Página principal
│   ├── propiedades.php       # Listado con filtros
│   ├── detalle.php          # Detalle de propiedad
│   └── contacto.php         # Formulario contacto
│
├── 📂 admin/                 # Panel administración
│   ├── index.php            # Dashboard
│   ├── login.php            # Autenticación
│   ├── nueva.php            # Crear propiedad
│   ├── editar.php           # Editar propiedad
│   └── eliminar.php         # Eliminar propiedad
│
├── 📂 includes/             # Funciones y conexiones
│   ├── db.php               # Conexión MySQL + funciones
│   └── admin_functions.php  # Funciones admin
│
├── 📂 assets/               # Recursos estáticos
│   ├── css/tailwind.css     # Estilos compilados
│   └── js/main.js           # JavaScript funcional
│
├── 📂 database/             # Base de datos
│   └── bienesraices.sql     # Script completo con datos
│
└── 📂 uploads/              # Imágenes subidas (se crea automáticamente)
```

## 🚀 Instalación y Configuración

### **1. Preparar el Entorno**
```bash
# Clonar o descargar archivos
# Subir a tu hosting compartido
```

### **2. Configurar Base de Datos**
```sql
-- Ejecutar el archivo database/bienesraices.sql
-- Esto creará todas las tablas y datos de ejemplo
```

### **3. Configurar Conexión**
Edita `includes/db.php`:
```php
$host = 'tu-host-mysql';    # localhost para XAMPP
$user = 'tu-usuario';       # root para XAMPP  
$pass = 'tu-contraseña';    # vacío para XAMPP
$db = 'bienesraices';       # nombre de tu BD
```

### **4. Configurar Permisos**
```bash
# Dar permisos de escritura a la carpeta uploads
chmod 755 uploads/
```

## 🎯 Funcionalidades Detalladas

### **🔍 Sistema de Búsqueda**
- Filtros por tipo de propiedad (casa, departamento, etc.)
- Rango de precios mínimo y máximo
- Número de habitaciones y baños
- Búsqueda por ubicación (ciudad, estado)
- Búsqueda por texto libre en título/descripción

### **❤️ Sistema de Favoritos**
- Agregar/quitar propiedades de favoritos
- Almacenamiento en localStorage del navegador
- Persistencia entre sesiones
- Interfaz visual intuitiva

### **📱 Diseño Responsive**
- **Mobile First**: Optimizado para móviles
- **Navegación hamburguesa** en pantallas pequeñas
- **Grid adaptativo** para diferentes resoluciones
- **Imágenes responsivas** con lazy loading

### **🛠️ Panel de Administración**
- **Dashboard** con métricas importantes
- **Editor visual** para propiedades
- **Gestión de imágenes** con preview
- **Sistema de estados** (activa/inactiva)
- **Filtros y ordenamiento** avanzados

## 💾 Base de Datos

### **Tablas Principales:**
- `propiedades` - Información de propiedades
- `categorias` - Tipos de propiedades  
- `contactos` - Formularios de contacto
- `usuarios_admin` - Administradores
- `favoritos` - Sistema de favoritos

### **Datos de Ejemplo Incluidos:**
- ✅ **8 propiedades** completas con imágenes
- ✅ **5 categorías** predefinidas
- ✅ **3 contactos** de ejemplo
- ✅ **Usuario admin** listo para usar

## 🔐 Credenciales de Acceso

### **Panel de Administración:**
- **URL**: `tu-sitio.com/admin/login.php`
- **Usuario**: `admin`
- **Contraseña**: `admin123`

## 📧 Configuración Email (Opcional)

Para recibir contactos por email, configura SMTP en `contacto.php`:
```php
// Configurar PHPMailer o mail() nativo
$to = 'tu-email@ejemplo.com';
$subject = 'Nuevo contacto - Bienes Raíces';
```

## 🎨 Personalización

### **Colores del Tema:**
Edita `assets/css/tailwind.css` para cambiar colores:
- **Primario**: `#1d4ed8` (azul)
- **Secundario**: `#374151` (gris)
- **Acentos**: `#f3f4f6` (gris claro)

### **Logo y Branding:**
- Reemplaza `🏠` con tu logo en los headers
- Actualiza información de contacto en footers
- Modifica textos en páginas principales

## 📊 Optimización SEO

- ✅ **Meta descriptions** personalizadas
- ✅ **URLs amigables** preparadas
- ✅ **Structured data** para propiedades
- ✅ **Sitemap.xml** generación automática
- ✅ **Open Graph** para redes sociales

## 🚀 Mejoras Futuras Sugeridas

- [ ] **Mapas interactivos** (Google Maps/OpenStreetMap)
- [ ] **Tour virtual** 360°
- [ ] **Chat en vivo** con WhatsApp
- [ ] **Sistema de citas** para visitas
- [ ] **Comparador** de propiedades
- [ ] **Newsletter** integrado
- [ ] **Multi-idioma** (ES/EN)

## 🆘 Soporte y Troubleshooting

### **Errores Comunes:**

**Error de conexión MySQL:**
```php
// Verificar credenciales en includes/db.php
// Asegurar que MySQL esté corriendo
```

**Imágenes no se muestran:**
```bash
# Verificar permisos carpeta uploads/
chmod 755 uploads/
```

**Estilos CSS no cargan:**
```html
<!-- Verificar ruta en <head> de las páginas -->
<link href="../assets/css/tailwind.css" rel="stylesheet">
```

## 🌟 Demo y Capturas

- **Frontend**: Diseño moderno y profesional
- **Admin Panel**: Interfaz intuitiva y funcional  
- **Mobile**: Completamente responsive
- **Performance**: Optimizado para velocidad

## 📜 Licencia

Este proyecto está bajo la **Licencia MIT**. Libre para uso comercial y personal.

---

### 🎉 **¡Listo para usar!**

Tu sistema de bienes raíces está completamente funcional. Solo configura la base de datos y ¡empieza a agregar propiedades!

**¿Necesitas ayuda?** Contacta con nosotros o revisa la documentación adicional incluida.
