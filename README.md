# UniEmpleo — API REST

API REST para una bolsa de trabajo universitaria. Permite gestionar empresas, categorías, ofertas laborales, postulaciones y habilidades, con autenticación mediante tokens y autorización basada en roles.

## Tecnologías utilizadas

- **Framework:** Laravel 13
- **Lenguaje:** PHP 8.5
- **Base de datos:** PostgreSQL
- **Autenticación:** Laravel Sanctum
- **Autorización:** Spatie Laravel Permission
- **ORM:** Eloquent
- **Pruebas:** Pest
- **Control de versiones:** Git y GitHub

## Roles del sistema

| Rol | Descripción |
|---|---|
| Administrador | Gestiona y supervisa los recursos del sistema. |
| Empresa | Gestiona su perfil empresarial y sus ofertas laborales. |
| Estudiante | Consulta ofertas y realiza postulaciones. |

## Modelo entidad-relación

El sistema cuenta con seis entidades principales: users, companies, categories, job_offers, applications y skills.

```mermaid
erDiagram
    USERS ||--o| COMPANIES : tiene
    USERS ||--o{ APPLICATIONS : realiza
    COMPANIES ||--o{ JOB_OFFERS : publica
    CATEGORIES ||--o{ JOB_OFFERS : clasifica
    JOB_OFFERS ||--o{ APPLICATIONS : recibe
    JOB_OFFERS ||--o{ JOB_SKILL : requiere
    SKILLS ||--o{ JOB_SKILL : pertenece

    USERS {
        bigint id PK
        string name
        string email
        string phone
    }

    COMPANIES {
        bigint id PK
        bigint user_id FK
        string name
        string nit
    }

    CATEGORIES {
        bigint id PK
        string name
        string slug
    }

    JOB_OFFERS {
        bigint id PK
        bigint company_id FK
        bigint category_id FK
        string title
        string status
    }

    APPLICATIONS {
        bigint id PK
        bigint user_id FK
        bigint job_offer_id FK
        string status
    }

    SKILLS {
        bigint id PK
        string name
        string slug
    }

    JOB_SKILL {
        bigint job_offer_id FK
        bigint skill_id FK
        boolean is_required
        string required_level
    }
```

La relación entre ofertas laborales y habilidades es de muchos a muchos. La tabla intermedia `job_skill` almacena información adicional sobre cada habilidad requerida.

## Endpoints de la API

Todos los endpoints utilizan el prefijo `/api/v1`.

### Autenticación

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/auth/register` | Registrar usuario |
| POST | `/auth/login` | Iniciar sesión |
| POST | `/auth/logout` | Cerrar sesión |
| GET | `/me` | Consultar usuario autenticado |

### Empresas

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/companies` | Listar empresas |
| POST | `/companies` | Crear empresa |
| GET | `/companies/{company}` | Consultar empresa |
| PUT/PATCH | `/companies/{company}` | Actualizar empresa |
| DELETE | `/companies/{company}` | Eliminar empresa |

### Categorías

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/categories` | Listar categorías |
| POST | `/categories` | Crear categoría |
| GET | `/categories/{category}` | Consultar categoría |
| PUT/PATCH | `/categories/{category}` | Actualizar categoría |
| DELETE | `/categories/{category}` | Eliminar categoría |

### Ofertas laborales

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/job-offers` | Listar ofertas |
| POST | `/job-offers` | Crear oferta |
| GET | `/job-offers/{job_offer}` | Consultar oferta |
| PUT/PATCH | `/job-offers/{job_offer}` | Actualizar oferta |
| DELETE | `/job-offers/{job_offer}` | Eliminar oferta |
| GET | `/job-offers/{jobOffer}/applications` | Consultar postulaciones de una oferta |

### Postulaciones

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/applications` | Listar postulaciones |
| POST | `/applications` | Crear postulación |
| GET | `/applications/{application}` | Consultar postulación |
| PUT/PATCH | `/applications/{application}` | Actualizar postulación |
| DELETE | `/applications/{application}` | Eliminar postulación |

### Estadísticas

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/statistics` | Consultar estadísticas |

## Características

- Autenticación mediante tokens de Laravel Sanctum.
- Control de acceso mediante roles, permisos y Policies.
- Validación de datos mediante Form Requests.
- Respuestas estructuradas mediante API Resources.
- Operaciones CRUD para los recursos principales.
- Búsqueda, filtros, ordenamiento y paginación.
- Relaciones entre modelos mediante Eloquent ORM.
- Separación de lógica de negocio mediante servicios.
- Eliminación lógica mediante Soft Deletes.

## Instalación y configuración

### 1. Clonar el repositorio

```bash
git clone URL_DEL_REPOSITORIO
cd UniEmpleo
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar el entorno

```bash
copy .env.example .env
php artisan key:generate
```

Configurar en el archivo `.env` los datos de conexión a PostgreSQL.

### 4. Ejecutar migraciones y seeders

```bash
php artisan migrate --seed
```

### 5. Iniciar el servidor

```bash
php artisan serve
```

La API estará disponible en:

`http://127.0.0.1:8000/api/v1`

## Usuarios de prueba

Registrar aquí las cuentas reales utilizadas para las demostraciones:

| Rol | Correo electrónico | Contraseña |
|---|---|---|
| Administrador | Completar | Completar |
| Empresa | Completar | Completar |
| Estudiante | Completar | Completar |


## Pruebas

Para ejecutar las pruebas automatizadas:

```bash
php artisan test
```

## Autor

- **Estudiante:** Jhojan Ander Huallpa Tarqui.
- **Asignatura:** INF560.
- **Proyecto:** Trabajo Final — API REST con Laravel 13.
- **Gestión:** 02/2026.
