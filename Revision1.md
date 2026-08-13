# Revisión 1 - Análisis de Inconsistencias del Proyecto SACE

**Fecha:** 2026-08-13
**Repositorio:** https://github.com/cruzoses/sace

---

## 🚨 INCONSISTENCIAS ENCONTRADAS (35 total)

---

### 🔴 CRÍTICAS (rompen funcionalidad)

| # | Archivo | Línea | Problema |
|---|---|---|---|
| 1 | `Controller/AppController.php` | 79 | **Variable inexistente**: `implode($aDato)` debería ser `implode($aData)` - la función `getDataInArray()` siempre falla |
| 2 | `Controller/AppController.php` | 148-153 | **Modelo `Huella` inexistente**: `loadModel('Huella')` pero no existe `Model/Huella.php` - `createTraza()` falla en todas las acciones que la llaman |
| 3 | `Controller/EstudiantesController.php` | 179 | **Typo en condición**: `'condifions'` en vez de `'conditions'` - `$this->Estado->find()` no filtra por `pais_id` |

---

### 🟠 SEGURIDAD

| # | Archivo | Línea | Problema |
|---|---|---|---|
| 4 | `Config/core.php` | 25 | **`debug = 2` en producción** - expone errores, SQL queries y trazas de stack |
| 5 | `Config/database.php` | 9-10 | **Credenciales hardcodeadas**: `login: desoft`, `password: secret` |
| 6 | `Config/email.php` | 10 | **Contraseña SMTP en texto plano**: `Uptbal2web.*` |
| 7 | `Config/core.php` | 216 | **Security.salt** hardcodeado y compartido con otros proyectos |
| 8 | `Config/core.php` | 220 | **cipherSeed** hardcodeado |
| 9 | `Controller/AppController.php` | 51 | **Captcha deshabilitado**: `//$this->configSecurImage()` comentado |
| 10 | `Controller/DatosController.php` | 478-491 | **SQL Injection**: variables `$nEstudiante` y `$nProgramaId` se interpolan directamente en queries SQL sin sanitizar |
| 11 | `Controller/DatosController.php` | 504-505 | **SQL Injection**: `$this->request->data['nPrograma']` se interpola directamente en query |
| 12 | `Controller/DatosController.php` | 575 | **SQL Injection**: mismo patrón en `getMalla()` |
| 13 | `Controller/DatosController.php` | 669-670 | **SQL Injection**: `$nIdAsi` se concatena directamente en condición de JOIN |

---

### 🟡 CÓDIGO DUPLICADO / MUERTO

| # | Archivo | Problema |
|---|---|---|
| 14 | `Controller/Component/DatosController.php` | **Controlador completo duplicado** (800 líneas) dentro de la carpeta `Component/` - versión divergente del original |
| 15 | `Controller/Component/DocentesController.php` | **Controlador completo duplicado** (649 líneas) dentro de `Component/` - versión divergente del original (649 vs 924 líneas) |
| 16 | `Controller/AppController.php:430-472` | **Funciones duplicadas**: `arrayToKeyValueString()` y `array2KeyValueString()` hacen lo mismo |
| 17 | `Controller/DatosController.php:474-486` | **Método muerto**: `myultimaNota()` nunca se usa (hay `ultimaNota()` que lo reemplaza) |
| 18 | `Controller/UsuariosController.php:283-313` | **Código muerto después de `return`**: bloque de código inalcanzable después de `return $this->redirect()` en línea 281 |
| 19 | `Controller/UsuariosController.php:345-375` | **Mismo problema** en método `profesor()` - código muerto después de `return` |

---

### 🔵 LÓGICA / ALGORITMOS

| # | Archivo | Línea | Problema |
|---|---|---|---|
| 20 | `Controller/AppController.php` | 352-418 | **`escalanota()` con switch-case incorrecto**: `case $nValor == 1 \|\| $nValor <= 5:` siempre evalúa la condición como boolean (true/false = 1/0), nunca matchea el valor real. Debería usar rangos |
| 21 | `Controller/AppController.php` | 141 | **Formato de hora incorrecto**: `date('Y-m-d h:m:s')` usa `h` (12h) en vez de `H` (24h), y `m` (minutos) en vez de `M` (mes). Debería ser `'Y-m-d H:i:s'` |
| 22 | `Controller/AppController.php` | 268-269 | **`notaenletras()`**:rama `elseif ($sNum == "--")` está vacía - no retorna nada |
| 23 | `Controller/AppController.php` | 94-101 | **`getLastQuery()`** escribe `debug = 2` permanentemente - no lo restaura |
| 24 | `Model/AppModel.php` | 181-186 | **`sqlToDate()`** no valida formato de entrada - falla con strings nulos o vacíos |

---

### 🟣 MANTENIBILIDAD / ESTRUCTURA

| # | Archivo | Problema |
|---|---|---|
| 25 | `webroot/index.php:60-65` | **Rutas hardcodeadas**: `D:\Cakephp\lib` (Windows) / `/home/otic/Tools/cakephp/lib` (Linux) - no portable |
| 26 | Sin `.gitignore` | No existía (ya fue creado) |
| 27 | `tmp/cache/` | Archivos de caché de PDFs (fuentes Helvetica/Times) commiteados |
| 28 | `Controller/EstudiantesController.php:45-47` | **Métodos vacíos**: `buscar()` y `consulta()` no tienen implementación |
| 29 | `Controller/AppController.php` | **Mezcla de visibilidad**: algunos métodos son `public function`, otros son `function` (sin visibilidad explícita) |
| 30 | `Config/sistema.php:10` | **Typo**: `'Fisrst'` debería ser `'First'` |
| 31 | `Config/sistema.php:12` | **Typo**: `'CopyRihgt'` debería ser `'Copyright'` |
| 32 | `Controller/AppController.php:171` | **Typo**: `"cararacteres"` debería ser `"caracteres"`, `"parentecis"` debería ser `"paréntesis"` |
| 33 | `Controller/UsuariosController.php:454` | **Typo**: `"actualizaa"` debería ser `"actualizada"` |
| 34 | `Controller/UsuariosController.php:415` | **Typo**: `"actualizao"` debería ser `"actualizado"` |
| 35 | `Controller/AppController.php` | **Funciones helper duplicadas** en `bootstrap.php` (`valtyoe` con typo, `extractPathInfo`) que podrían no usarse |

---

## RESUMEN POR CATEGORÍA

| Categoría | Cantidad | Severidad |
|---|---|---|
| Críticas (rompen funcionalidad) | 3 | 🔴 |
| Seguridad | 10 | 🟠 |
| Código duplicado / muerto | 6 | 🟡 |
| Lógica / algoritmos | 5 | 🔵 |
| Mantenibilidad / estructura | 11 | 🟣 |
| **TOTAL** | **35** | |

---

## ARCHIVOS AFECTADOS

| Archivo | Inconsistencias |
|---|---|
| `Controller/AppController.php` | 12 (#1, #2, #9, #16, #20, #21, #22, #23, #29, #32, #35) |
| `Controller/DatosController.php` | 5 (#10, #11, #12, #13, #17) |
| `Controller/UsuariosController.php` | 3 (#18, #19, #33, #34) |
| `Controller/EstudiantesController.php` | 2 (#3, #28) |
| `Controller/Component/DatosController.php` | 1 (#14) |
| `Controller/Component/DocentesController.php` | 1 (#15) |
| `Config/core.php` | 3 (#4, #7, #8) |
| `Config/database.php` | 1 (#5) |
| `Config/email.php` | 1 (#6) |
| `Config/sistema.php` | 2 (#30, #31) |
| `Model/AppModel.php` | 1 (#24) |
| `webroot/index.php` | 1 (#25) |
| `tmp/cache/` | 1 (#27) |
| `.gitignore` | 1 (#26 - ya resuelto) |

---

## HISTORIAL DE CAMBIOS

| Fecha | Cambio | Archivo |
|---|---|---|
| 2026-08-13 | Creación del reporte de revisión | `Revision1.md` |
| 2026-08-13 | Se creó `.gitignore` para CakePHP 2.x | `.gitignore` |
| 2026-08-13 | Proyecto subido a GitHub por primera vez | Repositorio completo |
