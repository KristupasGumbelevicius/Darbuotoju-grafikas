# Testavimo Vadovas - Darbuotojų grafikų planavimo sistema

## 🚀 Pasiruošimas testams

### 1. Serverio paleidimas

```bash
php artisan serve
```

Serveris turėtų būti pasiekiamas: `http://127.0.0.1:8000`

### 2. Duomenų bazės paruošimas

```bash
php artisan migrate:fresh --seed
```

Tai ištrinš visus duomenis ir iš naujo inicijuos duomenų bazę su pradiniais duomenimis.

## 📝 Test Scenarijai

### Scenario 1: Registracija

#### Žingsniai:
1. Eiti į `http://127.0.0.1:8000/register`
2. Užpildyti formą:
   - Vardas: "Petras Novalis"
   - El. paštas: "petras@example.com"
   - Slaptažodis: "password123"
3. Spausti "Registruotis"

#### Tikėtinas rezultatas:
- ✅ Rodomas pranešimas: "Registracija sėkminga! Administratorius netrukus patvirtins jūsų paskyrą."
- ✅ Forma atkurta
- ✅ Vartotojas sukurtas duomenų bazėje su role = "employee"

---

### Scenario 2: Prisijungimas (Admin)

#### Žingsniai:
1. Eiti į `http://127.0.0.1:8000/login`
2. Įvesti:
   - El. paštas: `admin@test.lt`
   - Slaptažodis: `password`
3. Spausti "Prisijungti"

#### Tikėtinas rezultatas:
- ✅ Nukreipiamas į `/dashboard`
- ✅ Rodomas "Sveiki, Admin!"
- ✅ Matyti visos lentos:
  - Mano grafikas
  - Darbuotojai
  - Visi grafikai
  - Kurti grafiką

---

### Scenario 3: Prisijungimas (Manager)

#### Žingsniai:
1. Eiti į `http://127.0.0.1:8000/login`
2. Įvesti:
   - El. paštas: `manager@test.lt`
   - Slaptažodis: `password`
3. Spausti "Prisijungti"

#### Tikėtinas rezultatas:
- ✅ Nukreipiamas į `/dashboard`
- ✅ Rodomas "Sveiki, Manager!"
- ✅ Matyti lentos:
  - Mano grafikas
  - Visi grafikai
  - Kurti grafiką
- ❌ NEMATYTI lentos "Darbuotojai"

---

### Scenario 4: Prisijungimas (Employee)

#### Žingsniai:
1. Eiti į `http://127.0.0.1:8000/login`
2. Įvesti:
   - El. paštas: `employee@test.lt`
   - Slaptažodis: `password`
3. Spausti "Prisijungti"

#### Tikėtinas rezultatas:
- ✅ Nukreipiamas į `/dashboard`
- ✅ Rodomas "Sveiki, Employee!"
- ✅ Matyti tik lenta:
  - Mano grafikas
- ❌ NEMATYTI lentos:
  - Darbuotojai
  - Visi grafikai
  - Kurti grafiką

---

### Scenario 5: Darbuotojo pridėjimas (Admin)

#### Žingsniai:
1. Prisijungti kaip `admin@test.lt`
2. Spausti lentas "Darbuotojai"
3. Spausti "+ Pridėti darbuotoją"
4. Užpildyti formą:
   - Vardas: "Jonas Petraitis"
   - El. paštas: "jonas@example.com"
   - Slaptažodis: "secure123"
   - Rolė: "employee"
   - Pareigos: "Programuotojas"
   - Padalinys: "IT"
5. Spausti "Pridėti darbuotoją"

#### Tikėtinas rezultatas:
- ✅ Rodomas pranešimas: "✓ Darbuotojas sėkmingai pridėtas!"
- ✅ Nukreipiamas į "Darbuotojai" lentos
- ✅ Naujas darbuotojas rodomas sąraše
- ✅ Galima trinti darbuotoją

---

### Scenario 6: Grafico kūrimas (Admin/Manager)

#### Žingsniai:
1. Prisijungti kaip `admin@test.lt`
2. Spausti lentos "Kurti grafiką"
3. Užpildyti formą:
   - Darbuotojas: "Employee" (iš dropdown)
   - Data: "2026-01-19"
   - Pradžia: "09:00"
   - Pabaiga: "17:00"
4. Spausti "Sukurti grafiką"

#### Tikėtinas rezultatas:
- ✅ Rodomas pranešimas: "✓ Grafikas sėkmingai sukurtas!"
- ✅ Nukreipiamas į "Visi grafikai" lentos
- ✅ Naujas grafikas rodomas sąraše
- ✅ Grafikas turi darbuotojo vardą, datą, laikus

---

### Scenario 7: Mano grafico peržiūra (Employee)

#### Žingsniai:
1. Prisijungti kaip `employee@test.lt`
2. Lenta "Mano grafikas" turėtų būti jau atidaryta
3. Peržiūrėti sukurtus grafikus

#### Tikėtinas rezultatas:
- ✅ Matyti tik savo grafikus
- ✅ Rodomos datos, pradžios ir pabaigos laikai
- ✅ Skaičiuojama trukmė (jei 09:00-17:00 = 8h)

---

### Scenario 8: Atsijungimas

#### Žingsniai:
1. Būti prisijungus
2. Spausti "Atsijungti"

#### Tikėtinas rezultatas:
- ✅ Nukreipiamas į `/login`
- ✅ Tokenas ištrintas iš localStorage
- ✅ Negalima pasiekti `/dashboard` be prisijungimo

---

## 🔐 API Testai (su Postman arba cURL)

### 1. Prisijungimas per API

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@test.lt","password":"password"}'
```

**Tikėtinas atsakymas** (status 200):
```json
{
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@test.lt",
    "role": "admin"
  },
  "token": "1|3kdkfjskdjfksjdflsd..."
}
```

### 2. Gauti prisijungusį vartotoją

```bash
curl -X GET http://127.0.0.1:8000/api/me \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

### 3. Gauti visus darbuotojus (tik Admin)

```bash
curl -X GET http://127.0.0.1:8000/api/employees \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Jei naudotojas yra Manager arba Employee**:
- **Tikėtinas atsakymas**: status 403 - "Forbidden"

### 4. Kurti darbuotoją (tik Admin)

```bash
curl -X POST http://127.0.0.1:8000/api/employees \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "name": "New Employee",
    "email": "new@example.com",
    "password": "password123",
    "role": "employee",
    "position": "Developer",
    "department": "IT"
  }'
```

### 5. Kurti grafiką (Admin/Manager)

```bash
curl -X POST http://127.0.0.1:8000/api/schedules \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "employee_id": 1,
    "date": "2026-01-19",
    "start_time": "09:00",
    "end_time": "17:00"
  }'
```

### 6. Gauti savo grafiką (visi vartotojai)

```bash
curl -X GET http://127.0.0.1:8000/api/my-schedule \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

### 7. Atsijungti

```bash
curl -X POST http://127.0.0.1:8000/api/logout \
  -H "Authorization: Bearer {token}"
```

---

## 🐛 Klaidų testai

### 1. Neteisingas prisijungimas

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@test.lt","password":"wrongpassword"}'
```

**Tikėtinas atsakymas** (status 422):
```json
{
  "message": "Neteisingi prisijungimo duomenys.",
  "errors": {
    "email": ["Neteisingi prisijungimo duomenys."]
  }
}
```

### 2. Kurti darbuotoją be autentifikacijos

```bash
curl -X POST http://127.0.0.1:8000/api/employees \
  -H "Content-Type: application/json" \
  -d '{"name":"Test","email":"test@test.com","password":"password"}'
```

**Tikėtinas atsakymas** (status 401):
```json
{
  "message": "Unauthenticated"
}
```

### 3. Manager bandantis trinti darbuotoją

```bash
curl -X DELETE http://127.0.0.1:8000/api/employees/1 \
  -H "Authorization: Bearer {manager_token}"
```

**Tikėtinas atsakymas** (status 403):
```json
{
  "error": "Forbidden"
}
```

---

## ✅ Sukomplektuotas checklist

- [ ] Registracija veikia
- [ ] Admin prisijungimas veikia
- [ ] Manager prisijungimas veikia
- [ ] Employee prisijungimas veikia
- [ ] Admin gali pridėti darbuotojus
- [ ] Admin gali kurti grafikus
- [ ] Manager gali kurti grafikus
- [ ] Employee negali kurti grafikus
- [ ] Employee gali peržiūrėti savo grafiką
- [ ] Manager negali trinti darbuotojų
- [ ] Atsijungimas veikia
- [ ] API endpoints veikia su tinkamais tokenais
- [ ] Prieigos kontrolė veikia (403, 401 atsakymai)

---

## 📞 Problemų sprendimas

### Problema: "Unauthenticated"
- Patikrinkite, ar tokenas yra teisingas
- Patikrinkite, ar tokenas nepasibaigė
- Atsijunkite ir prisiјunkite iš naujo

### Problema: "Forbidden"
- Patikrinkite vartotojo rolę
- Supraskite, kuri rolė turi prieigą prie tos operacijos
- Admin > Manager > Employee (pagal teises)

### Problema: Duomenys nesisaugomi
- Patikrinkite MySQL serverį
- Patikrinkite `.env` duomenų bazės nustatymus
- Paleiskite `php artisan migrate` iš naujo

---

**Data**: 2026-01-18  
**Versija**: 1.0.0
