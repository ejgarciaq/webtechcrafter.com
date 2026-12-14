# WebTechCrafter

Sitio web corporativo de WebTechCrafter, enfocado en presentar servicios de desarrollo web, sistemas a medida, soporte tecnológico y soluciones digitales para negocios en Costa Rica.

El proyecto incluye una página principal, una página de descargas para PixalCatchr y un formulario de contacto procesado con PHP.

## Contenido

- [Requisitos](#requisitos)
- [Inicio rápido](#inicio-rápido)
- [Uso](#uso)
- [Configuración](#configuración)
- [Páginas disponibles](#páginas-disponibles)
- [Pruebas](#pruebas)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Despliegue](#despliegue)
- [Contribución](#contribución)
- [Licencia](#licencia)

## Requisitos

- Navegador web moderno
- PHP 8.0 o superior recomendado
- Servidor web compatible con PHP para probar el formulario de contacto
- Conexión a Internet para Google reCAPTCHA y Font Awesome

El proyecto no utiliza Node.js, npm, Composer ni un proceso de compilación.

## Inicio rápido

```bash
git clone https://github.com/ejgarciaq/webtechcrafter.com.git
cd webtechcrafter.com
php -S 127.0.0.1:8000
```

Abre `http://127.0.0.1:8000/index.html` en el navegador.

> Para abrir una copia local simple también puedes utilizar la extensión Live Server de VS Code. Sin embargo, el formulario de contacto requiere un servidor PHP para enviar los datos.

## Uso

### Página principal

La página principal presenta:

- Información de WebTechCrafter
- Servicios de desarrollo y tecnología
- Paquetes de menús digitales
- Filosofía y propuesta profesional
- Formulario de contacto

Accede desde `index.html`.

### Página de descargas

La página de PixalCatchr presenta las características del programa y enlaces de descarga desde GitHub.

Accede desde `descargas.html`.

### Formulario de contacto

El formulario ubicado en `index.html` envía la información mediante `POST` a `static/enviar.php`.

El backend:

- Verifica el campo anti-spam `honeypot`
- Valida Google reCAPTCHA
- Sanitiza y valida nombre, correo y mensaje
- Envía el mensaje con la función `mail()` de PHP

## Configuración

### Google reCAPTCHA

Configura un sitio reCAPTCHA y reemplaza las claves existentes en los siguientes archivos:

- `index.html`: clave pública del sitio
- `static/enviar.php`: clave privada del servidor

No publiques la clave privada ni la almacenes en el repositorio público.

### Correo electrónico

En `static/enviar.php`, configura:

- Dirección destinataria
- Dominio autorizado en `From`
- Dirección `Reply-To`
- Configuración SMTP o el servicio de correo compatible con `mail()` de PHP

Muchos proveedores de hosting requieren una configuración adicional de correo y no permiten que se utilice `mail()` sin autenticación.

## Páginas disponibles

| Página | Archivo | Función |
|---|---|---|
| Inicio | `index.html` | Presentación y servicios |
| Descargas | `descargas.html` | Información y descarga de PixalCatchr |
| Procesamiento de contacto | `static/enviar.php` | Validación y envío del formulario |

## Pruebas

Actualmente el repositorio no incluye un framework de pruebas ni scripts automatizados.

Antes de publicar cambios, verifica manualmente:

- Navegación de escritorio y móvil
- Menús desplegables
- Enlaces internos y externos
- Formulario de contacto
- Validación de reCAPTCHA
- Carga de imágenes, CSS y JavaScript
- Contraste y legibilidad de botones y textos

Comprobación rápida con servidor local:

```bash
php -S 127.0.0.1:8000
curl -I http://127.0.0.1:8000/index.html
curl -I http://127.0.0.1:8000/descargas.html
```

## Estructura del proyecto

```text
.
├── index.html
├── descargas.html
├── static/
│   ├── css/
│   │   ├── bootstrap.min.css
│   │   └── style.css
│   ├── img/
│   ├── js/
│   │   ├── bootstrap.bundle.min.js
│   │   └── constellations.js
│   └── enviar.php
└── .gitignore
```

## Despliegue

El sitio puede desplegarse en cualquier hosting que sirva HTML y PHP.

Recomendaciones generales:

1. Subir todos los archivos del proyecto.
2. Mantener intacta la estructura de `static/`.
3. Configurar la URL pública en los metadatos Open Graph y Twitter.
4. Registrar las claves de reCAPTCHA para el dominio definitivo.
5. Habilitar y probar el envío de correo.
6. Exigir HTTPS en el dominio.

Dominio configurado en los metadatos: `https://www.webtechcrafter.com/`

## Contribución

Las contribuciones deben mantener:

- HTML semántico y accesible
- Diseño responsive
- Paleta de marca basada en `#011C40` y `#BF7315`
- Separación clara entre estilos personalizados y Bootstrap
- Validación de cambios en escritorio y dispositivos móviles
- No exposición de claves privadas o secretos

Para cambios mayores, abre una rama separada y describe claramente el alcance antes de crear una solicitud de cambios.

## Licencia

No se encontró un archivo de licencia en el repositorio. Antes de redistribuir o reutilizar el proyecto, define y documenta explícitamente la licencia que corresponde.
