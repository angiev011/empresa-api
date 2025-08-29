# API de Gestión de Empresas

API desarrollada en Laravel para gestionar información de empresas. Permite realizar operaciones CRUD con validaciones y manejo de errores.

## Sobre el proyecto

Este proyecto surgió como parte de un desafío técnico. La idea era crear un sistema simple pero bien estructurado para manejar datos de empresas, implementando buenas prácticas de desarrollo.

## Características principales

- CRUD completo para empresas
- Validación de datos de entrada  
- Búsqueda y filtrado de empresas
- Solo permite eliminar empresas inactivas
- Respuestas JSON consistentes
- Tests automatizados

## Tecnologías usadas

- Laravel 10.x
- PHP 8.1+  
- MySQL (MariaDB)


## Instalación

Clonar el repositorio:
```bash
git clone https://github.com/tu-usuario/empresa-api.git
cd empresa-api
```

Instalar dependencias:
```bash
composer install
```

Configurar entorno:
```bash
cp .env.example .env
php artisan key:generate
```

Configurar base de datos en `.env`:
```env
DB_DATABASE=tu_base_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

Ejecutar migraciones:
```bash
php artisan migrate
```

Iniciar servidor:
```bash
php artisan serve
```

## Uso de la API

### Endpoints disponibles

**Listar empresas**
```
GET /api/empresas
```

Parámetros opcionales:
- `estado=true/false` - Filtrar por estado
- `nombre=texto` - Buscar por nombre

**Ver empresa específica**
```
GET /api/empresas/{nit}
```

**Crear empresa**
```
POST /api/empresas
```

Datos requeridos:
```json
{
  "nit": "900123456-1",
  "nombre": "Mi Empresa SAS"
}
```

Datos opcionales: `direccion`, `telefono`

**Actualizar empresa**
```
PUT /api/empresas/{nit}
```

Se pueden actualizar: `nombre`, `direccion`, `telefono`, `estado`

**Eliminar empresa**
```
DELETE /api/empresas/{nit}
```

Solo funciona si la empresa está inactiva.

### Ejemplos de respuesta

Éxito:
```json
{
  "success": true,
  "data": {...},
  "message": "Empresa creada exitosamente"
}
```

Error:
```json
{
  "success": false,
  "message": "Empresa no encontrada"
}
```

## Estructura del código

Organicé el código separando responsabilidades:

- **Controllers**: Manejan las peticiones HTTP
- **Services**: Contienen la lógica de negocio  
- **Requests**: Validan los datos de entrada
- **Models**: Interactúan con la base de datos

## Testing

Ejecutar todas las pruebas:
```bash
php artisan test
```

Ejecutar solo las pruebas de empresas:
```bash
php artisan test --filter EmpresaController
```

Actualmente hay 11 tests que cubren todos los casos de uso principales.

## Base de datos

La tabla `empresas` tiene estos campos:

- `nit` (string, 50 chars) - Clave primaria
- `nombre` (string, 100 chars) - Requerido
- `direccion` (string, 150 chars) - Opcional
- `telefono` (string, 20 chars) - Opcional  
- `estado` (boolean) - Por defecto `true`
- `created_at`, `updated_at` - Timestamps automáticos

## Reglas 

- Las empresas siempre se crean activas
- El NIT debe ser único
- Solo se pueden eliminar empresas inactivas
- Todos los campos excepto NIT y nombre son actualizables

## Pendientes y mejoras

Algunas cosas que se podrían agregar:
- Autenticación con Sanctum
- Más validaciones en el formato del NIT
- Soft deletes en lugar de eliminación definitiva
- Logs de auditoría
- Rate limiting

## Notas técnicas

- Uso paginación de 10 registros por defecto
- Las validaciones están centralizadas en Form Requests
- Los errores se manejan de forma consistente
- El código sigue los estándares PSR-12

## Configuración adicional

Para desarrollo, recomiendo usar:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

