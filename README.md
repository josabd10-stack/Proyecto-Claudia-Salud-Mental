# 🧠 Tu Bienestar

Sitio web informativo sobre **salud mental en la adolescencia**, hecho con **PHP**, **MySQL**, **HTML**, **CSS** y **JavaScript**. Ofrece información, recursos y líneas de ayuda para estudiantes, y se puede publicar en Internet con **ngrok**.

> Proyecto escolar de la especialidad de Programación del CECyTE Oaxaca.

---

## 📑 Contenido

- [Características](#-características)
- [Tecnologías](#-tecnologías)
- [Estructura del proyecto](#-estructura-del-proyecto)
- [Base de datos](#-base-de-datos)
- [Instalación](#-instalación)
- [Publicar con ngrok](#-publicar-con-ngrok)
- [Personalizar imágenes y contenido](#-personalizar-imágenes-y-contenido)
- [Páginas del sitio](#-páginas-del-sitio)
- [Documentación del código](#-documentación-del-código)
- [Subir el proyecto a GitHub](#-subir-el-proyecto-a-github)
- [Autores](#-autores)
- [Aviso importante](#-aviso-importante)

---

## ✨ Características

- Diseño sencillo y adaptable a celular, con fondo blanco y paleta de verdes.
- **10 páginas de información** (Ansiedad, Estrés escolar, Depresión, Sueño y hábitos, Bullying, Adicciones, Respiración guiada, Relajación, Videos y Recomendaciones) generadas con una sola plantilla.
- Contenido de temas, recursos y contactos **leído desde MySQL**.
- **Formulario de ayuda** que guarda los mensajes en la base de datos con consultas preparadas.
- **Calculadora de IMC** en JavaScript.
- Imágenes configurables desde el código, en cualquier formato (`.jpg`, `.png`, `.webp`, etc.).
- Código documentado con **DocBlocks**.

## 🛠️ Tecnologías

| Tecnología | Uso |
| --- | --- |
| PHP 8 | Lógica del sitio y conexión a la base de datos |
| MySQL / MariaDB | Almacenamiento de temas, recursos, contactos y mensajes |
| HTML5 y CSS3 | Estructura y diseño |
| JavaScript | Calculadora de IMC |
| XAMPP | Servidor Apache y MySQL en local |
| MySQL Workbench | Diseño de tablas y diagrama |
| Visual Studio Code | Editor de código |
| ngrok | Enlace público seguro (HTTPS) |

## 📂 Estructura del proyecto

```
salud_mental/
├── index.php            # Inicio
├── aprender.php         # Lista de temas
├── recursos.php         # Lista de recursos
├── salud-fisica.php     # Calculadora de IMC y hábitos
├── ayuda.php            # Líneas de ayuda y formulario
├── tema.php             # Plantilla de cada tema o recurso
├── contenido.php        # Textos e imágenes de cada tema
├── imagenes.php         # Miniaturas de Inicio y Recursos
├── conexion.php         # Conexión a MySQL y funciones auxiliares
├── header.php           # Encabezado común
├── footer.php           # Pie de página común
├── style.css            # Estilos
├── base_datos.sql       # Estructura y datos iniciales
└── img/                 # Imágenes del sitio
```

## 🗄️ Base de datos

La base se llama `salud_mental` y tiene cuatro tablas:

| Tabla | Contenido |
| --- | --- |
| `temas` | Temas de la sección Aprende (título, descripción, icono, destacado) |
| `recursos` | Elementos de la sección Recursos |
| `contactos` | Formas de contacto de la página Ayuda |
| `solicitudes_ayuda` | Mensajes enviados desde el formulario de Ayuda |

> La columna `imagen` de `temas` y `recursos` ya no se usa: las imágenes se configuran en `imagenes.php`.

## 🚀 Instalación

### Requisitos

- [XAMPP](https://www.apachefriends.org/) (Apache y MySQL)
- [MySQL Workbench](https://www.mysql.com/products/workbench/) (opcional)
- [Visual Studio Code](https://code.visualstudio.com/)

### Pasos

1. **Descarga o clona** el repositorio.
2. Copia la carpeta del proyecto a `C:\xampp\htdocs\` con el nombre `salud_mental`.
3. Abre el **Panel de Control de XAMPP** y pulsa **Start** en **Apache** y **MySQL**.
4. **Crea la base de datos** con una de estas opciones:
   - En **MySQL Workbench**: `File > Open SQL Script`, elige `base_datos.sql` y pulsa el rayo (**Execute**).
   - En **phpMyAdmin** (`http://localhost/phpmyadmin`): pestaña **Importar**, elige `base_datos.sql` y pulsa **Continuar**.
5. Revisa que `conexion.php` coincida con tu configuración:

   ```php
   $conexion = new mysqli("localhost", "root", "", "salud_mental", 3306);
   ```

6. Abre el sitio en el navegador:

   ```
   http://localhost/salud_mental/
   ```

   Si tu Apache usa otro puerto, agrégalo: `http://localhost:8080/salud_mental/`.

## 🌐 Publicar con ngrok

1. Crea una cuenta en [ngrok](https://ngrok.com/) y vincula tu token (solo una vez por computadora):

   ```
   ngrok config add-authtoken TU_TOKEN
   ```

2. Con Apache encendido, abre la terminal de Visual Studio Code y ejecuta:

   ```
   ngrok http 80
   ```

3. Copia la dirección **https** de la línea `Forwarding` y agrégale la carpeta del proyecto:

   ```
   https://tu-dominio.ngrok-free.dev/salud_mental/
   ```

4. Ábrela desde cualquier navegador o celular. Si aparece un aviso de ngrok, pulsa **Visit Site**.

> ⚠️ No cierres la terminal mientras necesites el enlace. Si reinicias ngrok, la dirección puede cambiar. **Nunca subas tu authtoken a GitHub.**

## 🖼️ Personalizar imágenes y contenido

| Qué cambiar | Dónde |
| --- | --- |
| Dos imágenes de cada tema | `contenido.php` (campos `img1` e `img2`) |
| Miniaturas de Inicio y Recursos | `imagenes.php` |
| Imagen de cabecera de cada página | En cada `.php`, en la llamada `imagen("archivo")` |
| Logo | `header.php` |
| Textos de los temas | `contenido.php` |
| Contactos, temas y recursos | Tablas de la base de datos |

Los archivos de imagen deben estar en la carpeta `img/` y su nombre debe coincidir exactamente con el escrito en el código.

## 🧭 Páginas del sitio

| Página | Archivo | Descripción |
| --- | --- | --- |
| Inicio | `index.php` | Presentación, accesos rápidos y temas destacados |
| Aprende | `aprender.php` | Tarjetas con los seis temas |
| Recursos | `recursos.php` | Respiración, relajación, videos y recomendaciones |
| Salud Física | `salud-fisica.php` | Calculadora de IMC y hábitos saludables |
| Ayuda | `ayuda.php` | Línea de la Vida, contactos y formulario |
| Tema o recurso | `tema.php?t=<clave>` | Plantilla de cada página de información |

Ejemplo de enlace a un tema: `tema.php?t=ansiedad`.

## 📝 Documentación del código

El código sigue las convenciones de estilo del curso:

- Cada archivo inicia con un **DocBlock** que describe su propósito, las variables que usa y sus dependencias.
- Cada **función** se documenta con su propio DocBlock justo encima (`@param` y `@return`).
- Las líneas de documentación no pasan de 80 caracteres.
- Se usa indentación consistente y nombres descriptivos para las funciones.

Ejemplo:

```php
/**
 * Convierte un título en texto para enlaces: minúsculas, sin acentos
 * y con guiones ("Estrés escolar" pasa a "estres-escolar").
 *
 * @param string $t Título original.
 * @return string Título en formato slug.
 */
function slug($t) { ... }
```

## 🐙 Subir el proyecto a GitHub

```bash
git init
git add .
git commit -m "Primera versión del sitio Tu Bienestar"
git branch -M main
git remote add origin https://github.com/USUARIO/REPOSITORIO.git
git push -u origin main
```

## 👥 Autores

- **Josué Abdiel Martínez Méndez**
- *(Agrega aquí a los demás integrantes del equipo)*

CECyTE Oaxaca · Especialidad de Programación

## ⚠️ Aviso importante

Este sitio es informativo y **no sustituye la atención de un profesional de la salud**. Si tú o alguien que conoces necesita ayuda, llama a la **Línea de la Vida: 800 911 2000** (24 horas, todos los días) o habla con un adulto de confianza.
