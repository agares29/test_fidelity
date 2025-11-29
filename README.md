# Requisitos

Para instalar y ejecutar este proyecto necesitas:

- PHP >= 8.2
  - Extensiones: pdo, mbstring, openssl, tokenizer, xml, ctype, json, bcmath, fileinfo
- Composer (versión 2.x)
- MySQL
- Node.js (recomendado: versión 22.18.0)
- npm (recomendado: versión 10.9.3)

# Stack utilizado

Este proyecto utiliza el siguiente stack tecnológico:

- Laravel 12
- Inertia.js
- Vue.js
- MySQL

# Preparación del ambiente

Antes de empezar con la instalación, se debe tener una base de datos en MySQL para el proyecto. Los datos de conexión a la base se deberán configurar en el archivo .env que se crea en el punto 3 de la instalación. Las variables que deben configurarse son las siguientes:

```
DB_DATABASE=nombre_de_tu_base_de_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

Además, se deben configurar las siguientes variables para la integración con los WS de  Fidelity. Son los datos que me proporcionaron en el PDF de la prueba, de cualquier manera estan en el correo del confirmacion para copiar y pegar:

```
TESTFIDELY_GENERAL_URL=
TESTFIDELY_CUSTOMER_AREA_URL=
TESTFIDELY_SERIAL_NUMBER=
TESTFIDELY_USERNAME=
TESTFIDELY_PASSWORD=

API_USERNAME=
API_PASSWORD=
```

# Instalación y ejecución

Después de clonar el proyecto, hay que moverse dentro de la carpeta del proyecto para ejecutar los comandos que se listan a continuación.

## Entorno de desarrollo

1. Instalar dependencias PHP:
   ```bash
   composer install
   ```
2. Instalar dependencias JavaScript:
   ```bash
   npm install
   ```
3. Generar archivo .env:
   ```bash
   cp .env.example .env
   ```
4. Configurar variables de entorno en el .env (DB, URLs y Credenciales Fidelity).
5. Generar key del proyecto:
   ```bash
   php artisan key:generate
   ```
6. Ejecutar migraciones y seeders:
   ```bash
   php artisan migrate --seed
   ```
7. Compila los assets:
   ```bash
   npm run dev
   ```
8. Inicia el servidor de desarrollo:
   ```bash
   php artisan serve
   ```

Para ver la aplicación, accede a la URL que se muestra en la consola después de ejecutar `php artisan serve`. Generalmente es:

```
http://127.0.0.1:8000
```

pero puede variar según los puertos que se estén utilizando.
