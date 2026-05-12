# JaceFit — Plataforma Web de Gimnasio

> ⚠️ **Accede siempre desde** → **https://jacefit.com**
> La plataforma usa PHP y MySQL en la nube. Abrir los archivos HTML directamente desde el ordenador no funcionará correctamente.

---

## ¿Qué es JaceFit?

JaceFit es una plataforma web integral para un gimnasio moderno que digitaliza todos sus servicios en un único portal online. Permite a los usuarios registrarse, comprar productos, reservar clases, gestionar su suscripción y mucho más.

---

## Funcionalidades principales

- **Tienda online** — catálogo de 16 productos (suplementos y material deportivo) con carrito de compras
- **Sistema de reservas** — integrado con Cal.com para reservar clases con monitores
- **Suscripciones** — tres planes disponibles: Mensual, Trimestral y Anual
- **Panel de usuario** — gestión de datos personales, dirección, contraseña, pedidos y favoritos
- **Favoritos** — guardar productos para consultarlos después
- **Blog** — artículos sobre fitness, nutrición y bienestar
- **Panel de administración** — gestión de usuarios y productos

---

## Tecnologías utilizadas

| Capa          | Tecnología                           |
| ------------- | ------------------------------------ |
| Frontend      | HTML5, CSS3, JavaScript, Bootstrap 5 |
| Backend       | PHP nativo, PDO                      |
| Base de datos | MySQL                                |
| Hosting       | WebHostMost                          |
| Dominio       | IONOS — jacefit.com                  |
| Reservas      | Cal.com                              |
| Newsletter    | Brevo                                |

---

## Credenciales de prueba

| Rol           | Email             | Contraseña |
| ------------- | ----------------- | ---------- |
| Cliente       | user1@gmail.com   | 123456aB.  |
| Administrador | admin@jacefit.com | Admin1234! |

---

## Estructura del proyecto

```
JaceFit/
├── docs/
│   ├── JaceFit_Manual_Instalacion.pdf
│   ├── JaceFit_Manual_Usuario.pdf
│   └── jacefit.sql
├── admin/
├── componentes/
├── css/
├── js/
├── php/
├── imagenes/
└── index.html
```

**docs/** — documentación del proyecto: manuales PDF y script SQL de la base de datos  
**admin/** — panel de administración  
**componentes/** — menú y footer reutilizables  
**php/** — backend PHP con toda la lógica del servidor  
**js/** — scripts JavaScript del frontend

---

## Documentación

En la carpeta `/docs` encontrarás:

- 📄 **JaceFit_Manual_Instalacion.pdf** — requisitos del sistema, credenciales de acceso, configuración de la base de datos, instalación en local con XAMPP o PHP built-in y procedimiento de actualización
- 📄 **JaceFit_Manual_Usuario.pdf** — guía paso a paso de todas las funcionalidades desde el punto de vista del usuario
- 🗄️ **jacefit.sql** — script SQL para crear e inicializar la base de datos en local

---

## Instalación en local (resumen)

1. Clona el repositorio

```bash
git clone https://github.com/Elenav95/JaceFit.git
cd JaceFit
```

2. Importa `docs/jacefit.sql` en phpMyAdmin

3. Configura `php/conexion.php`:

```php
$servidor   = "localhost";
$usuario    = "root";
$password   = "ver contraseña en el manual de instalación";
$base_datos = "jacefit";
```

4. Inicia el servidor:

```bash
php -S localhost:8000
```

> Para instrucciones detalladas consulta **JaceFit_Manual_Instalacion.pdf**

---

## Aplicación desplegada

🌐 **https://jacefit.com**
