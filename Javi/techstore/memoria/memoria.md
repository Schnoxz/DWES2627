## 1. Cookies

La tienda maneja cinco cookies. `PHPSESSID` la pone PHP sola al arrancar la sesión, y las otras cuatro las escribe la aplicación: `ultimo_usuario` al hacer login, `idioma` y `tema` al pulsar los enlaces de la cabecera, y `visitas` en cada carga de página. Las de preferencias se guardan con `setcookie(nombre, valor, time() + 60 * 60 * 24 * 7, '/')`, es decir, siete días y disponibles en toda la ruta.

Valores recogidos en la prueba, con la sesión de `admin` abierta:

| Cookie | Valor observado | Caducidad | Para qué |
|---|---|---|---|
| `PHPSESSID` | `2h91u9v3l4tse626mm74ghg3n1` | al cerrar el navegador | identificar la sesión |
| `ultimo_usuario` | `admin` | 7 días | rellenar el campo del login |
| `visitas` | `12` | 7 días | contador que sube en cada página |
| `idioma` | `es` / `en` | 7 días | cambiar los textos de la cabecera |
| `tema` | `claro` / `oscuro` | 7 días | cambiar la clase del `body` |

El borrado se hace por dos vías: el enlace Reset Cookies caduca `idioma`, `tema` y `visitas` con `time() - 1000`, y `logout.php` caduca la cookie de sesión con `setcookie(session_name(), '', time() - 1000, '/')`.

La comprobación visual se hace con F12 → pestaña Application → Cookies → `http://127.0.0.1:8131`. Hay que enseñar tres estados: después del login (`ultimo_usuario` y `visitas` creadas), después de cambiar a tema oscuro (valor modificado y caducidad de siete días) y después de Reset Cookies (las tres desaparecen).

<div class="pendiente">
Captura pendiente: F12 → Application → Cookies. Son tres pantallazos con la tabla de cookies visible (creación, modificación y borrado). El resto de la memoria ya está montado y se regenera con esas imágenes.
</div>

<!-- pagebreak -->

## 2. El fichero de sesión

Cuando se hace login, PHP escribe la sesión en un archivo dentro del directorio temporal. En XAMPP ese directorio es `C:\xampp\tmp` y el nombre del archivo es `sess_` seguido del identificador que viaja en la cookie `PHPSESSID`.

En la prueba, con la sesión de `admin` y un producto en el carrito, el identificador era `2h91u9v3l4tse626mm74ghg3n1`, así que el archivo era `C:\xampp\tmp\sess_2h91u9v3l4tse626mm74ghg3n1`, de 969 bytes: ahí van el usuario, el catálogo copiado, el carrito y el token.

Al pulsar Cerrar sesión, `logout.php` vacía `$_SESSION`, ejecuta `session_destroy()` y caduca la cookie. El resultado comprobado es que el archivo desaparece de la carpeta, y la siguiente visita al login crea uno nuevo y vacío.

<div class="pendiente">
Capturas pendientes: dos pantallazos de la carpeta <code>C:\xampp\tmp</code>, uno con el <code>sess_</code> de la sesión abierta y otro después del logout, donde ya no está. Para localizar el correcto, se compara el nombre del archivo con el valor de <code>PHPSESSID</code> en DevTools.
</div>

Para que el archivo caiga en `C:\xampp\tmp` hay que servir la aplicación con Apache desde `htdocs`, o arrancar el servidor integrado indicando la ruta:

```
C:\xampp\php\php.exe -d session.save_path=C:\xampp\tmp -S 127.0.0.1:8131 -t .
```

Sin ese parámetro, PHP usa la carpeta temporal del usuario y los `sess_` no aparecen donde el enunciado dice.

<!-- pagebreak -->

## 3. Bloqueo por token

El token se genera al hacer login con `hash('sha256', $usuario . session_id())` y se guarda en `$_SESSION['token']`. En el carrito viaja en un campo oculto y se comprueba con `hash_equals()` antes de tocar el stock.

La prueba consiste en abrir el carrito, cambiar el valor del campo `token` desde F12 → *Elements* y enviar el formulario. El servidor responde con el aviso de seguridad y no descuenta existencias; con el token original el pedido se confirma y el stock baja.

![Intento de confirmar el pedido con el token cambiado a mano](C:\Users\javie\Desktop\DWES2627\Javi\techstore\memoria\capturas\05-token-invalido.jpg)

Lo que se ve en la captura es la respuesta del servidor con el mensaje `Token CSRF inválido o ausente.` y el carrito intacto, con las mismas tres líneas y el mismo total. Si el token fuera válido, esa misma pantalla mostraría el pedido confirmado y el contador del carrito a cero.

## Comprobaciones de la entrega

- Login con los tres usuarios y aviso de error con contraseña incorrecta.
- Alta al carrito con cantidad válida y con cantidad por encima del stock.
- Filtro por las tres categorías del desplegable.
- Confirmación de pedido con token correcto y con token manipulado.
- Panel de admin accesible solo con el rol `admin`.
- Cookie de sesión y archivo `sess_*` eliminados después de `logout.php`.
- Ninguna página muestra `Warning`, `Notice` ni `Deprecated` con `error_reporting(E_ALL)`.
