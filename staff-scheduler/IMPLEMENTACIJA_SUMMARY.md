# ✅ Implementuotos Funkcijos: Mėnesio Grafikas + Lietuvos Darbo Įstatymai

## 🎯 Kas Buvo Pridėta?

Sistema dabar palaiko **mėnesio grafiko planavimą** su **automatiniu Lietuvos darbo įstatymo validavimu**.

---

## 📦 Nauji Failai

### 1. ScheduleValidationService
**Vieta:** `app/Services/ScheduleValidationService.php`

**Funkcijos:**
- ✅ Validuoja grafikus pagal Lietuvos darbo kodeksą
- ✅ Maksimalus dieninis darbo laikas: **12 valandų**
- ✅ Maksimalus savaitinis darbo laikas: **40 valandų**
- ✅ Maksimalus mėnesinis darbo laikas: **160 valandų**
- ✅ Maksimalus iš eilės dirbtas dienos: **6 dienos**
- ✅ Minimalus poilsio dienų per savaitę: **1 diena**
- ✅ Generuoja mėnesio grafikus darbuotojams

---

## 🔄 Atnaujinti Failai

### 1. ScheduleController
**Vieta:** `app/Http/Controllers/Api/ScheduleController.php`

**Pridėtos funkcijos:**
- `monthlySchedule(employeeId)` - Darbuotojo mėnesio grafikas
- `monthlyScheduleAll()` - Visų darbuotojų mėnesio grafikas
- `myMonthlySchedule()` - Mano mėnesio grafikas
- Automatinis validavimas kuriant/atnaujinant grafiką

### 2. ScheduleStoreRequest
**Vieta:** `app/Http/Requests/ScheduleStoreRequest.php`

**Pridėta:** Lietuviški klaidų pranešimai

### 3. ScheduleUpdateRequest
**Vieta:** `app/Http/Requests/ScheduleUpdateRequest.php`

**Pridėta:** Lietuviški klaidų pranešimai

### 4. Routes (api.php)
**Vieta:** `routes/api.php`

**Naujos routes:**
```php
GET  /api/my-monthly                         // Darbuotojo mėnesio grafikas
GET  /api/schedules/monthly-all              // Visų darbuotojų mėnesio grafikas
GET  /api/schedules/monthly/{employeeId}     // Konkretaus darbuotojo mėnesio grafikas
```

---

## 📋 Kaip Naudoti?

### 1️⃣ Sukurti Grafiką (su Validacija)

```bash
POST /api/schedules
{
  "employee_id": 1,
  "date": "2026-01-20",
  "start_time": "08:00",
  "end_time": "16:00"
}
```

**Jei viršija 12 valandų per dieną:**
```json
{
  "message": "Grafikas neatitinka Lietuvos darbo įstatymų",
  "errors": [
    "Vienos dienos darbo laikas negali viršyti 12 valandų. Jūs nurodėte 13.0 valandas."
  ]
}
```

**Jei viršija 40 valandų per savaitę:**
```json
{
  "message": "Grafikas neatitinka Lietuvos darbo įstatymų",
  "errors": [
    "Savaitės darbo laikas negali viršyti 40 valandų. Šią savaitę jau suplanuota 38.0 valandos."
  ]
}
```

**Jei viršija 160 valandų per mėnesį:**
```json
{
  "message": "Grafikas neatitinka Lietuvos darbo įstatymų",
  "errors": [
    "Mėnesio darbo laikas negali viršyti 160 valandų. Šį mėnesį jau suplanuota 158.0 valandos."
  ]
}
```

### 2️⃣ Peržiūrėti Mėnesio Grafiką

```bash
# Darbuotojas peržiūri savą grafiką
GET /api/my-monthly?year=2026&month=1

# Admin peržiūri darbuotojo grafiką
GET /api/schedules/monthly/1?year=2026&month=1

# Admin peržiūri visų darbuotojų grafiką
GET /api/schedules/monthly-all?year=2026&month=1
```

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
      "schedules": [{
        "id": 1,
        "start_time": "08:00",
        "end_time": "16:00",
        "hours": 8
      }],
      "hours": 8,
      "is_working_day": true
    },
    ...
  ],
  "summary": {
    "total_hours": 160,
    "working_days": 20,
    "rest_days": 11,
    "average_daily_hours": 8.0,
    "compliant": true  // ✅ Atitinka Lietuvos įstatymus
  }
}
```

---

## 🎉 Privalumai

1. ✅ **Automatinis Validavimas** - Sistema automatiškai atmeta grafikus, kurie neatitinka Lietuvos darbo įstatymų
2. ✅ **Mėnesio Peržvalga** - Galima matyti pilną mėnesio grafiką su statistikomis
3. ✅ **Atitikties Tikrinimas** - Aiškiai rodoma, ar grafikas atitinka įstatymus
4. ✅ **Lietuviški Pranešimai** - Visi klaidų pranešimai lietuviškai
5. ✅ **Detalios Statistikos** - Kiekvienas mėnesio grafikas pateikia:
   - Bendras darbo valandas
   - Darbo dienų skaičių
   - Poilsio dienų skaičių
   - Vidutinį darbo dienų valandas

---

## 📖 Daugiau Informacijos

Žiūrėkite detalią dokumentaciją: [MENESIO_GRAFIKAS.md](MENESIO_GRAFIKAS.md)

---

## 🔄 Sekantys Žingsniai

Jei norite testuoti naują funkciją:

1. **Paleiskite serverį:**
   ```bash
   php artisan serve
   ```

2. **Sukurkite testinių grafikų:**
   ```bash
   curl -X POST http://localhost:8000/api/schedules \
     -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Content-Type: application/json" \
     -d '{
       "employee_id": 1,
       "date": "2026-01-20",
       "start_time": "08:00",
       "end_time": "16:00"
     }'
   ```

3. **Peržiūrėkite mėnesio grafiką:**
   ```bash
   curl http://localhost:8000/api/my-monthly?year=2026&month=1 \
     -H "Authorization: Bearer YOUR_TOKEN"
   ```

---

**Viskas veikia! Sistema dabar palaiko mėnesio grafiką su Lietuvos darbo įstatymo validavimu. 🎉**
