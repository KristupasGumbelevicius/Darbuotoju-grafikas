# 📑 DOKUMENTACIJOS INDEKSAS

## 🎯 Pradžia čia!

Jei tai pirmasis jūsų apsilankymas, pradėkite nuo šio:

### 1. **[GREITAS_PRADZIA.md](GREITAS_PRADZIA.md)** ⚡ (5 min)
   - Nustatymas per 5 žingsnius
   - Prisijungimo duomenys
   - Rolės ir teisės

### 2. **[README_SETUP_COMPLETE.md](README_SETUP_COMPLETE.md)** 🎉 (3 min)
   - Sistema pilnai paruošta
   - Kas buvo sukurta
   - Paruoštumo checklist

---

## 📚 Išsamii Dokumentacija

### 3. **[DOKUMENTACIJA.md](DOKUMENTACIJA.md)** 📖
   - Pilna techibnė dokumentacija
   - Instaliacija žingsnis po žingsnio
   - API reference
   - Darbuotojų rolės
   - Klaidų sprendimas

### 4. **[ARHITEKTURA.md](ARHITEKTURA.md)** 🏗️
   - Sistemos architektūra
   - Duomenų bazės schema
   - API srautas
   - Duomenų srautos diagramos
   - Failų struktūra

---

## 🧪 Testavimas

### 5. **[TESTAI.md](TESTAI.md)** 🧪
   - 8 išsamūs test scenarijai
   - API testai su cURL/Postman
   - Klaidų scenarijai
   - Sukomplektuotas checklist
   - Problemų sprendimas

---

## 📋 Sistemos Informacija

### 6. **[SISTEMA_SUDARINYS.md](SISTEMA_SUDARINYS.md)** 📋
   - Kas buvo sukurta
   - Failų vietos
   - Funkcionalumo sąrašas
   - Pilnos sudėtinės dalys

---

## 🗂️ Dokumentacijos Žemėlapis

```
┌─────────────────────────────────────────────────┐
│     DOKUMENTACIJOS STRUKTŪRA (jūs čia)          │
└─────────────────────────────────────────────────┘

INDEX
  │
  ├─ GREITAS_PRADZIA
  │  ├─ Nustatymas
  │  ├─ Prisijungimas
  │  └─ Rolės
  │
  ├─ README_SETUP_COMPLETE
  │  ├─ Kas paruošta
  │  ├─ Checklist
  │  └─ Demo scenarijai
  │
  ├─ DOKUMENTACIJA
  │  ├─ Instaliacija
  │  ├─ API dokumentacija
  │  ├─ Problemu sprendimas
  │  └─ Darbuotojų rolės
  │
  ├─ ARHITEKTURA
  │  ├─ Sistemos schempos
  │  ├─ Duomenų bazė
  │  ├─ Srautai
  │  └─ Failų vietos
  │
  ├─ TESTAI
  │  ├─ Test scenarijai
  │  ├─ API testai
  │  ├─ Klaidų testai
  │  └─ Checklist
  │
  └─ SISTEMA_SUDARINYS
     ├─ Kas sukurta
     ├─ Failo vietos
     └─ Funkcionalumas
```

---

## 🚀 Greitas Pradžios Užduočių Sąrašas

### Pirma kartą naudojant (5 min)

- [ ] Atidaryti **GREITAS_PRADZIA.md**
- [ ] Paleisti: `php artisan serve`
- [ ] Eiti į: `http://127.0.0.1:8000/login`
- [ ] Prisijungti kaip: `admin@test.lt` / `password`
- [ ] Peržiūrėti dashboard

### Norėdami suprasti sistemą (10 min)

- [ ] Perskaitykite **README_SETUP_COMPLETE.md**
- [ ] Perskaitykite **ARHITEKTURA.md**
- [ ] Supraskite duomenų bazės schemą

### Norėdami pilnai suprasti (30 min)

- [ ] Perskaitykite **DOKUMENTACIJA.md**
- [ ] Perskaitykite **SISTEMA_SUDARINYS.md**
- [ ] Supraskite API endpoints

### Norėdami testuoti (20 min)

- [ ] Atidaryti **TESTAI.md**
- [ ] Sekite Test Scenario 1-8
- [ ] Testuokite API endpoints

---

## 📞 Greitoji Pagalba

### ❓ Kaip paleisti?
→ **[GREITAS_PRADZIA.md](GREITAS_PRADZIA.md)** - Žingsniai 1-5

### ❓ Kaip prisijungti?
→ **[GREITAS_PRADZIA.md](GREITAS_PRADZIA.md)** - Prisijungimo duomenys

### ❓ Kaip naudoti API?
→ **[DOKUMENTACIJA.md](DOKUMENTACIJA.md)** - API dokumentacija

### ❓ Kaip testuoti?
→ **[TESTAI.md](TESTAI.md)** - Testų scenarijai

### ❓ Kaip veikia architektūra?
→ **[ARHITEKTURA.md](ARHITEKTURA.md)** - Schempos ir diagramos

### ❓ Kas buvo sukurta?
→ **[SISTEMA_SUDARINYS.md](SISTEMA_SUDARINYS.md)** - Pilnas inventorius

### ❓ Kaip spręsti problemas?
→ **[DOKUMENTACIJA.md](DOKUMENTACIJA.md)** - Problemų sprendimas

---

## 🔑 Raktiniai Konceptai

### Rolės ir Teisės
```
Admin    → Viskas
Manager  → Grafikų planavimas
Employee → Tik savo grafikas
```

### Autentifikacija
```
Token-based (Bearer Token)
Laravel Sanctum
```

### Autorizacija
```
Role-based access control (RBAC)
Middleware (role:admin, planner)
Policies (EmployeePolicy, SchedulePolicy)
```

---

## 📊 Sistemos Statistika

```
Kontroleriai:       3  (Auth, Employee, Schedule)
Modeliai:           3  (User, Employee, Schedule)
Migrations:         7  (users, employees, schedules, tokens...)
Middleware:         2  (RequireRole, RequirePlanner)
Policies:           2  (EmployeePolicy, SchedulePolicy)
Requests:           6  (Login, Register, Employee, Schedule)
Views:              3  (login, register, dashboard)
API Routes:        19  (auth, employees, schedules)
Dokumentacijos:     6  (+ šis indeksas = 7)
```

---

## 🎯 Baigiamojo Darbo Reikalavimai

✅ **Autentifikacija**
- Token-based API
- Registracija ir prisijungimas
- Atsijungimas

✅ **Autorizacija**
- Role-based access control
- Middleware patikra
- Policies

✅ **Grafikų planavimas**
- Kurti grafikus
- Redaguoti grafikus
- Trinti grafikus
- Peržiūrėti grafikus

✅ **Darbuotojų valdymas**
- Kurti darbuotojus
- Redaguoti darbuotojus
- Trinti darbuotojus
- Peržiūrėti darbuotojus

✅ **Frontend**
- Prisijungimo forma
- Registracijos forma
- Dashboard
- Valdymo sąsaja

✅ **API**
- REST API
- JSON responses
- Proper HTTP status codes

✅ **Dokumentacija**
- API dokumentacija
- Setup vadovas
- Testing vadovas
- Architektūros aprašas

---

## 🔗 Failų Nuorodų Žemėlapis

| Dokumentacija | Tikslas | Dydis | Laikas |
|--------------|---------|--------|--------|
| [GREITAS_PRADZIA.md](GREITAS_PRADZIA.md) | Pradžia | Mažas | 5 min |
| [README_SETUP_COMPLETE.md](README_SETUP_COMPLETE.md) | Suvestinė | Mažas | 3 min |
| [DOKUMENTACIJA.md](DOKUMENTACIJA.md) | Pilna | Didelis | 30 min |
| [ARHITEKTURA.md](ARHITEKTURA.md) | Techninis | Didelis | 20 min |
| [TESTAI.md](TESTAI.md) | Testavimas | Didelis | 20 min |
| [SISTEMA_SUDARINYS.md](SISTEMA_SUDARINYS.md) | Inventorius | Vidutinis | 15 min |

---

## 💡 Patarimai

1. **Pradėkite nuo**: GREITAS_PRADZIA.md
2. **Tada supraskite**: README_SETUP_COMPLETE.md + ARHITEKTURA.md
3. **Tada testuokite**: TESTAI.md
4. **Tada nagrinėkite**: DOKUMENTACIJA.md
5. **Jei reikia detalių**: SISTEMA_SUDARINYS.md

---

## ✅ Greita Checklist

- [ ] Perskaityti GREITAS_PRADZIA.md
- [ ] Paleisti `php artisan serve`
- [ ] Prisijungti į /login
- [ ] Peržiūrėti dashboard
- [ ] Perskaityti ARHITEKTURA.md
- [ ] Testuoti pagal TESTAI.md
- [ ] Peržiūrėti DOKUMENTACIJA.md

---

## 🎓 Baigiamojo Darbo Submisija

Kai pateikiamete baigiamąjį darbą, įtraukite:

1. ✅ Šią dokumentaciją
2. ✅ Šaltinio kodą (github repo)
3. ✅ Duomenų bazės dump'ą (opcionaliai)
4. ✅ Testavimo rezultatus
5. ✅ API Postman collection (opcionaliai)

---

## 📧 Kontaktai

Sistemos administratorius: `admin@test.lt`

---

**Paskutinis atnaujinimas**: 2026-01-18  
**Versija**: 1.0.0  
**Status**: ✅ PRODUCTION READY

---

**Sveikiname su baigiamuoju darbu! 🎓🚀**

Pradėkite: [GREITAS_PRADZIA.md](GREITAS_PRADZIA.md)
