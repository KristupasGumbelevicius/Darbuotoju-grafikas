# 📅 Darbuotojų Grafikų Planavimo Sistema

**Laravel 12 + Sanctum API + Token-Based Authentication**

---

## 🎯 Bendras Aprašymas

Tai pilnakraštė darbuotojų grafikų planavimo sistema sukurta Laravel ekosistemoje su šiomis funkcijomis:

- ✅ **Autentifikacija**: Token-based API (Laravel Sanctum)
- ✅ **Autorizacija**: Role-based access control (3 rolės)
- ✅ **Grafikų planavimas**: Kurti, redaguoti, trinti grafikus
- ✅ **Darbuotojų valdymas**: Tik administratoriai
- ✅ **Frontend sąsaja**: HTML5 + CSS3 + Vanilla JavaScript
- ✅ **API**: RESTful endpoints su tinkama prieigos kontrole

---

## 🚀 GREITA PRADŽIA (3 žingsniai)

```bash
# 1. Paleisti serverį
php artisan serve

# 2. Atidaryti naršyklę
http://127.0.0.1:8000/login

# 3. Prisijungti
admin@test.lt / password
```

---

## 📚 DOKUMENTACIJA

**Pradėkite nuo čia:**

1. **[SUMMARY.md](SUMMARY.md)** - Galutinė suvestinė (PRADĖKITE ČIA!)
2. **[INDEX.md](INDEX.md)** - Dokumentacijos indeksas
3. **[GREITAS_PRADZIA.md](GREITAS_PRADZIA.md)** - 5 žingsnių nustatymas
4. **[DOKUMENTACIJA.md](DOKUMENTACIJA.md)** - Pilna dokumentacija
5. **[ARHITEKTURA.md](ARHITEKTURA.md)** - Sistemos architektūra
6. **[TESTAI.md](TESTAI.md)** - Testų scenarijai

---

## 🔑 Prisijungimo Duomenys

| Rolė | El. paštas | Slaptažodis |
|------|-----------|-----------|
| Admin | admin@test.lt | password |
| Manager | manager@test.lt | password |
| Employee | employee@test.lt | password |

---

## 📋 Kas Sukurta?

✅ 3 API kontroleriai (Auth, Employee, Schedule)  
✅ 19 API endpoints  
✅ 3 duomenų modeliai  
✅ 7 duomenų bazės migracijų  
✅ 2 middleware (RequireRole, RequirePlanner)  
✅ 2 policies (Employee, Schedule)  
✅ 3 frontend views (login, register, dashboard)  
✅ 7 dokumentacijos failų  

---

## 🛠️ Technologijos

- **Laravel 12**
- **Laravel Sanctum** (API tokens)
- **MySQL**
- **HTML5 + CSS3 + JavaScript**

---

## ✅ Status

**PRODUCTION READY** - Sistema pilnai paruošta naudoti!

---

## 📞 Pagalba

Pradėkite nuo šių dokumentacijos failų (**visuose jų visą informaciją rasite**):

- **Pradžia**: [SUMMARY.md](SUMMARY.md) ← **SPAUSKITE ČIA PIRMIAUSIA!**
- **Greita pradžia**: [GREITAS_PRADZIA.md](GREITAS_PRADZIA.md)
- **Indeksas**: [INDEX.md](INDEX.md)
- **Pilna dokumentacija**: [DOKUMENTACIJA.md](DOKUMENTACIJA.md)
- **Architektūra**: [ARHITEKTURA.md](ARHITEKTURA.md)
- **Testai**: [TESTAI.md](TESTAI.md)

---

**Versija**: 1.0.0  
**Data**: 2026-01-18  
**Sėkmingo naudojimo! 🚀**
