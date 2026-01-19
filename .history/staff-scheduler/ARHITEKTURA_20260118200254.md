# 🏗️ Sistemos Architektūra ir Schemos

## 📐 Bendras Sistemos Architektūra

```
┌─────────────────────────────────────────────────────────────────┐
│                      DARBUOTOJŲ GRAFIKŲ SISTEMA                 │
└─────────────────────────────────────────────────────────────────┘

┌─────────────────┐         ┌─────────────────┐
│                 │         │                 │
│   FRONTEND      │◄───────►│   BACKEND API   │
│                 │         │                 │
│ • Login/Reg     │         │  Laravel 12     │
│ • Dashboard     │         │  Sanctum        │
│ • Views         │         │                 │
│                 │         │                 │
└─────────────────┘         └─────────────────┘
                                    │
                                    ▼
                            ┌─────────────────┐
                            │                 │
                            │   MySQL DB      │
                            │                 │
                            │ • users         │
                            │ • employees     │
                            │ • schedules     │
                            │                 │
                            └─────────────────┘
```

---

## 🔐 Autentifikacijos ir Autorizacijos Srautas

```
REGISTRACIJA
─────────────
┌─────────────┐         ┌──────────────────────┐
│   User      │────────►│ RegisterRequest      │
│  (Form)     │         │ (Validacija)         │
└─────────────┘         └──────────────────────┘
                                 │
                                 ▼
                        ┌──────────────────────┐
                        │ AuthController       │
                        │ register()           │
                        └──────────────────────┘
                                 │
                                 ▼
                        ┌──────────────────────┐
                        │ User::create()       │
                        │ (Hash password)      │
                        └──────────────────────┘
                                 │
                                 ▼
                        ┌──────────────────────┐
                        │ $user->createToken() │
                        │ (Sanctum)            │
                        └──────────────────────┘
                                 │
                                 ▼
                        ┌──────────────────────┐
                        │ Return:              │
                        │ {user, token}        │
                        └──────────────────────┘


PRISIJUNGIMAS
──────────────
┌─────────────┐         ┌──────────────────────┐
│   Email     │────────►│ LoginRequest         │
│  Password   │         │ (Validacija)         │
└─────────────┘         └──────────────────────┘
                                 │
                                 ▼
                        ┌──────────────────────┐
                        │ AuthController       │
                        │ login()              │
                        └──────────────────────┘
                                 │
                                 ▼
                        ┌──────────────────────┐
                        │ User::where()        │
                        │ Hash::check()        │
                        └──────────────────────┘
                                 │
                                 ▼
                        ┌──────────────────────┐
                        │ Return:              │
                        │ {user, token}        │
                        │ (Bearer token)       │
                        └──────────────────────┘


API PRIEIGA
───────────
┌─────────────┐         ┌──────────────────────┐
│ API Request │         │ auth:sanctum         │
│ + Token     │────────►│ (Middleware)         │
└─────────────┘         └──────────────────────┘
                                 │
                                 ▼
                        ┌──────────────────────┐
                        │ ValidateToken()      │
                        │ + GetUser()          │
                        └──────────────────────┘
                                 │
                        ┌────────┴────────┐
                        │                 │
                        ▼                 ▼
                    (Valid)           (Invalid)
                        │                 │
                        ▼                 ▼
                    Proceed      Return 401
                    (Pass to    Unauthenticated
                    Controller)
```

---

## 👤 Vartotojų Rolės ir Teisės

```
┌────────────────────────────────────────────────────────────┐
│                    VARTOTOJŲ ROLĖS                         │
└────────────────────────────────────────────────────────────┘

ADMIN (Administratorius)
┌──────────────────────────────┐
│ ✅ Pilnas prieigos           │
│ ✅ Kurti darbuotojus         │
│ ✅ Redaguoti darbuotojus     │
│ ✅ Trinti darbuotojus        │
│ ✅ Kurti grafikus            │
│ ✅ Redaguoti visus grafikus  │
│ ✅ Trinti grafikus           │
│ ✅ Peržiūrėti visus grafikus │
│ ✅ Peržiūrėti savo grafiką   │
│ ✅ Valdyti sistemą           │
└──────────────────────────────┘

MANAGER (Vadybininkas)
┌──────────────────────────────┐
│ ✅ Kurti grafikus            │
│ ✅ Redaguoti savo grafikus   │
│ ✅ Peržiūrėti visus grafikus │
│ ✅ Peržiūrėti savo grafiką   │
│ ❌ Negali kurti darbuotojų   │
│ ❌ Negali trinti grafikų     │
│ ❌ Negali redaguoti kitų     │
│ ❌ Negali valdyti sistemos   │
└──────────────────────────────┘

EMPLOYEE (Darbuotojas)
┌──────────────────────────────┐
│ ✅ Peržiūrėti savo grafiką   │
│ ❌ Negali kurti grafikov     │
│ ❌ Negali redaguoti grafikų  │
│ ❌ Negali valdyti darbuotojų │
│ ❌ Negali valdyti sistemos   │
└──────────────────────────────┘
```

---

## 🗄️ Duomenų Bazės Schema

```
┌─────────────────────────────────────────────────────┐
│                    USERS                            │
├─────────────────────────────────────────────────────┤
│ PK: id (INT)                                        │
│ name (VARCHAR)                                      │
│ email (VARCHAR) - UNIQUE                           │
│ password (VARCHAR) - hashed                        │
│ role (VARCHAR): admin|manager|employee             │
│ created_at (TIMESTAMP)                             │
│ updated_at (TIMESTAMP)                             │
└─────────────────────────────────────────────────────┘
         │
         │ 1:1
         ▼
┌─────────────────────────────────────────────────────┐
│                 EMPLOYEES                           │
├─────────────────────────────────────────────────────┤
│ PK: id (INT)                                        │
│ FK: user_id (INT) - UNIQUE, CASCADE DELETE         │
│ position (VARCHAR)                                  │
│ department (VARCHAR)                                │
│ created_at (TIMESTAMP)                             │
│ updated_at (TIMESTAMP)                             │
└─────────────────────────────────────────────────────┘
         │
         │ 1:N
         ▼
┌─────────────────────────────────────────────────────┐
│                 SCHEDULES                           │
├─────────────────────────────────────────────────────┤
│ PK: id (INT)                                        │
│ FK: employee_id (INT) - CASCADE Delete             │
│ date (DATE)                                         │
│ start_time (TIME)                                   │
│ end_time (TIME)                                     │
│ FK: created_by (INT) - CASCADE Delete (admin)      │
│ created_at (TIMESTAMP)                             │
│ updated_at (TIMESTAMP)                             │
│ INDEX: [employee_id, date]                         │
└─────────────────────────────────────────────────────┘
         │
         └─► created_by referencija → USERS
         
┌─────────────────────────────────────────────────────┐
│         PERSONAL_ACCESS_TOKENS                      │
├─────────────────────────────────────────────────────┤
│ PK: id (INT)                                        │
│ FK: tokenable_id (INT)                             │
│ tokenable_type (VARCHAR): User                     │
│ name (VARCHAR)                                      │
│ token (TEXT) - hashed                              │
│ abilities (JSON)                                    │
│ last_used_at (TIMESTAMP)                           │
│ expires_at (TIMESTAMP)                             │
│ created_at (TIMESTAMP)                             │
│ updated_at (TIMESTAMP)                             │
└─────────────────────────────────────────────────────┘
```

---

## 🔄 API Prašymo Srauta

```
CLIENT REQUEST
    │
    ▼
┌─────────────────────────────┐
│ HTTP Request                │
│ (URI, Method, Headers, Body)│
└─────────────────────────────┘
    │
    ▼
┌─────────────────────────────┐
│ Laravel Router              │
│ (routes/api.php)            │
└─────────────────────────────┘
    │
    ▼
┌─────────────────────────────┐
│ Middleware (auth:sanctum)   │
│ • Patikrinti token'ą       │
│ • Gauti vartotoją          │
└─────────────────────────────┘
    │
    ├─► Valid Token ──┐
    │                 │
    ▼                 ▼
Proceed        Return 401
    │          Unauthenticated
    ▼
┌─────────────────────────────┐
│ Middleware (role:admin)     │
│ • Patikrinti rolę          │
└─────────────────────────────┘
    │
    ├─► Valid Role ──┐
    │                │
    ▼                ▼
Proceed      Return 403
    │         Forbidden
    ▼
┌─────────────────────────────┐
│ Controller Action           │
│ • Validacija (FormRequest)  │
│ • Business Logic            │
│ • DB Queries (Models)       │
│ • Return JSON Response      │
└─────────────────────────────┘
    │
    ▼
CLIENT RESPONSE
    │
    ├─ 200 OK: Sėkme
    ├─ 201 Created: Sukurta
    ├─ 204 No Content: Ištrinta
    ├─ 400 Bad Request: Validacija
    ├─ 401 Unauthorized: Reikalinga auth
    ├─ 403 Forbidden: Nėra prieigos
    └─ 500 Error: Serverio klaida
```

---

## 📂 Failų Struktūra

```
staff-scheduler/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       ├── EmployeeController.php
│   │   │       └── ScheduleController.php
│   │   ├── Middleware/
│   │   │   ├── RequireRole.php
│   │   │   └── RequirePlanner.php
│   │   └── Requests/
│   │       ├── LoginRequest.php
│   │       ├── RegisterRequest.php
│   │       ├── EmployeeStoreRequest.php
│   │       ├── EmployeeUpdateRequest.php
│   │       ├── ScheduleStoreRequest.php
│   │       └── ScheduleUpdateRequest.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Employee.php
│   │   └── Schedule.php
│   │
│   └── Policies/
│       ├── EmployeePolicy.php
│       └── SchedulePolicy.php
│
├── bootstrap/
│   └── app.php (su Sanctum config)
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_01_18_172249_create_personal_access_tokens_table.php
│   │   ├── 2026_01_18_172559_add_role_to_users_table.php
│   │   ├── 2026_01_18_172703_create_employees_table.php
│   │   └── 2026_01_18_172900_create_schedules_table.php
│   │
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── DemoUsersSeeder.php
│
├── resources/
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       └── dashboard.blade.php
│
├── routes/
│   ├── api.php (API routes)
│   └── web.php (Web routes)
│
├── .env (Database config)
│
├── DOKUMENTACIJA.md
├── GREITAS_PRADZIA.md
├── TESTAI.md
├── SISTEMA_SUDARINYS.md
└── README_SETUP_COMPLETE.md
```

---

## 🔌 API Šaka (API Endpoints Structure)

```
API ROUTES
│
├── POST /api/register ─────────────► AuthController@register
│
├── POST /api/login ────────────────► AuthController@login
│
├── auth:sanctum
│   │
│   ├── GET /api/me ────────────────► AuthController@me
│   │
│   ├── POST /api/logout ──────────► AuthController@logout
│   │
│   ├── GET /api/my-schedule ──────► ScheduleController@mySchedule
│   │
│   ├── role:admin
│   │   │
│   │   ├── GET /api/employees ────► EmployeeController@index
│   │   ├── POST /api/employees ───► EmployeeController@store
│   │   ├── GET /api/employees/{id} → EmployeeController@show
│   │   ├── PUT /api/employees/{id} → EmployeeController@update
│   │   └── DELETE /api/employees/{id} → EmployeeController@destroy
│   │
│   ├── planner (admin + manager)
│   │   │
│   │   ├── GET /api/schedules ────► ScheduleController@index
│   │   ├── POST /api/schedules ───► ScheduleController@store
│   │   ├── GET /api/schedules/{id} → ScheduleController@show
│   │   └── PUT /api/schedules/{id} → ScheduleController@update
│   │
│   └── role:admin
│       └── DELETE /api/schedules/{id} → ScheduleController@destroy
│
└── [public endpoints]
    └── GET /sanctum/csrf-cookie ──► CSRF token
```

---

## 📱 Frontend Srautas

```
START
  │
  ▼
/login
  │ (neautentifikuotas)
  ├─► POST /api/login
  │   │
  │   ├─► Valid ──► localStorage.setItem('token')
  │   │          → Redirect /dashboard
  │   │
  │   └─► Invalid ──► Show error
  │
▼
/dashboard
  │ (su token'u)
  │
  ├─► GET /api/me
  │   └─► Gauti user info
  │
  ├─► GET /api/my-schedule
  │   └─► Parodyti mano grafiką
  │
  ├─► (if admin)
  │   ├─► GET /api/employees
  │   │   └─► Parodyti darbuotojus
  │   │
  │   ├─► POST /api/employees (form)
  │   │   └─► Pridėti darbuotoją
  │   │
  │   └─► DELETE /api/employees/{id}
  │       └─► Trinti darbuotoją
  │
  ├─► (if admin/manager)
  │   ├─► GET /api/schedules
  │   │   └─► Parodyti grafikus
  │   │
  │   ├─► POST /api/schedules (form)
  │   │   └─► Kurti grafiką
  │   │
  │   ├─► PUT /api/schedules/{id}
  │   │   └─► Redaguoti grafiką
  │   │
  │   └─► DELETE /api/schedules/{id}
  │       └─► Trinti grafiką
  │
  └─► POST /api/logout
      └─► Atsijungti

END
```

---

**Sudaryta**: 2026-01-18
**Versija**: 1.0.0
