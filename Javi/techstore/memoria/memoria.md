## 1. Cookies

La tienda maneja cinco cookies. `PHPSESSID` la pone PHP sola al arrancar la sesión, y las otras cuatro las escribe la aplicación: `ultimo_usuario` al hacer login, `idioma` y `tema` al pulsar los enlaces de la cabecera, y `visitas` en cada carga de página. Las de preferencias se guardan con `setcookie(nombre, valor, time() + 60 * 60 * 24 * 7, '/')`, es decir, siete días y disponibles en toda la ruta.

Valores recogidos en la prueba, con la sesión de `admin` abierta:

| Cookie | Valor observado | Caducidad | Para qué |
|---|---|---|---|
| `PHPSESSID` | `geuapf2u23ugbgc414meip1g8e` | al cerrar el navegador | identificar la sesión |
| `ultimo_usuario` | `admin` | 7 días | rellenar el campo del login |
| `visitas` | `4` | 7 días | contador que sube en cada página |
| `idioma` | `es` / `en` | 7 días | cambiar los textos de la cabecera |
| `tema` | `claro` / `oscuro` | 7 días | cambiar la clase del `body` |

El borrado se hace por dos vías: el enlace Reset Cookies caduca `idioma`, `tema` y `visitas` con `time() - 1000`, y `logout.php` caduca la cookie de sesión con `setcookie(session_name(), '', time() - 1000, '/')`.

![Panel Application, Cookies, con los tres estados](C:\Users\javie\Desktop\DWES2627\Javi\techstore\memoria\capturas\13-cookies-estados.png)

Arriba, las cookies que deja el login: `PHPSESSID`, `ultimo_usuario` y `visitas`. En medio, después de cambiar a tema oscuro y a inglés: aparecen `tema` y `idioma` con caducidad de siete días y el contador sube. Abajo, tras pulsar Reset Cookies: `idioma` y `tema` ya no están. La sesión y `ultimo_usuario` se mantienen a propósito, porque el reset solo borra las preferencias.

<!-- pagebreak -->

## 2. El fichero de sesión

Cuando se hace login, PHP escribe la sesión en un archivo dentro del directorio temporal. En XAMPP ese directorio es `C:\xampp\tmp` y el nombre del archivo es `sess_` seguido del identificador que viaja en la cookie `PHPSESSID`.

En la prueba, con la sesión de `admin` y un producto en el carrito, el identificador era `geuapf2u23ugbgc414meip1g8e`, así que el archivo era `C:\xampp\tmp\sess_geuapf2u23ugbgc414meip1g8e`, de 969 bytes: ahí van el usuario, el catálogo copiado, el carrito y el token.

Al pulsar Cerrar sesión, `logout.php` vacía `$_SESSION`, ejecuta `session_destroy()` y caduca la cookie. El resultado comprobado es que el archivo desaparece de la carpeta, y la siguiente visita al login crea uno nuevo y vacío.

![Carpeta xampp\tmp antes y después del logout](C:\Users\javie\Desktop\DWES2627\Javi\techstore\memoria\capturas\14-sess-carpeta.png)

Arriba está el archivo de la sesión abierta, con la misma fecha de la prueba. Abajo, después del logout, ya no aparece; el `sess_` de 0 KB que queda es el que crea la propia página de login al redirigir, con otro identificador y sin datos dentro.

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
