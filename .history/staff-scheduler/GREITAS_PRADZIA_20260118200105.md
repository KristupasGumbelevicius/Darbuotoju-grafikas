# ⚡ Greitas Pradžios Vadovas

## 🎯 Nustatymas per 5 žingsnius

### 1️⃣ Instaliacija

```bash
# Keisti direktoriją (jei reikia)
cd staff-scheduler

# Instaliuoti priklausomybes
composer install

# Kopijuoti .env failą
cp .env.example .env

# Generuoti aplikacijos raktą
php artisan key:generate
```

### 2️⃣ Duomenų bazė

Atidaryti `.env` failą ir patikrinti:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pamainos
DB_USERNAME=root
DB_PASSWORD=
```

### 3️⃣ Migracija ir Seeder

```bash
# Sukurti lenteles
php artisan migrate

# Pridėti pradinius duomenis
php artisan db:seed
```

### 4️⃣ Serverio paleidimas

```bash
php artisan serve
```

Serveris veikia: **http://127.0.0.1:8000**

### 5️⃣ Prisijungimas

| Rolė | El. paštas | Slaptažodis |
|------|-----------|-----------|
| Admin | admin@test.lt | password |
| Manager | manager@test.lt | password |
| Employee | employee@test.lt | password |

---

## 🔑 Prisijungimo adresai

- **Login**: http://127.0.0.1:8000/login
- **Register**: http://127.0.0.1:8000/register
- **Dashboard**: http://127.0.0.1:8000/dashboard (reikalingas prisijungimas)

---

## 📚 Dokumentacija

- **Pilna dokumentacija**: [DOKUMENTACIJA.md](DOKUMENTACIJA.md)
- **Testai**: [TESTAI.md](TESTAI.md)

---

## 🚨 Jei kažkas neveikia

### MySQL neveikia
```bash
# Windows
mysql -u root

# Arba paleiskite MySQL servisą per Administrative Tools
```

### Klaida: "SQLSTATE[HY000] [2002]"
- Patikrinkite MySQL serverį
- Patikrinkite `.env` nustatymus

### Klaida: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Nusisukti iš naujo
```bash
php artisan migrate:fresh --seed
```

---

## 🎬 Demo scenarijus

1. **Registracija**: Eiti į `/register` ir sukurti naują paskyrą
2. **Prisijungimas**: Grįžti į `/login` ir prisijungti
3. **Admin**: Prisijungti kaip `admin@test.lt` → pridėti darbuotoją → kurti grafiką
4. **Employee**: Prisijungti kaip `employee@test.lt` → peržiūrėti savo grafiką

---

## 📞 API Pavyzdys

### Prisijungimas per API

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@test.lt",
    "password": "password"
  }'
```

**Atsakymas**:
```json
{
  "user": {"id": 1, "name": "Admin", "email": "admin@test.lt", "role": "admin"},
  "token": "1|..."
}
```

### Gauti darbuotojus

```bash
curl -X GET http://127.0.0.1:8000/api/employees \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## 🔐 Rolės ir teisės

| Veiksmas | Admin | Manager | Employee |
|---------|-------|---------|----------|
| Kurti darbuotoją | ✅ | ❌ | ❌ |
| Redaguoti darbuotoją | ✅ | ❌ | ❌ |
| Trinti darbuotoją | ✅ | ❌ | ❌ |
| Kurti grafiką | ✅ | ✅ | ❌ |
| Redaguoti grafiką | ✅ | ✅ | ❌ |
| Trinti grafiką | ✅ | ❌ | ❌ |
| Peržiūrėti visus grafikus | ✅ | ✅ | ❌ |
| Peržiūrėti savo grafiką | ✅ | ✅ | ✅ |

---

## 📁 Projekto struktūra

```
staff-scheduler/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   │   ├── Employee.php
│   │   ├── Schedule.php
│   │   └── User.php
│   └── Policies/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── auth/
│       └── dashboard.blade.php
├── routes/
│   ├── api.php
│   └── web.php
└── ...
```

---

**Gero darbo! 🚀**
