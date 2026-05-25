# Migraciones archivadas (reverse-engineering)

Estos archivos se generaron al exportar un esquema existente (`laravel-migrations-generator` / Reliese).

**No deben vivir en `database/migrations/`**: Laravel ejecuta todas las subcarpetas y chocarían con las migraciones oficiales `2026_05_14_*` (tablas duplicadas en deploy limpio).

Se conservan aquí solo como referencia histórica. Para un entorno nuevo usa únicamente las migraciones en `database/migrations/`.
