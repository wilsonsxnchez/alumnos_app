# Alumnos App

Aplicación web desarrollada en **Laravel 12** para gestionar usuarios con roles simples (administrador, docente, alumno).  

---

## Requisitos
- PHP >= 8.x
- Composer
- MySQL
- Node.js + npm (si se usan assets de Laravel Mix)
- Git

---

## Instalación

1. Clonar el proyecto:
```bash
git clone https://github.com/wilsonsxnchez/alumnos_app.git
cd alumnos_app

# Usuario administrador por defecto

Email: admin@gmail.com
Contraseña: 12345

Este usuario tiene permisos para ver todos los usuarios y administrar roles.

# Uso

Acceder a /login para iniciar sesión.
El administrador puede ver y gestionar todos los usuarios.
Los alumnos pueden acceder y modificar solo su perfil.