# Arquitectura en Capas: Registro de Clientes

He creado una aplicación simple pero elegante siguiendo los principios de arquitectura en capas (N-Tier).

## Estructura del Proyecto

1.  **Capa de Presentación (Frontend):**
    *   `index.html`: Estructura semántica.
    *   `style.css`: Diseño premium (glassmorphism).
    *   `app.js`: Lógica de cliente y Fetch API.
2.  **Capa de Aplicación/Lógica (Backend):**
    *   `api/customers.php`: Endpoint API en PHP.
3.  **Capa de Datos (Persistencia):**
    *   `api/db.php`: Conexión PDO y auto-inicialización.
    *   `schema.sql`: Estructura SQL.

## Cómo Ejecutarlo

1.  Abre **XAMPP Control Panel**.
2.  Inicia **Apache** y **MySQL**.
3.  Ve a `http://localhost/VENTAS` en tu navegador.
