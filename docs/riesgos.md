# Riesgos

> Un riesgo se cierra solo con la mitigación hecha y una prueba que lo demuestre. **Alta** significa que puede
> dejar el trabajo sin corregir o exponer datos de otro usuario.

| ID | Severidad | Riesgo | Mitigación | Estado |
|---|---|---|---|---|
| R-001 | Media | El XAMPP del corrector no tiene GD y el CAPTCHA de imagen no se genera | Respaldo con CAPTCHA matemático ([ADR-0003](adr/0003-captcha-con-gd-y-respaldo-matematico.md)); el login no depende de GD. Probado en Apache con PHP 8.1 sin GD: el registro pide la suma y crea la cuenta (H5) | Mitigado |
| R-002 | Alta | El SQL no importa en la versión de MySQL o MariaDB del corrector | SQL sin CTE, funciones de ventana ni `CHECK`; `utf8mb4_unicode_ci`; importa sin errores en MariaDB 10.4, MariaDB 11 y MySQL 8.4 (P-52) | Mitigado |
| R-003 | Baja | El Apache del corrector ignora `.htaccess` (`AllowOverride None`) | Nombres aleatorios de 32 caracteres; las páginas siempre usan `imagen.php` | Aceptado |
| R-004 | Media | El sitio online no responde el día de la corrección | Hosting pago en Hostinger ([ADR-0010](adr/0010-hosting-en-hostinger.md)); recorrido completo después del deploy y otra vez antes de entregar | Abierto |
| R-005 | Alta | El corrector no puede iniciar sesión (hash mal generado, base con otro nombre, sesión que no persiste) | Hash de `admin123` generado y verificado con `password_verify` en P-01; login probado en Apache + PHP 8.1 + MariaDB 10.4 con `root` sin contraseña y base `phpintermedio` (H5) y desde el ZIP en una carpeta y una base vacías (P-51, H6). Repetido online en P-50 (2026-12-22) | Mitigado |
| R-006 | Media | El trabajo se lee como hecho con IA | Criterio visual propio, textos concretos del contexto, comentarios mínimos, revisión de textos en H5; uso de IA declarado con honestidad ([ADR-0012](adr/0012-registro-honesto-del-uso-de-ia.md)) | Abierto |
| R-007 | Media | Un formulario con una imagen mayor que `post_max_size` llega con `$_POST` vacío y el error parece de CSRF | `guardar_incidencia.php` detecta `$_POST` y `$_FILES` vacíos con `CONTENT_LENGTH` mayor a cero y muestra un mensaje propio. Límite: si PHP tiene `display_errors` activado (XAMPP lo trae así), el aviso de PHP sale antes que la página y rompe la sesión; pasa solo con archivos mayores que `post_max_size` (40 MB en XAMPP; en Hostinger 1,5 GB y sin mostrar errores) | Mitigado |
| R-008 | Baja | Fuerza bruta sobre el login | Fuera de alcance de la consigna; se documenta como mejora posible | Aceptado |
| R-009 | Media | La hora de MySQL del hosting (UTC) no coincide con la de Argentina | Las fechas se escriben desde PHP con la zona horaria fijada ([arquitectura.md](arquitectura.md#convenciones)) | Abierto |
| R-010 | Media | Online se pueden descargar `sql/`, `docs/` y los archivos de trabajo, porque Apache los sirve | El deploy sube solo lo que necesita el sitio (sin `sql/`, `docs/`, `scripts/` ni los `.md` de trabajo). El ZIP de la entrega sí lleva `sql/` | Abierto |
