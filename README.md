# Gestión del Instrumento EVN

App web para administrar el apartado 3.3 de la tesis («Instrumento, método de validación y procedimiento de aplicación»):

1. **Instrumento de investigación, validación y aplicación**: instrucciones al encuestado, escala Likert 1–5, secciones A y B, 13 dimensiones y 50 ítems; validación (fases, docentes revisores, jueces expertos y V de Aiken); aplicaciones con formulario público; participantes seudonimizados; análisis psicométrico.
2. **Guías cualitativas y trabajo de campo cualitativo**: las 3 guías (categorías, preguntas, repreguntas), el inventario de registros (Apéndice J) y la codificación de fragmentos.

Backend: Laravel 12 (PHP 8.2) · Frontend: HTML, CSS y JavaScript sin dependencias · Base de datos: MySQL/MariaDB (`encuesta_efren`).

## Paso a paso

### 1. Requisitos
- XAMPP con PHP 8.2 y MariaDB (`C:\xampp`).

### 2. Base de datos
```
C:\xampp\mysql\bin\mysql.exe -uroot --host=127.0.0.1 -e "CREATE DATABASE encuesta_efren CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```

### 3. Instalar
```
cd C:\Users\user\Desktop\Encuesta_Efren\sistema_encuesta
C:\xampp\php\php.exe artisan key:generate
C:\xampp\php\php.exe artisan migrate
C:\xampp\php\php.exe artisan db:seed
```
`db:seed` carga el instrumento completo, las 4 fases de validación, los 5 docentes revisores, los 2 jueces expertos, las 3 guías cualitativas y los 8 registros de campo. La contraseña inicial del usuario `admin` queda en `storage\app\private\credencial_inicial_admin.txt` (cámbiela en «Mi cuenta» y borre el archivo).

### 4. Importar la base seudonimizada (opcional)
```
C:\xampp\php\php.exe artisan encuesta:importar "C:\Users\user\Desktop\Encuesta_Efren\base_seudonimizada_tesis_EVN.xlsx"
```
Hoja `muestra_principal_n362` → estado «válido»; hoja `contraste_mayores28_n130` → «contraste». También se puede hacer desde la app (Aplicación › Importar, solo administrador).

### 5. Iniciar
Doble clic en `iniciar.bat` y abrir http://127.0.0.1:8030

## Módulos
| Menú | Qué hace |
|---|---|
| Instrumento y escala | Editar instrucciones, escala, secciones, dimensiones e ítems (sensible / invertido / activo). Vista del encuestado imprimible. |
| Método de validación | Fases 1–4; docentes y jueces; digitación de valoraciones (claridad, coherencia, pertinencia, 1–4) y cálculo automático de la V de Aiken con IC 95 % (Penfield y Giacobbi). |
| Procedimiento de aplicación | Aplicaciones con periodo, canales, rango de edad, consentimiento y contacto; enlace público; digitación de formatos en papel; exportación CSV seudonimizada. |
| Participantes | Depuración por estado (válido, contraste, pendiente, excluido) con motivo y auditoría; identidad cifrada y supresión (solo administrador). |
| Análisis psicométrico | Media, DE y α de Cronbach por dimensión; distribución Likert, % de acuerdo y r ítem-total por ítem; correlaciones de Pearson; medias por grupo de edad. |
| Guías cualitativas | Ficha, categorías, preguntas y repreguntas; versión para imprimir. |
| Trabajo de campo | Inventario de registros (conservados / no recuperables, evidencia, autorización) y codificación de fragmentos con matriz categoría × registro. |

## Protección de datos (dictamen CEI-UNADE-2026-5 y Ley 1581 de 2012)
- Las respuestas se guardan solo con el código (EVN-001…). A los adultos no se les pide nombre ni documento.
- Menores de 14 años: bloqueados. De 14 a 17: solo si la aplicación los admite, con asentimiento y datos del representante; quedan «pendientes» y no entran al análisis hasta que el administrador verifique la autorización.
- Las afirmaciones de identidad afrodescendiente (B3) son facultativas: si la persona no autoriza datos sensibles, no se le muestran.
- Los datos de identificación se cifran con `APP_KEY`, se guardan aparte y solo los ve el administrador. **No pierda el archivo `.env`**: sin su `APP_KEY` no se pueden descifrar.
- `participantes.csv`, `respuestas.csv` y `CONFIDENCIAL_clave_y_supresion_EVN.xlsx` **no** se cargan en la app (tienen datos de identificación y de menores que deben suprimirse).
