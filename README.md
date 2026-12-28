# 🧉 Mates Norestes — Sistema de Gestión Comercial

Sistema web desarrollado en PHP utilizando **CodeIgniter 4**, como proyecto académico para la materia **Taller de Programación I**.

Posteriormente recibió mejoras incrementales orientadas a la seguridad, estabilidad y mantenibilidad, preservando su arquitectura y funcionalidades originales.

La aplicación permite gestionar usuarios, productos, categorías y ventas mediante una interfaz web conectada a una base de datos MySQL. Incluye funcionalidades de catálogo, carrito de compras, autenticación y administración según roles.

---

## 🎥 Demo del sistema
https://youtu.be/FTu_uJ6dmmQ

---

## 🚀 Funcionalidades

- Gestión de usuarios (CRUD y baja lógica).
- Gestión de productos y categorías.
- Catálogo paginado con filtro por categoría.
- Carrito de compras y checkout con medios de pago.
- Registro de ventas e historial de compras por cliente.
- Autenticación y control de acceso basado en roles.
- Gestión de consultas de clientes y visitantes.

---

## 👥 Roles del sistema

### 🔹 Visitante
- Acceso a información pública y catálogo.
- Envío de consultas mediante el formulario de contacto.

### 🔹 Cliente
- Registro e inicio de sesión.
- Administración del carrito de compras.
- Selección de medios de pago.
- Consulta del historial de compras.

### 🔹 Administrador
- Gestión de productos, categorías y usuarios.
- Visualización de ventas por fecha y detalle.
- Gestión y respuesta de consultas.

---

## 🛠️ Tecnologías utilizadas

- PHP 8.1+ (verificado con PHP 8.2.12).
- CodeIgniter 4.
- MySQL (InnoDB).
- Bootstrap 5.
- HTML5, CSS3 y JavaScript.
- XAMPP (entorno de desarrollo local).

---

## ⚙️ Instalación y ejecución local

### Requisitos

- PHP compatible con la versión de CodeIgniter utilizada.
- Composer.
- MySQL.
- XAMPP o un entorno equivalente.

### 1. Clonar el repositorio

```bash
git clone https://github.com/prisrodriguezz/sistema-gestion-tiendamate.git
cd sistema-gestion-tiendamate
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar el entorno

- Copiar `.env.example` y renombrar el archivo a `.env`.
- Configurar los parámetros de entorno y conexión a la base de datos.

Ejemplo de configuración local:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = bd_rodriguez_priscila
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

### 4. Configurar la base de datos

- Iniciar MySQL desde XAMPP.
- Crear la base de datos `bd_rodriguez_priscila` con codificación `utf8mb4`.
- Importar el archivo `database/bd_rodriguez_priscila.sql` desde phpMyAdmin.

Si se utiliza un dump anterior que no contiene las últimas modificaciones del esquema, ejecutar las migraciones pendientes:

```bash
php spark migrate
```

### 5. Ejecutar el proyecto

```bash
php spark serve
```

Acceder desde:

`http://localhost:8080/`

En Windows, si PHP no está agregado al PATH, se puede utilizar su ruta absoluta:

```powershell
& "C:\xampp\php\php.exe" spark serve
```

### 6. Ejecutar pruebas automatizadas

```bash
vendor/bin/phpunit
```

Las pruebas incorporadas cubren filtros de autenticación y autorización, además de funcionalidades auxiliares de validación.

---

## 🔐 Acceso de demostración

El proyecto cuenta con un usuario administrador para pruebas locales:

- **Usuario:** `admin`
- **Contraseña:** `admin`

También es posible crear usuarios desde el formulario de registro, con rol de cliente. Estas credenciales son exclusivamente de demostración.

---

## 📁 Estructura del proyecto

| Directorio | Descripción |
|---|---|
| `app/` | Aplicación MVC: controladores, modelos, vistas, filtros y migraciones. |
| `Cart/` | Librería de carrito de compras. |
| `public/` | Punto de entrada, recursos estáticos y archivos públicos. |
| `writable/` | Archivos temporales, sesiones, caché y logs. |
| `database/` | Scripts de base de datos. |
| `tests/` | Pruebas automatizadas PHPUnit. |
| `docs/` | Documentación del sistema (ERS). |

---

## 🔧 Mejoras técnicas incorporadas

A partir del desarrollo original se realizó una revisión y mejora incremental del código, manteniendo CodeIgniter 4, la arquitectura MVC y las funcionalidades existentes.

**Estabilidad funcional**
- Corrección de errores en la vista del carrito y en las rutas del catálogo.
- Unificación de la ubicación de imágenes subidas.
- Corrección de problemas de carga de archivos y mensajes de sesión.
- Corrección de incompatibilidades de nombres de directorios en entornos sensibles a mayúsculas y minúsculas.

**Seguridad**
- Corrección del control de acceso a rutas administrativas.
- Regeneración del identificador de sesión durante el inicio de sesión.
- Activación de protección CSRF y adaptación de formularios y acciones mutadoras a POST.
- Escape de salidas dinámicas mediante `esc()` para prevenir vulnerabilidades XSS.

**Integridad de compras y base de datos**
- Validación del carrito y del medio de pago en el servidor.
- Implementación de transacciones durante el registro de compras.
- Actualización atómica del stock de productos.
- Migraciones incrementales para mejorar la precisión de importes, incorporar restricciones `UNIQUE` y registrar información de los medios de pago.

**Mantenibilidad**
- Unificación de la herencia de controladores mediante `BaseController`.
- Centralización del renderizado de vistas.
- Eliminación de validaciones y lógica duplicada.
- Limpieza de código y configuración del proyecto.

**Testing y portabilidad**
- Incorporación de pruebas unitarias para filtros de autenticación y autorización y funciones auxiliares de validación.
- Mejoras en la organización de archivos y documentación.
- Preservación de directorios necesarios para el funcionamiento mediante `.gitkeep`.

---