# DatoruRemontaSistema

# Datoru remonta pieteikumu un uzskaites sistēma

## Projekta apraksts

Datoru remonta pieteikumu un uzskaites sistēma ir tīmekļa lietotne, kas paredzēta datoru remonta uzņēmuma ikdienas darba organizēšanai.

Sistēma ļauj reģistrēt klientus, uzskaitīt viņu ierīces, izveidot remonta pieteikumus, reģistrēt veiktos remonta darbus un pārvaldīt rezerves daļu noliktavu.

Projekta galvenais mērķis ir vienuviet apkopot informāciju par klientiem, ierīcēm, remonta pieteikumiem, izmantotajām rezerves daļām un remonta izmaksām.

Sistēmai ir lietotāju reģistrācija un pieslēgšanās, kā arī vadības panelis, no kura var piekļūt galvenajām funkcijām.

## Sistēmas funkcijas
Sistēmā ir izveidotas šādas funkcijas:
1. **Lietotāju reģistrācija un pieslēgšanās**
   - Jauna lietotāja reģistrācija.
   - E-pasta adreses un paroles pārbaude.
   - Paroles droša saglabāšana, izmantojot paroles jaucējvērtību.
   - Pieslēgšanās un iziešana no sistēmas.

2. **Klientu uzskaite**
   - Klientu datu reģistrēšana.
   - Klientu informācijas apskate.
   - Klientu sasaistīšana ar lietotāju kontiem.

3. **Ierīču uzskaite**
   - Klienta ierīces reģistrēšana.
   - Ražotāja un modeļa norādīšana.
   - Sērijas numura un ierīces veida saglabāšana.
   - Ierīču piesaiste klientiem.

4. **Remonta pieteikumu uzskaite**
   - Jauna remonta pieteikuma izveidošana.
   - Ierīces un problēmas apraksta norādīšana.
   - Pieteikumu apskate.
   - Remonta statusa maiņa.

5. **Remonta darbu uzskaite**
   - Veikto darbu reģistrēšana.
   - Darba apraksta un izpildītāja saglabāšana.
   - Veikto darbu apskate.

6. **Rezerves daļu uzskaite**
   - Rezerves daļu pievienošana noliktavai.
   - Nosaukuma, apraksta, daudzuma un cenas saglabāšana.
   - Noliktavas atlikuma apskate.

7. **Rezerves daļu piesaiste remontam**
   - Rezerves daļu piesaiste konkrētam remonta pieteikumam.
   - Izmantotā daudzuma reģistrēšana.
   - Noliktavas atlikuma automātiska samazināšana.
   - Rezerves daļu izmaksu aprēķināšana.

8. **Sistēmas statistika**
   - Kopējā klientu un ierīču skaita attēlošana.
   - Remonta pieteikumu un remonta darbu skaita attēlošana.
   - Rezerves daļu atlikuma un noliktavas vērtības aprēķināšana.
   - Remonta pieteikumu sadalījums pa statusiem.
   - Pēdējo remonta pieteikumu pārskats.

## Projekta struktūra
Projekta failu un mapju struktūra:

```text
DatoruRemontaSistema/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
│
├── config/
│   └── database.php
│
├── customers/
│   └── index.php
│
├── devices/
│   └── index.php
│
├── database/
│   └── setup.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── parts/
│   └── index.php
│
├── repairs/
│   ├── index.php
│   ├── statuss.php
│   ├── darbi.php
│   └── dalas.php
│
├── reports/
│   └── statistika.php
│
├── dashboard.php
├── index.php
├── login.php
├── logout.php
├── register.php
├── .gitignore
├── README.md
└── Dockerfile
```

**Svarīgāko failu nozīme:**

- `config/database.php` – nodrošina pieslēgumu SQLite datubāzei.
- `database/setup.php` – izveido datubāzes tabulas.
- `includes/header.php` un `includes/footer.php` – kopīgais lapu galvenes un kājenes kods.
- `dashboard.php` – sistēmas galvenais vadības panelis.
- `login.php` un `register.php` – lietotāju pieslēgšanās un reģistrācija.
- `repairs/dalas.php` – rezerves daļu piesaiste remonta pieteikumiem un izmaksu aprēķins.
- `reports/statistika.php` – sistēmas statistikas pārskats.
- `Dockerfile` – apraksta lietotnes darbības vides izveidi Docker konteinerā.

## Izmantotās tehnoloģijas
Projektā izmantotas šādas tehnoloģijas:
| Tehnoloģija | Izmantošanas mērķis |
|---|---|
| PHP 8.4.27 | Sistēmas servera puses programmēšana |
| SQLite | Datu glabāšana datubāzē |
| PDO | PHP pieslēgums datubāzei un SQL vaicājumu izpilde |
| HTML5 | Tīmekļa lapu struktūras izveide |
| CSS3 | Lapu noformēšana un dizains |
| JavaScript | Lietotāja saskarnes papildu funkcionalitāte |
| Git | Versiju kontrole |
| GitHub | Projekta koda glabāšana un pārvaldība |
| Windows PowerShell | Komandu izpilde un projekta palaišana |
| Docker | Lietotnes darbības vides izveide konteinerā |
| Render | Tīmekļa lietotnes publicēšana internetā |
| Apache | Tīmekļa serveris |

## Zaru stratēģija un tās pamatojums

Projektam ir izvēlēta **Gitflow zaru stratēģija**. Tā palīdz organizēt programmēšanas darbu, nodalīt jaunu funkciju izstrādi no stabilās programmas versijas un kontrolēt izmaiņas.

Izmantoto zaru nozīme:

- **main** – galvenais zars, kurā atrodas stabila projekta versija.
- **develop** – izstrādes zars, kurā apvieno pabeigtās funkcijas.
- **feature/** – zars jaunas funkcionalitātes izstrādei.
- **release/** – zars versijas sagatavošanai un pārbaudei.
- **hotfix/** – zars steidzamu kļūdu labošanai.

**Gitflow darba secība:**

1. Jaunas funkcijas izstrāde sākas atsevišķā `feature` zarā.
2. Kad funkcija ir pabeigta, tās kods tiek pārbaudīts.
3. Pārbaudītā funkcija tiek apvienota ar `develop`.
4. Pirms projekta versijas publicēšanas vajadzības gadījumā tiek izveidots `release` zars.
5. Pārbaudītā versija tiek apvienota ar `main`.
6. Steidzami labojumi tiek veikti atsevišķā `hotfix` zarā.

**Stratēģijas pamatojums:**

Gitflow izvēlēts, jo tas nodrošina pārskatāmu darba organizāciju un ļauj strādāt pie vairākām funkcijām, neskarot stabilo programmas versiju.

## Programmas palaišana un testēšana

### Nepieciešamā programmatūra

Lai palaistu projektu lokāli, nepieciešams:

- Windows operētājsistēma.
- PHP 8.4 vai jaunāka versija.
- Ieslēgts PHP paplašinājums `pdo_sqlite`.
- SQLite datubāzes atbalsts.
- Tīmekļa pārlūkprogramma.

### Projekta palaišana

1. Lejupielādēt vai noklonēt projektu no GitHub repozitorija:

```powershell
git clone https://github.com/poskutesarmite/DatoruRemontaSistema.git
```

2. Atvērt projekta mapi:

```powershell
cd DatoruRemontaSistema
```

3. Pārbaudīt PHP versiju:

```powershell
php -v
```

4. Pārbaudīt PHP paplašinājumus:

```powershell
php -m
```

Sarakstā jābūt `PDO` un `pdo_sqlite`.

5. Ja datubāze vēl nav izveidota, izpildīt datubāzes izveides skriptu:

```powershell
php database/setup.php
```

6. Palaist PHP iebūvēto serveri:

```powershell
php -S localhost:8000
```

7. Atvērt pārlūkprogrammu:

```text
http://localhost:8000
```

### Testēšana

Projekta darbība tiek pārbaudīta vairākos veidos.
**PHP sintakses pārbaude:**

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Pārbaudes rezultātā katram PHP failam jāparāda paziņojums `No syntax errors detected`.

**Funkcionālā testēšana:**

- Pārbaudīt lietotāja reģistrāciju un pieslēgšanos.
- Pārbaudīt klientu un ierīču reģistrēšanu.
- Izveidot remonta pieteikumu un mainīt tā statusu.
- Pievienot remonta darbu.
- Pievienot rezerves daļu un pārbaudīt noliktavas atlikuma samazināšanos.
- Pārbaudīt remonta izmaksu aprēķinu.
- Atvērt statistikas sadaļu.
- Pārbaudīt iziešanu no sistēmas.

## Sistēmas publicēšana internetā

Projekts tika publicēts internetā, izmantojot Render platformu.

Publicēšanas procesā tika izmantoti šādi risinājumi:

- **GitHub** – projekta pirmkoda glabāšana.
- **Docker** – lietotnes darbības vides izveide.
- **Dockerfile** – norādījumi Docker konteinera izveidei.
- **Render** – tīmekļa lietotnes mitināšana internetā.
- **PHP** – servera puses programmēšana.
- **Apache** – tīmekļa serveris.
- **SQLite** – datubāzes pārvaldība.

### Publicēšanas process

1. Projekta pirmkods tika saglabāts GitHub repozitorijā.
2. Projekta galvenajā mapē tika pievienots `Dockerfile`.
3. Docker tika izmantots lietotnes darbības vides sagatavošanai.
4. Render platformā tika izveidots projekta tīmekļa pakalpojums.
5. Render izmantoja GitHub repozitorijā esošo projekta kodu, lai izveidotu un palaistu lietotni.
6. Pēc publicēšanas tika pārbaudīta sistēmas pieejamība internetā.

### Publicētās sistēmas adrese

https://datoruremontasistema.onrender.com

Pēc publicēšanas tika pārbaudīts, ka sistēmas sākumlapa atveras internetā. Reģistrācijas un datubāzes darbības pārbaudei nepieciešama papildu konfigurācijas pārbaude.

## Datubāzes apraksts

Sistēmā izmantota SQLite datubāze, kurā informācija tiek glabāta vairākās savstarpēji saistītās tabulās:

| Tabula | Apraksts |
|---|---|
| `users` | Lietotāju konti un piekļuves informācija |
| `customers` | Klientu dati |
| `devices` | Klientiem piederošās ierīces |
| `repair_requests` | Remonta pieteikumi |
| `repair_actions` | Veiktie remonta darbi |
| `parts` | Rezerves daļu noliktava |
| `request_parts` | Remonta pieteikumos izmantotās rezerves daļas |

Datubāzes fails tiek veidots lokāli. Tas nav jāiekļauj GitHub repozitorijā, jo to paredz `.gitignore` noteikumi.

## Projekta rezultāts

Projekta rezultātā ir izveidota datoru remonta pieteikumu un uzskaites sistēma, kas apvieno klientu, ierīču, remonta darbu, rezerves daļu un izmaksu uzskaiti vienā tīmekļa lietotnē.

Sistēma palīdz organizēt remonta uzņēmuma darbu, samazina manuālas uzskaites nepieciešamību un nodrošina pārskatāmu informāciju par remonta pieteikumu izpildi un rezerves daļu izmantošanu.

Projekts ir ievietots GitHub repozitorijā un publicēts Render platformā, lai tam varētu piekļūt internetā.