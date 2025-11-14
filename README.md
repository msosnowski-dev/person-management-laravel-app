# Person Management System

<p align="center">
  <img src="https://laravel.com/img/logomark.min.svg" alt="Laravel" width="100">
  <img src="https://www.mysql.com/common/logos/logo-mysql-170x115.png" alt="MySQL" width="100">
  <img src="https://www.docker.com/wp-content/uploads/2022/03/vertical-logo-monochromatic.png" alt="Docker" width="100">
</p>

## O projekcie

Zadanie rekrutacyjne polegające na stworzeniu aplikacji do zarządzania osobami. System został zbudowany w oparciu o framework Laravel i umożliwia zarządzanie danymi osobowymi, w tym imieniem, nazwiskiem, wiekiem, adresem zamieszkania oraz krajem pochodzenia.

## Wymagania systemowe

- Docker i Docker Compose
- PHP 8.2
- Composer
- Node.js i npm

## Konfiguracja środowiska

1. Sklonuj repozytorium:
   ```bash
   git clone [adres-repozytorium]
   cd person-management-github
   ```

2. Skopiuj plik .env i dostosuj ustawienia:
   ```bash
   cp .env.example .env
   ```

   W pliku `.env` można skonfigurować bazę danych na dwa sposoby:
   
   **Opcja 1: SQLite** (domyślna)
   ```env
   DB_CONNECTION=sqlite
   ```
   
   **Opcja 2: MySQL** (z kontenera Dockera)
   ```env
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=laravel
   DB_PASSWORD=password
   ```

3. Zbuduj i uruchom kontenery Dockera:
   ```bash
   docker-compose build
   docker-compose up -d
   ```

4. Zainstaluj zależności PHP:
   ```bash
   docker exec -it laravelPersonManagement composer install
   ```

5. Zainstaluj zależności Node.js i zbuduj assety frontendowe:
   ```bash
   npm install
   npm run build
   ```

6. Wygeneruj klucz aplikacji:
   ```bash
   docker exec -it laravelPersonManagement php artisan key:generate
   ```

7. Wykonaj migrację bazy danych:
   ```bash
   docker exec -it laravelPersonManagement php artisan migrate  --seed
   ```

8. Aplikacja będzie dostępna pod adresem: [http://localhost:8000](http://localhost:8000)


## Wykorzystane technologie

- **Backend**: Laravel 12.x
- **Baza danych**: MySQL 8.0
- **Serwer WWW**: Nginx
- **Wirtualizacja**: Docker
- **Frontend**: Blade, Tailwind CSS

## Licencja

Ten projekt jest otwartym oprogramowaniem dostępnym na licencji [MIT](LICENSE). 