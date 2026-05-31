# Vibezz Perfumes - Sklep internetowy z perfumami

Profesjonalny sklep internetowy z perfumami zbudowany w Laravel 12 z Tailwind CSS i Alpine.js.

## Wymagania systemowe

- PHP 8.2+
- MySQL 8.0+ / MariaDB 10.5+
- Composer 2.x
- Node.js 18+ i npm
- PHP Extensions: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

## Instalacja

### 1. Klonowanie repozytorium

```bash
git clone https://github.com/your-org/vibezz-perfumes.git
cd vibezz-perfumes
```

### 2. Instalacja zależności

```bash
composer install
npm install
```

### 3. Konfiguracja środowiska

```bash
cp .env.example .env
php artisan key:generate
```

Edytuj plik `.env` i ustaw dane bazy danych:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vibezz_perfumes
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Baza danych

```bash
php artisan migrate
php artisan db:seed
```

### 5. Storage link

```bash
php artisan storage:link
```

### 6. Budowanie assetów

```bash
npm run build
```

Lub w trybie deweloperskim:

```bash
npm run dev
```

### 7. Uruchomienie serwera

```bash
php artisan serve
```

Aplikacja będzie dostępna pod adresem: http://localhost:8000

## Dane logowania

### Administrator
- Email: admin@vibezz-perfumes.pl
- Hasło: admin123

### Klient testowy
- Email: anna@example.com
- Hasło: password123

## Struktura projektu

```
vibezz-perfumes/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Kontrolery panelu administracyjnego
│   │   │   ├── Auth/           # Logowanie i rejestracja
│   │   │   └── Frontend/       # Kontrolery sklepu
│   │   └── Middleware/         # AdminMiddleware
│   ├── Mail/                   # Szablony e-mail (OrderConfirmation)
│   └── Models/                 # Modele Eloquent
├── database/
│   ├── migrations/             # Migracje bazy danych
│   └── seeders/                # Dane testowe
├── resources/
│   ├── css/app.css             # Tailwind CSS z komponentami
│   ├── js/app.js               # Alpine.js z komponentami
│   └── views/
│       ├── admin/              # Widoki panelu administracyjnego
│       ├── auth/               # Logowanie i rejestracja
│       ├── blog/               # Blog
│       ├── components/         # Komponenty Blade
│       ├── emails/             # Szablony e-mail
│       ├── frontend/           # Widoki sklepu
│       ├── layouts/            # Layouty (app, admin)
│       └── pages/              # Strony statyczne
├── routes/web.php              # Routing aplikacji
├── config/                     # Konfiguracja Laravel
├── public/                     # Pliki publiczne
└── tailwind.config.js          # Konfiguracja Tailwind
```

## Funkcjonalności

### Sklep (Frontend)
- Strona główna z hero, bestsellerami, nowościami, promocjami
- Katalog produktów z filtrami (kategoria, cena, płeć)
- Sortowanie (cena, nazwa, popularność, data)
- Strona produktu z galerią, nutami zapachowymi, recenzjami
- Koszyk (sesyjny) z kodami rabatowymi
- Checkout z wyborem dostawy i płatności
- Konto klienta (zamówienia, edycja danych, lista życzeń)
- Blog z artykułami
- Strony informacyjne (regulamin, polityka prywatności, FAQ)
- Newsletter
- Tryb ciemny (dark mode)
- Responsywny design (mobile-first)

### Panel administracyjny
- Dashboard z statystykami
- Zarządzanie produktami (CRUD)
- Zarządzanie kategoriami (CRUD)
- Zarządzanie zamówieniami (statusy, faktury)
- Lista klientów
- Blog (CRUD)
- Import produktów z XML
- Ustawienia sklepu
- Moderacja recenzji
- Newsletter
- Wiadomości kontaktowe

## Technologie

- **Backend:** Laravel 12, PHP 8.2
- **Frontend:** Tailwind CSS, Alpine.js
- **Baza danych:** MySQL 8.0
- **Build:** Vite
- **Czcionki:** Inter, Playfair Display

## Dane firmy

**Vibezz Perfumes Sp. z o.o.**
ul. Kwiatowa 15
00-001 Warszawa
NIP: 5250000000

## Licencja

Projekt jest własnością Vibezz Perfumes Sp. z o.o. Wszelkie prawa zastrzeżone.
