# 📅 Darbuotojų grafikų planavimo sistema

Šis projektas yra darbuotojų grafikų planavimo sistema, sukurta su Laravel 12 ir Laravel Sanctum API autentifikacija.

## 🎯 Funkcionalumas

- ✅ **Autentifikacija**: Registracija ir prisijungimas su token-based API
- ✅ **Autorizacija**: Dvi rolės - administratoriaus ir vadybininko
- ✅ **Darbuotojų valdymas**: Tik administratorius gali kurti ir valdyti darbuotojus
- ✅ **Grafikų planavimas**: Vadybininkai ir administratoriai gali kurti darbuotojų grafikus
- ✅ **Mano grafikas**: Darbuotojai gali peržiūrėti tik savo grafiką
- ✅ **Pilna prieigos kontrolė**: Tinkama autorizacija pagal vartotojo rolę

## 🛠 Technologijos

- **Backend**: Laravel 12
- **Autentifikacija**: Laravel Sanctum
- **Duomenų bazė**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)

## 📋 Vartotojų rolės

### Admin (Administratorius)
- Pilnas prieigos teisės sistemos
- Gali kurti, redaguoti ir trinti darbuotojus
- Gali kurti, redaguoti ir trinti grafikus
- Gali peržiūrėti visus grafikus

### Manager (Vadybininkas)
- Gali kurti ir redaguoti grafikus (tik sudarytus jų)
- Gali peržiūrėti visus grafikus
- Negali valdyti darbuotojų

### Employee (Darbuotojas)
- Gali tik peržiūrėti savo grafiką
- Negali kurti ar redaguoti grafikų

## 🚀 Instaliacija

### 1. Reikalingi komponentai
- PHP 8.2+
- Composer
- MySQL

### 2. Klonuoti/nusisukti projektą

```bash
cd staff-scheduler
```

### 3. Nustatyti aplinką

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigūruoti duomenų bazę

Atidaryti `.env` failą ir nustatyti:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pamainos
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Įdiegti priklausomybes

```bash
composer install
```

### 6. Atlikti migraciją

```bash
php artisan migrate
```

### 7. Pradiniai duomenys (seeders)

```bash
php artisan db:seed
```

Tai sukurs šias parinktines paskyras:
- **Admin**: `admin@test.lt` / `password`
- **Manager**: `manager@test.lt` / `password`
- **Employee**: `employee@test.lt` / `password`

### 8. Paleisti serverį

```bash
php artisan serve
```

Servelis bus pasiekiamas adresu: `http://127.0.0.1:8000`

## 🔐 Autentifikacija

### Registracija
```bash
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}
```

### Prisijungimas
```bash
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

**Atsakymas**:
```json
{
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "employee"
  },
  "token": "1|3kdkfjskdjfksjdflsd..."
}
```

### Atsijungimas
```bash
POST /api/logout
Authorization: Bearer {token}
```

## 📡 API Endpoints

### Autentifikacija
- `POST /api/register` - Registruotis
- `POST /api/login` - Prisijungti
- `GET /api/me` - Gauti prisijungusį vartotoją
- `POST /api/logout` - Atsijungti

### Darbuotojai (tik Admin)
- `GET /api/employees` - Gauti visus darbuotojus
- `POST /api/employees` - Kurti naują darbuotoją
- `GET /api/employees/{id}` - Gauti darbuotoją
- `PUT /api/employees/{id}` - Atnaujinti darbuotoją
- `DELETE /api/employees/{id}` - Trinti darbuotoją

### Grafikai
- `GET /api/my-schedule` - Mano grafikas (visi vartotojai)
- `GET /api/schedules` - Visi grafikai (Admin/Manager)
- `POST /api/schedules` - Kurti grafiką (Admin/Manager)
- `GET /api/schedules/{id}` - Gauti grafiką (Admin/Manager)
- `PUT /api/schedules/{id}` - Atnaujinti grafiką (Admin/Manager)
- `DELETE /api/schedules/{id}` - Trinti grafiką (Admin)

## 🌐 Web Aplikacija

### Prisijungimo puslapis
- URL: `/login`
- Formos registracija: el. paštas, slaptažodis

### Registracijos puslapis
- URL: `/register`
- Formos: vardas, el. paštas, slaptažodis

### Darbuotojų valdymas (Admin)
- Darbuotojų peržiūra
- Darbuotojo pridėjimas
- Darbuotojo trynimas

### Grafikų peržiūra
- **Mano grafikas** - visi vartotojai gali peržiūrėti savo grafiką
- **Visi grafikai** - Admin/Manager gali peržiūrėti visus grafikus
- **Kurti grafiką** - Admin/Manager gali kurti grafikus

## 🔒 Saugumo funkcijos

1. **Token-based Authentication**: Naudojamas Laravel Sanctum
2. **Role-based Access Control (RBAC)**: Pagal vartotojo rolę
3. **Middleware Authorization**: `RequireRole` ir `RequirePlanner` middleware
4. **Policies**: `EmployeePolicy` ir `SchedulePolicy`
5. **Password Hashing**: Slaptažodžiai šifruoti naudojant `bcrypt`

## 📊 Duomenų bazės schema

### Users
- id, name, email, password, role, created_at, updated_at

### Employees
- id, user_id, position, department, created_at, updated_at

### Schedules
- id, employee_id, date, start_time, end_time, created_by, created_at, updated_at

## 🧪 Testavimas

### Su Postman arba cURL

1. Registruotis arba prisijungti
2. Kopijuoti `token` iš atsakymo
3. Pridėti `Authorization: Bearer {token}` prie visų užklausų
4. Testuoti endpoints

### Pavyzdys su cURL:

```bash
# Prisijungimas
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@test.lt","password":"password"}'

# Gauti visus darbuotojus (reikalingas token)
curl -X GET http://127.0.0.1:8000/api/employees \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## 📝 Pastabos

- Registracija yra atidara, bet tik administratorius gali sukurti darbuotojus su specifinėmis rolėmis
- Administratorius yra nustatytas per seeder
- Slaptažodžio ilgis minimum 6 simboliai

## 🐛 Problemų sprendimas

### Duomenų bazė neveikia
- Patikrinkite `.env` duomenų bazės nustatymus
- Patikrinkite, ar MySQL servelis veikia
- Paleiskite `php artisan migrate --fresh` iš naujo

### Token negalioja
- Patikrinkite, ar tokenas yra galiojantis
- Atsijunkite ir prisiјunkite iš naujo

### Grafikas nerodo duomenų
- Patikrinkite, ar duomenų bazės migracija atlikta
- Paleiskite seeders su `php artisan db:seed`

## 📧 Kontaktai

Jei turite klausimų, susisiekite su administratoriumi: admin@test.lt

---

**Versija**: 1.0.0  
**Paskutinė atnaujinimas**: 2026-01-18
