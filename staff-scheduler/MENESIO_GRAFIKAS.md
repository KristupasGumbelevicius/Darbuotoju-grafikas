# 📅 Mėnesio Grafikas ir Lietuvos Darbo Įstatymai

## 🎯 Apžvalga

Sistema dabar integruoja **mėnesio grafiko planavimo** funkciją su **Lietuvos darbo įstatymo** automatine validacija. Tai užtikrina, kad suplanuoti grafikai neviršija nustatyto darbo laiko limitų ir atitinka darbuotojų teises.

---

## 📋 Lietuvos Darbo Įstatymo Reikalavimai

Sistema validuoja šiuos parametrus:

| Reikalavimas | Limitas | Aprašymas |
|-------------|---------|-----------|
| **Maksimalus dieninis darbas** | 12 valandų | Per dieną darbuotojas negali dirbti ilgiau nei 12 valandų |
| **Maksimalus savaitinis darbas** | 40 valandų | Per savaitę darbuotojas negali dirbti ilgiau nei 40 valandų |
| **Maksimalus mėnesinis darbas** | 160 valandų | Per mėnesį darbuotojas negali dirbti ilgiau nei 160 valandų |
| **Iš eilės dirbtos dienos** | max 6 dienos | Darbuotojas negali dirbti daugiau nei 6 iš eilės dienas |
| **Poilsio dienos** | min 1 per savaitę | Kiekvieną savaitę turi būti bent 1 poilsio diena |

---

## 🚀 Nauji API Endpointai

### 1️⃣ Darbuotojo Mėnesio Grafikas

**Darbuotojui žiūrėti savą grafiką:**
```
GET /api/my-monthly?year=2026&month=1
```

**Administracijai žiūrėti konkretaus darbuotojo grafiką:**
```
GET /api/schedules/monthly/{employeeId}?year=2026&month=1
```

**Parametrai:**
- `year` (optional): Metai (default: šiais metais)
- `month` (optional): Mėnuo 1-12 (default: šis mėnuo)

**Atsakymas:**
```json
{
  "employee_id": 1,
  "employee_name": "Jonas Jonaitis",
  "month": "2026-01",
  "month_name": "Sausis",
  "schedule": [
    {
      "date": "2026-01-01",
      "day_name": "Ketvirtadienis",
      "schedules": [
        {
          "id": 1,
          "start_time": "08:00",
          "end_time": "16:00",
          "hours": 8
        }
      ],
      "hours": 8,
      "is_working_day": true
    },
    {
      "date": "2026-01-02",
      "day_name": "Penktadienis",
      "schedules": [],
      "hours": 0,
      "is_working_day": false
    }
  ],
  "summary": {
    "total_hours": 160,
    "working_days": 20,
    "rest_days": 11,
    "average_daily_hours": 8.0,
    "compliant": true
  }
}
```

### 2️⃣ Visų Darbuotojų Mėnesio Grafikas

**Administracijai žiūrėti viso mėnesio grafiką:**
```
GET /api/schedules/monthly-all?year=2026&month=1
```

**Atsakymas:** Masyvas su kiekvieno darbuotojo mėnesio grafiku

---

## ✅ Grafiko Validacija

### Kuomet Validuojamas Grafikas?

1. **Kuriant naują grafiką** (POST `/api/schedules`)
2. **Atnaujinant grafiką** (PUT `/api/schedules/{id}`)

### Validacijos Procesas

Kai suplanuojate naują ar atnaujinote esamą grafiką, sistema automatiškai:

1. ✅ Patikrina, ar vienos dienos darbo laikas ≤ 12 valandų
2. ✅ Patikrina, ar savaitės darbo laikas ≤ 40 valandų
3. ✅ Patikrina, ar mėnesio darbo laikas ≤ 160 valandų
4. ✅ Patikrina, ar nedirbama daugiau nei 6 dienas iš eilės
5. ✅ Patikrina, ar kiekvieną savaitę yra bent 1 poilsio diena

### Klaidos Atsakymas

Jei grafikas **neatitinka** Lietuvos darbo įstatymų:

```json
{
  "message": "Grafikas neatitinka Lietuvos darbo įstatymų",
  "errors": [
    "Savaitės darbo laikas negali viršyti 40 valandų. Šią savaitę jau suplanuota 38.5 valandos."
  ],
  "stats": {
    "daily_hours": 8.5,
    "weekly_hours": 38.5,
    "monthly_hours": 152.0,
    "consecutive_days": 3,
    "rest_days": 2
  }
}
```

### Sėkmės Atsakymas

Jei grafikas **atitinka** Lietuvos darbo įstatymų:

```json
{
  "id": 1,
  "employee_id": 1,
  "date": "2026-01-20",
  "start_time": "08:00",
  "end_time": "17:00",
  "created_by": 1,
  "employee": {
    "id": 1,
    "user_id": 2,
    "user": {
      "id": 2,
      "name": "Jonas Jonaitis",
      "email": "jonas@example.com",
      "role": "employee"
    }
  },
  "creator": {
    "id": 1,
    "name": "Admin"
  }
}
```

---

## 📊 Taikymo Pavyzdžiai

### Pavyzdys 1: Sukurimas Grafiko Eilutės

```bash
curl -X POST http://localhost:8000/api/schedules \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "employee_id": 1,
    "date": "2026-01-20",
    "start_time": "08:00",
    "end_time": "17:00"
  }'
```

**Jei sėkminga (201):**
```json
{
  "id": 1,
  "employee_id": 1,
  "date": "2026-01-20",
  "start_time": "08:00",
  "end_time": "17:00",
  ...
}
```

**Jei klaida (422):**
```json
{
  "message": "Grafikas neatitinka Lietuvos darbo įstatymų",
  "errors": [
    "Vienos dienos darbo laikas negali viršyti 12 valandų. Jūs nurodėte 13.0 valandas."
  ]
}
```

### Pavyzdys 2: Mėnesio Peržvalga

```bash
curl http://localhost:8000/api/my-monthly?year=2026&month=1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

Gausime pilną mėnesio grafiką su:
- Kiekvienos dienos darbo valandų
- Iš viso dirbto valandų per mėnesį
- Poilsio dienų skaičių
- Atitikties statusą Lietuvos darbo įstatymams

---

## 🔒 Autorizacija

| Endpointas | Admin | Manager | Employee |
|-----------|-------|---------|----------|
| GET `/api/schedules` | ✅ | ✅ | ❌ |
| POST `/api/schedules` | ✅ | ✅ | ❌ |
| GET `/api/schedules/monthly-all` | ✅ | ✅ | ❌ |
| GET `/api/schedules/monthly/{id}` | ✅ | ✅ | ❌ |
| GET `/api/my-monthly` | ✅ | ✅ | ✅ |
| DELETE `/api/schedules/{id}` | ✅ | ❌ | ❌ |

---

## 📝 Implementacijos Detalės

### ScheduleValidationService

Pagrindinis servisas (`app/Services/ScheduleValidationService.php`) yra atsakingas už:

1. **validateScheduleEntry()** - Validuoja grafiką pagal Lietuvos darbo įstatymus
2. **getMonthlySchedule()** - Grąžina pilną darbuotojo mėnesio grafiką
3. **getMonthlyScheduleForAllEmployees()** - Grąžina visų darbuotojų mėnesio grafiką

### ScheduleController

Kontroleris naudoja `ScheduleValidationService` validuoti grafiką prieš saugojimą duomenų bazėje.

---

## 🎓 Dokumentacijos Šaltiniai

- [Lietuvos Darbo Kodeksas](https://e-seimas.lrs.lt/portal/reguliavimas/tekstas?docid=14922)
- [Darbo Santykiai Lietuvoje](https://www.vlk.lt/)

---

## 🐛 Problemos Sprendimas

**Q: Negali sukurti grafiko, nes viršijas darbo valandas?**
A: Patikrinkite `errors` masyvą sąraše - pamatysit konkrečią priežastį. Gali reikėti paskirstyti darbuotojo valandas kitoms dienoms.

**Q: Kaip peržiūrėti mėnesio grafiką?**
A: Naudokite `GET /api/my-monthly` arba `GET /api/schedules/monthly/{employeeId}` su `year` ir `month` parametrais.

---
