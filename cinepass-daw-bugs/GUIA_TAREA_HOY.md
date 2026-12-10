# 🎬 Práctica de Depuración y Auditoría: CinePass DAW (UT3 y UT4)

## ¿Qué hay que hacer hoy?

El equipo anterior dejó desarrollada la aplicación web de reserva de entradas **CinePass DAW** (`PHP` puro, sesiones, cookies, callbacks, paso por referencia, excepciones y protección CSRF), pero al pasarla a pruebas se han detectado **8 fallos graves de funcionamiento y seguridad**.

Tu objetivo hoy es **localizar, depurar y reparar los 8 errores** utilizando **Visual Studio Code + Xdebug** y las **DevTools (`F12`)** del navegador.

---

## 🛠️ Preparación del entorno (5 minutos)

1. **Copia la carpeta a tu espacio de trabajo:** Si estás usando el repositorio de clase, copia la carpeta `cinepass-daw-bugs` dentro de tu carpeta personal (`TuNombre/cinepass-daw-bugs`) y enlázala o cópiala en `htdocs` de XAMPP para abrirla en el navegador (`http://localhost/.../cinepass-daw-bugs/index.php`).
2. **Abre el proyecto en Visual Studio Code:**
   - Asegúrate de pulsar **"Trust"** (Confiar) si aparece el aviso de *Restricted Mode* en la parte superior.
   - Comprueba que **Apache** está arrancado en XAMPP.
   - Abre la vista **Ejecutar y depurar** (`Ctrl + Shift + D`) y pulsa `F5` (*Listen for Xdebug*) para poder detener la ejecución en cualquier línea poniendo puntos rojos (`F9`).

### Cuentas de prueba disponibles (Contraseña para todas: `1234`)
- **`taquilla`** → Rol `admin` (acceso total y gestión de sala).
- **`socio1`** → Rol `socio` (15 % de descuento aplicado por callback).
- **`invitado`** → Rol `normal` (tarifa estándar).

---

## 📋 Listado de Incidencias Reportadas (8 Bugs a resolver)

Ve probando la aplicación paso a paso, pon puntos de interrupción (`F9`) donde sospeches que ocurre el fallo y observa el valor de las variables con `F10` (*Step Over*) y `F11` (*Step Into*):

- [ ] **Incidencia #1 (Cookie de último espectador):** Al iniciar sesión y cerrar sesión, el campo usuario de `index.php` solo recuerda el login si se accede desde ciertas rutas, porque la cookie no tiene ámbito global (`'/'`) en todo el dominio.
- [ ] **Incidencia #2 (Error al cambiar tema Oscuro/Claro):** Al pulsar *Oscuro* o *Claro* en la barra superior de `cartelera.php`, PHP lanza un *Warning* de `Cannot modify header information - headers already sent` y el tema no se actualiza al instante.
- [ ] **Incidencia #3 (Las entradas no se añaden al carrito):** Al pulsar *Reservar* en `cartelera.php` aparece la alerta verde de confirmación, pero el contador `Mis Entradas (0)` nunca sube y `reserva.php` sigue vacío.
- [ ] **Incidencia #4 (Total mal calculado con varias películas):** Cuando un usuario reserva entradas de 2 o más películas distintas, el total a pagar solo cobra la última película de la tabla e ignora las anteriores.
- [ ] **Incidencia #5 (Fallo crítico de seguridad CSRF):** Si abres el Inspector (`F12`) en `reserva.php` y borras o alteras el `<input type="hidden" name="token">`, el sistema deja confirmar y pagar la compra igualmente en lugar de bloquearla.
- [ ] **Incidencia #6 (El aforo no baja tras confirmar compra):** Al confirmar y pagar las entradas en `reserva.php`, el número de butacas libres de la película en `cartelera.php` sigue intacto en vez de restarse.
- [ ] **Incidencia #7 (Escalado de privilegios en Gestión Sala):** Aunque el enlace *Gestión Sala* está oculto para los usuarios `socio1` e `invitado`, si escriben `taquilla.php` directamente en la barra de direcciones pueden entrar y modificar el aforo.
- [ ] **Incidencia #8 (Cierre de sesión incompleto):** Al pulsar *Salir* (`logout.php`), el fichero `sess_...` sigue existiendo en `C:\xampp\tmp` y la cookie `PHPSESSID` no se caduca en el navegador.

---

## 📤 Entrega

Cuando hayas reparado y verificado las 8 incidencias:
1. Comprueba todos los flujos (login, cambio de tema, reserva de varias películas, bloqueo CSRF en inspector, descuento de butacas, bloqueo de `taquilla.php` para no-admin y cierre de sesión limpio).
2. Sube tu carpeta corregida a tu directorio personal del repositorio (`git add TuNombre/` → `git commit` → `git push`).
