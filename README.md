# Hotel Reina

Site do Hotel Reina, em Marracuene, Moçambique. Feito em Laravel 13, em português, inglês, espanhol e francês.

## Instalar

Precisa de PHP 8.4, Composer e Node 26.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
```

## Correr

```bash
php artisan serve
```

Abre em http://127.0.0.1:8000. Para editar CSS ou JavaScript, corre também `npm run dev` noutro terminal.

Com o Docker, depois de criar o `.env` com a `APP_KEY`:

```bash
docker compose up --build
```

## Onde mudar

| O quê | Onde |
|---|---|
| Textos | `lang/` |
| Quartos e preços | `database/data/rooms.php`, e depois `php artisan db:seed` |
| Contactos e menu | `config/hotel.php` |
| Imagens | `public/images/` |
| Cores e letras | `resources/css/base/tokens.css` |

## Verificar o código

```bash
php artisan test
npm run lint
```

## Publicar

Cada alteração na `main` é verificada pelo GitHub. Para a publicar num servidor, ver [docs/publicar.md](docs/publicar.md).

## Licença

[MIT](LICENSE)
