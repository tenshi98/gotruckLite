# GoTruck Lite - Core Engine Modular

Una arquitectura backend modular, escalable y de alto rendimiento construida en PHP puro. Diseñada como un motor core para aplicaciones web modernas, implementando un sistema MVC desacoplado, autenticación JWT avanzada, un motor de plantillas dinámico y una capa de persistencia flexible.

## Tabla de Contenidos
1. [Tecnologías utilizadas](#tecnologías-utilizadas)
2. [Características Principales](#características-principales)
3. [Requisitos del Sistema](#requisitos-del-sistema)
4. [Estructura del Proyecto](#estructura-del-proyecto)
5. [Arquitectura del Motor (Core)](#arquitectura-del-motor-core)
6. [Guía de Desarrollo](#guía-de-desarrollo)
7. [Seguridad y Auditoría](#seguridad-y-auditoría)
8. [Ejemplos de Uso](#ejemplos-de-uso)

---

## Tecnologías utilizadas
*   **PHP 8.x (Nativo):** Lógica de alto rendimiento sin sobrecarga de frameworks pesados.
*   **JWT (JSON Web Tokens):** Autenticación robusta y segura (HS256) con gestión de Blacklist.
*   **Template Engine (Custom):** Sistema de renderizado dinámico (`TemplateRenderer`) con soporte para layouts (Headers/Footers).
*   **QueryBuilder Pro:** Capa de abstracción de base de datos avanzada para consultas fluidas y seguras.
*   **Router HTTP:** Enrutador a medida basado en Regex con soporte para Middlewares.

## Características Principales
*   **Arquitectura Modular:** Separación clara por dominios en `app/modules/` (users, items, main, etc).
*   **BaseController DRY:** Los controladores heredan funcionalidades core como `$this->request`, `$this->dbpush` y `$this->showVista()`.
*   **Sistema de Middlewares:** Capa defensiva activa (`auth`, `rate_limit`) que intercepta peticiones antes de instanciar controladores.
*   **Auditoría Transaccional:** Logger desatendido que registra cambios sensibles (CREATE, UPDATE, DELETE) con UID de usuario.
*   **Rate Limiting Defensivo:** Protección contra fuerza bruta con bloqueos temporales por IP.
*   **Autocarga PSR-4:** Gestión automática de clases para un desarrollo fluido.

---

## Estructura del Proyecto

```text
gotruckLite/
├── app/
│   ├── class/                # Clases de soporte adicionales
│   ├── core/                 # Componentes Nucleares
│   │   ├── QueryBuilder.php  # Abstracción de BD
│   │   ├── Request.php       # Manejo de entrada sanitizada
│   │   ├── Response.php      # Salida JSON estandarizada
│   │   ├── TemplateRenderer.php # Motor de vistas
│   │   ├── UserAuth.php      # Lógica JWT y Sesiones
│   │   └── Utils.php         # Helpers de utilidad
│   ├── functions/            # Funciones globales del sistema
│   ├── modules/              # Módulos de Negocio
│   │   ├── items/            # CRUD de Items
│   │   ├── main/             # Lógica principal y maquetas
│   │   └── users/            # Gestión de usuarios y Auth
│   ├── system/               # Sistema de Control
│   │   ├── API.php           # Punto de entrada de lógica API
│   │   ├── AuditLogger.php   # Registro de auditoría
│   │   ├── BaseController.php # Clase madre de controladores
│   │   └── RateLimiter.php   # Control de tráfico
│   ├── templates/            # Layouts (Headers, Footers)
│   ├── ui/                   # Vistas y componentes de interfaz
│   ├── Configs.php           # Configuración global
│   ├── MenuConfig.php        # Configuración de menús dinámicos
│   └── Routes.php            # Definición centralizada de rutas
├── public/
│   ├── index.php             # Front-Controller único
│   └── assets/               # Recursos estáticos (CSS, JS, Img)
└── security/
    ├── audit.log             # Logs de operaciones
    ├── error.log             # Logs de errores internos
    └── rate_limit.json       # Persistencia de bloqueos
```

---

## Arquitectura del Motor (Core)

### Front Controller (`public/index.php`)
Toda petición es capturada por este archivo, el cual inicializa el autoloader, carga las configuraciones y despacha la ruta solicitada a través del motor de rutas.

### BaseController y Vistas
Los controladores extienden de `BaseController`, permitiendo renderizar vistas fácilmente:
```php
$this->showVista(1, 'ruta/a/la/vista.php', $datos);
```
El sistema soporta diferentes tipos de layouts (Guest, User, Printer, Error, Modal) seleccionables mediante el primer parámetro.

### QueryBuilder
Permite interactuar con la base de datos de forma segura y legible:
```php
$this->dbpush->table('usuarios')->where('id', 1)->get();
```

---

## Guía de Desarrollo

### 1. Crear un Nuevo Módulo
Crea la estructura dentro de `app/modules/mi_modulo/controllers/`.

### 2. Definir un Controlador
```php
class MiController extends BaseController {
    public function index() {
        $data = ['titulo' => 'Hola Mundo'];
        $this->showVista(1, __DIR__ . '/../views/index.php', $data);
    }
}
```

### 3. Registrar la Ruta
En `app/Routes.php`, añade tu endpoint:
```php
addRoute('GET', '/mi-ruta', 'modules/mi_modulo/controllers/MiController', 'index', ['auth']);
```

---

## Seguridad y Auditoría

*   **JWT Auth:** Las rutas con el middleware `auth` requieren un token válido en el header `Authorization`.
*   **Audit Log:** Todas las acciones críticas se guardan en `security/audit.log` incluyendo quién, cuándo y qué se modificó.
*   **Anti-Brute Force:** El `RateLimiter` bloquea IPs tras exceder el límite de intentos configurado en `Configs.php`.

---

## Ejemplos de Uso

### Autenticación (Login)
**POST** `/api/login`
```json
{
  "username": "admin",
  "password": "..."
}
```

### CRUD de Items (Protegido)
*   **GET** `/api/items`: Listado completo.
*   **POST** `/api/items`: Crear nuevo (JSON body).
*   **PUT** `/api/items/{id}`: Actualizar.
*   **DELETE** `/api/items/{id}`: Eliminar.

---
> Proyecto desarrollado bajo estándares de limpieza de código y arquitectura modular.

