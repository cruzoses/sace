# Resumen del Proyecto SACE

**Ubicación:** `D:\Apache24\htdocs\sace`

## Resumen general

Aplicación web **CakePHP 2.x** (legacy) llamada **SACE** — *Sistema de Gestión Académica para Control de Estudios* de la **U.P.T.B.A.L** (Universidad Politécnica Territorial de Barlovento "Argelia Laya", Venezuela). Corre bajo Apache 2.4 en Windows. Es un sistema de registro/control de estudios (estudiantes, docentes, postgrado, notas, actas, reportes).

## Stack y arquitectura

- **Framework**: CakePHP 2.x, pero **el core no está dentro del proyecto**: se carga desde una distribución separada en `D:\Cakephp\lib` (ruta hardcodeada en `webroot/index.php`, con variante Linux `/home/otic/Tools/cakephp/lib`).
- **Dependencias externas** en `D:\Cakephp\` (los directorios `Plugin/`, `Vendor/`, `Lib/` del app están vacíos):
  - Plugins: `BoostCake`, `DebugKit`, `Search` (cargados en `Config/bootstrap.php`).
  - Vendors: `Securimage` (captcha), `Cezpdf`, `TCPDF`, `PHPExcel`, `phpqrcode`, `Barcode39`.
- **Base de datos**: MySQL, bd `sace`, credenciales hardcodeadas en `Config/database.php` (usuario `desoft` / password `secret`).
- **Layouts**: `admin` (sesión iniciada) / `default` (público). Bootstrap vía BoostCake.

## Escala

| Área | Cantidad |
|---|---|
| Archivos PHP | 174 (~32.270 líneas) |
| Controladores | 59 |
| Modelos | 51 |
| Vistas `.ctp` | 386 |
| Clases de reportes | 27 (carpeta `Report/`) |

## Módulos / dominio

- **Gestión académica**: carreras, programas, asignaturas, trayectos, ofertas, inscripciones, horarios, períodos.
- **Personas**: estudiantes, docentes, profesores, aspirantes, participantes de postgrado, graduandos.
- **Evaluación**: carga de notas, contenidos/evaluaciones, escalas de notas (1-20 / 1-100 / 100%).
- **Postgrado**: cursos, ofertas, participantes, trayectos.
- **Reportes**: constancias, actas de grado, historiales, plan de evaluación, solvencias, mallas, índices de graduandos (PDF vía Cezpdf/TCPDF).
- **Seguridad**: usuarios, roles, registro con token por correo + captcha, y **trazas de auditoría** (modelo `Huella`).
- **Extras**: mantenimiento global con constante `OUTSERVICE`, rutas públicas amigables (`/inscripcion`, `/aspirante`, `/consultaestudiante`, etc.).

## Autenticación / autorización

- Auth con `BlowfishPasswordHasher`, scope `Usuario.activo=1`.
- Autorización por controlador vía `isAuthorized()` basado en `rol_id` (roles ≤2–4 = admins/coordinación; 5–6 docentes; 8 inscripción; 9 estudiante).
- Sesión PHP, cookie `sace`, timeout 10 min, `autoRegenerate` activo.

## Hallazgos y riesgos

### Bugs potenciales

1. **`createTraza()` puede romper**: `Controller/AppController.php` hace `loadModel('Huella')`, pero **no existe el modelo `Huella`** en `Model/`. Está envuelto en try/catch que re-lanza la excepción → cualquier acción que genere traza podría fallar. Verificar si existe tabla/`Huella` en el core o si es una regresión reciente.
2. `Controller/AppController.php` `getDataInArray()` usa `implode($aDato)` con variable inexistente (debería ser `$aData`).
3. **Controladores duplicados mal ubicados**: `Controller/Component/DatosController.php` y `Controller/Component/DocentesController.php` son copias de los controladores raíz dentro de la carpeta de Componentes (hashes distintos → versiones divergentes/obsoletas). Riesgo de confusión y código muerto.
4. Funciones duplicadas `arrayToKeyValueString`/`array2KeyValueString` en AppController.

### Seguridad

5. `Config/core.php` → **`debug = 2`** en producción (expone errores y SQL). Debería ser `0`.
6. **Credenciales hardcodeadas**: MySQL (`Config/database.php`) y **SMTP con contraseña en texto plano** (`Config/email.php`).
7. `Security.salt` / `cipherSeed` presentes (bien), pero compartidos con otros proyectos vecinos (`dace`, `argelia`).
8. Captcha `Securimage` está **comentado/deshabilitado** en el flujo (`AppController` `//$this->configSecurImage();`).

### Mantenibilidad / portabilidad

9. **No hay repositorio git** (`.git` ausente) → sin control de versiones ni historial.
10. Rutas de core hardcodeadas por máquina (`D:\Cakephp\lib` / `/home/otic/...`) → no portable sin editar `webroot/index.php`.
11. Sin composer; dependencias manuales en `D:\Cakephp`. El app no funciona sin esa carpeta.
12. Restos de caché/código en `tmp/cache` (fuentes Helvetica/Times de PDF), `Locale` solo `eng`, directorios `empty` en `Model/Behavior` y `Model/Datasource`.
