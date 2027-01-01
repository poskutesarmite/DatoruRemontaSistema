# Datoru remonta sistēma

## Projekta apraksts

**Datoru remonta sistēma** ir tīmekļa vietne un klientu apkalpošanas sistēma, kas paredzēta datoru remonta darbnīcas darbības organizēšanai.

Projekts apvieno publisku mājaslapu, kurā apmeklētāji var iepazīties ar darbnīcas pakalpojumiem, cenām un kontaktinformāciju, kā arī klientu un remonta pārvaldības sistēmu.

## Projekta mērķis

Izveidot ērtu un saprotamu sistēmu, kas palīdz:
- informēt klientus par datoru remonta pakalpojumiem;
- parādīt datoru komplektēšanas iespējas un pakalpojumu cenas;
- sniegt informāciju par remonta pieteikšanas kārtību;
- pārvaldīt klientu datus un viņu ierīces;
- reģistrēt remonta pieteikumus un remonta darbus;
- uzskaitīt izmantotās rezerves daļas;
- sekot līdzi remonta statusam;
- apskatīt remonta statistiku.

## Publiskās mājaslapas funkcijas

Mājaslapā ir izveidotas šādas sadaļas:

- **Sākumlapa** – jaunais mājaslapas dizains un informācija par darbnīcu.
- **Pakalpojumi** – informācija par piedāvātajiem datoru remonta pakalpojumiem.
- **Datoru komplektēšana** – informācija par datoru komplektēšanas iespējām.
- **Cenrādis** – informācija par pakalpojumu cenām.
- **Remonta pieteikšana** – instrukcija, kā pieteikt datoru remontam.
- **Kontakti** – darbnīcas kontaktinformācija.
- **Klientu zona** – saites uz reģistrāciju un pieslēgšanos sistēmai.

## Klientu sistēmas funkcijas

Sistēma paredzēta klientu un datoru remonta procesu pārvaldībai.

### Lietotāju pārvaldība
- Lietotāja reģistrācija.
- Pieslēgšanās sistēmai.
- Izrakstīšanās no sistēmas.

### Klientu pārvaldība
- Klientu informācijas apskate un pārvaldība.
- Klientu datu reģistrēšana.

### Ierīču pārvaldība
- Klientu datoru un citu ierīču uzskaite.
- Informācija par ierīcēm.

### Remonta pārvaldība
- Remonta pieteikumu reģistrēšana.
- Remonta darbu uzskaite.
- Remonta statusu pārvaldība.
- Izmantoto rezerves daļu uzskaite.

### Statistika
- Remonta informācijas apkopošana.
- Statistikas apskate.

## Izmantotās tehnoloģijas

| Tehnoloģija | Izmantošana |
|---|---|
| HTML | Mājaslapas struktūra |
| CSS | Mājaslapas dizains |
| JavaScript | Interaktīvie elementi |
| PHP | Sistēmas darbības loģika |
| SQLite | Datu glabāšana |
| Git | Projekta versiju kontrole |
| GitHub | Projekta koda glabāšana |
| Docker | Projekta sagatavošana izvietošanai |
| Render | Mājaslapas publicēšana internetā |

## Datubāze

Projektā tiek izmantota SQLite datubāze.

Datubāzē tiek glabāta informācija par:
- lietotājiem;
- klientiem;
- ierīcēm;
- rezerves daļām;
- remonta pieteikumiem;
- remonta darbībām;
- pieteikumos izmantotajām rezerves daļām.

Datubāzes sākotnējā izveide un sagatavošana tiek veikta ar `database/setup.php`.

## Projekta struktūra

```text
DatoruRemontaSistema/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── images/
│   └── js/
│       └── script.js
│
├── auth/
├── config/
│   └── database.php
│
├── customers/
│   └── index.php
│
├── database/
│   ├── datoru_remonts.db
│   └── setup.php
│
├── devices/
│   └── index.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── parts/
│   └── index.php
│
├── repairs/
│   ├── dalas.php
│   ├── darbi.php
│   ├── index.php
│   └── statuss.php
│
├── reports/
│   └── statistika.php
│
├── technicians/
│
├── dashboard.php
├── index.php
├── index_rezerve.php
├── login.php
├── logout.php
├── register.php
├── Dockerfile
├── .dockerignore
├── .gitignore
└── README.md
```

## Projekta palaišana lokāli

Lai palaistu projektu savā datorā:

1. Nepieciešams instalēts PHP.
2. Atver PowerShell projekta mapē.
3. Palaid PHP serveri:

```powershell
php -S localhost:8000
```

4. Atver pārlūkprogrammu un ievadi:

```text
http://localhost:8000
```

## Projekta publicēšana

Projekts tiek glabāts GitHub repozitorijā un publicēts, izmantojot Render platformu.

- **GitHub:** https://github.com/poskutesarmite/DatoruRemontaSistema
- **Publicētā mājaslapa:** https://datoruremontasistema.onrender.com

## Git versiju kontrole

Projektā tiek izmantots Git, lai saglabātu izmaiņas un sekotu līdzi izstrādes procesam.

Galvenā projekta zara nosaukums ir `main`.

## Projekta autore

**Sarmīte Poškute**

Projekts izstrādāts mācību nolūkiem, apgūstot tīmekļa vietņu izstrādi, PHP programmēšanu, datubāzu izmantošanu un Git versiju kontroli.