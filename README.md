# Hotel Reina — site do hotel em Laravel

Site do **Hotel Reina** (Av. de Moçambique n.º 1718, Kumbeza, Marracuene) em **Laravel 13**, com Blade, CSS próprio e JavaScript simples, sem frameworks de front-end.

> A estrutura, o visual e as animações são os do template original. Os textos, contactos, quartos e espaços são os do Hotel Reina, tirados de [hotelreina.co.mz](https://hotelreina.co.mz). **Ainda falta:** confirmar os preços dos quartos com o hotel e trocar as fotografias, que ainda são as do template.

## Como correr

Na pasta do projecto:

```bash
composer install
npm install
cp .env.example .env        # só na primeira vez
php artisan key:generate    # só na primeira vez
php artisan migrate --seed  # cria a base de dados SQLite com os quartos
npm run build               # compila CSS, JS e fontes para public/build
php artisan serve           # abre em http://127.0.0.1:8000
```

Enquanto editas CSS ou JS, corre `npm run dev` num segundo terminal. As alterações aparecem logo, sem precisares de recompilar.

> **Nota (Windows):** o `php artisan serve` atende um pedido de cada vez. Se fizeres scroll muito rápido, de vez em quando uma imagem pode não carregar (`ERR_CONNECTION_RESET`). Num servidor a sério (Apache/Nginx, XAMPP, Laravel Herd) isto não acontece.

### Com o Docker

Corre o site neste computador tal como vai correr no servidor, sem instalar PHP nem Node. Precisa do `.env` com uma `APP_KEY`.

```bash
docker compose up --build   # abre em http://localhost:8000
docker compose down         # desliga o site e guarda a base de dados
```

Se a porta 8000 estiver ocupada, põe `APP_PORT=8080` no `.env`. Para editar o código, o `php artisan serve` é mais prático: no Docker, cada alteração precisa de uma nova construção.

## Publicar o site

### Automático, com o GitHub

| Quando | O que acontece | Ficheiro |
|---|---|---|
| Pull request | Verifica o estilo, corre os testes, constrói a imagem Docker e abre as páginas principais | `.github/workflows/ci.yml` |
| Alteração na `main` | O mesmo e, se tudo passar, guarda a imagem no GitHub e publica-a no servidor | `.github/workflows/deploy.yml` |
| Todas as segundas-feiras | Procura falhas de segurança nos pacotes e propõe atualizações | `.github/workflows/security.yml`, `.github/dependabot.yml` |

Se a versão nova não arrancar, o servidor volta sozinho à anterior. Para voltar atrás à mão: no GitHub, em **Actions**, abre a publicação antiga e repete só o passo **Publicar no servidor**.

**Configurar o servidor, uma só vez.** Precisa de um servidor Linux com Docker (VPS), porque o alojamento partilhado não o permite. O domínio tem de apontar para ele, com as portas 80 e 443 abertas.

1. No servidor, cria uma pasta para o site (por exemplo `/opt/hotel-reina`) que pertença ao utilizador que vai publicar. Ele tem de poder usar o Docker.
2. Põe nessa pasta o `.env.production.example` com o nome `.env`, e preenche-o.
3. Cria uma chave SSH só para isto, com `ssh-keygen -t ed25519`, e junta a parte pública ao `~/.ssh/authorized_keys` do servidor.
4. No GitHub, em **Settings → Secrets and variables → Actions**:

| Tipo | Nome | Valor |
|---|---|---|
| Secret | `SSH_PRIVATE_KEY` | A parte privada da chave |
| Secret | `SSH_KNOWN_HOSTS` | O resultado de `ssh-keyscan -t ed25519 <servidor>` |
| Variable | `SSH_HOST` | Endereço do servidor |
| Variable | `SSH_USER` | Utilizador do servidor |
| Variable | `DEPLOY_PATH` | A pasta do passo 1 |

Enquanto `SSH_HOST` não existir, o GitHub verifica o código e guarda a imagem, mas não publica. O certificado HTTPS é pedido e renovado sozinho.

**Base de dados.** Fica num volume do Docker, que não se perde ao publicar. Antes de cada publicação é guardada uma cópia, mas no mesmo servidor. Para teres uma fora dele, corre na pasta do site e descarrega o ficheiro:

```bash
docker compose exec app php -r '(new SQLite3(getenv("DB_DATABASE")))->backup(new SQLite3("/var/lib/hotel/backup.sqlite"));'
docker compose cp app:/var/lib/hotel/backup.sqlite .
```

### À mão, sem Docker

No ficheiro `.env` do servidor:

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://hotelreina.co.mz
```

O `APP_URL` tem de ser o domínio certo: o site recusa pedidos para qualquer outro. Com `APP_DEBUG=true`, uma página de erro mostra a estrutura interna do site a qualquer visitante. Depois, no servidor:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --seed --force
php artisan optimize        # guarda configuração, rotas e vistas em cache
```

O servidor web tem de:

- apontar para a pasta `public/`, nunca para a raiz do projecto;
- ter um certificado HTTPS e redirecionar HTTP para HTTPS;
- se estiver atrás da Cloudflare ou de outro intermediário, ter os IP dele em `TRUSTED_PROXIES`, no `.env`. Sem isso, todos os visitantes contam como um só nos limites de pedidos.

Para procurar falhas de segurança nos pacotes, de vez em quando: `composer audit` e `npm audit`.

## Idiomas

O site existe em **português** (🇲🇿, idioma por omissão), **inglês** (🇬🇧), **espanhol** (🇪🇸) e **francês** (🇫🇷). O idioma faz parte do URL (`/pt/rooms`, `/en/rooms`, `/es/rooms`, `/fr/rooms`). Assim cada versão pode ser partilhada e indexada pelo Google em separado.

- **Seletor com bandeiras** no cabeçalho. No telemóvel aparece também dentro do menu. Muda de idioma **mantendo a mesma página**.
- **Quem entra em `/`** é levado para o idioma que escolheu da última vez (guardado num cookie). Se for a primeira visita, vai para o idioma do navegador e, se esse não for suportado, para português.
- **Links antigos sem idioma** (`/rooms/prestige-room`) redirecionam com 301 para a versão no idioma do visitante.
- **SEO:** `<html lang>`, `hreflang` para as quatro versões mais `x-default`, `canonical` e `og:locale` em todas as páginas.
- **Formulários:** as mensagens de erro aparecem no idioma da página. Cada mensagem de contacto e cada inscrição na newsletter guarda o idioma (`locale`), para a equipa responder na mesma língua.

**Adicionar um idioma** (ex.: alemão):

1. Acrescenta-o em `config/localization.php`.
2. Põe a bandeira em `public/images/flags/`.
3. Copia `lang/en/` para `lang/de/` e traduz.
4. Junta a chave `de` aos textos de `database/data/rooms.php`.

Há um teste que falha se faltar alguma tradução.

## Páginas

Todas as páginas têm o idioma no início do URL: `/pt/...`, `/en/...`, `/es/...` ou `/fr/...`.

| URL | Página |
|---|---|
| `/{idioma}` | Início |
| `/{idioma}/about-us` | Sobre o hotel e o que o define (linha do tempo) |
| `/{idioma}/rooms`, `/{idioma}/rooms/{slug}` | Quartos (separadores Quartos / Executivo) e detalhe de cada quarto |
| `/{idioma}/spaces-events` | Lagoa, jardim, salões e piscina |
| `/{idioma}/contact` | Formulário de contacto (aceita `?reason=room`, `lagoon`, `events`) |
| `/{idioma}/privacy-policy`, `/{idioma}/terms-conditions` | Páginas legais |

Os endereços antigos do template (`dining`, `wellness-spa`, `offers`) redirecionam com 301 para páginas que existem.

## Onde editar o conteúdo

- **Textos do site** (menus, botões, títulos, parágrafos, política de privacidade…): em `lang/{pt,en,es,fr}/`. Há um ficheiro por página (`home.php`, `about.php`, `rooms.php`, `spaces.php`, `contact.php`, `legal.php`) e um `site.php` com o que é comum a todas as páginas.
- **Quartos:** guardados na base de dados, em JSON com uma versão por idioma. O conteúdo está em `database/data/rooms.php` (preço, categoria do separador, textos). Depois de o alterares, corre `php artisan db:seed`: os quartos são atualizados pelo slug e os que saíram do ficheiro são apagados.
- **Espaços (lagoa, jardim, salões, piscina):** imagens e ordem em `config/hotel.php`, textos em `lang/*/spaces.php`.
- **Contactos, morada, redes sociais e ordem do menu:** em `config/hotel.php`. Este ficheiro só tem dados e estrutura; os textos estão em `lang/`.
- **Cores, letras e medidas:** em `resources/css/base/tokens.css`.
- **Animações** (iguais às do template): em `resources/css/components/` e `resources/js/components/`, com um ficheiro por componente.
  - Imagem do hero: zoom de 1,4 para 1 (1,8 s) e parallax ao rolar.
  - Título do hero: letra a letra, a sair de um desfoque.
  - Cabeçalho: fica branco a partir dos 60 px.
  - Menu: branco, com os links a aparecer um a um.
  - Carrossel: escurece e mostra o texto ao passar o rato.
  - Linha do tempo: cada linha sobe ao chegar a 60% do ecrã.
  - Separadores dos quartos: os cartões entram pela esquerda.
  - Quem tem "reduzir movimento" ativo no sistema não vê animações.
- **Fontes** (Cormorant Garamond e Jost): definidas em `vite.config.js` e servidas pelo próprio site.
- **Imagens:** em `public/images/`.

## Como o frontend está organizado

As vistas, o CSS e o JavaScript usam as mesmas pastas. Para mudar o menu, por exemplo, procura `menu` em `layout/` nas três.

| Pasta | Vistas (`resources/views/`) | CSS (`resources/css/`) | JS (`resources/js/`) |
|---|---|---|---|
| `layout/` | Cabeçalho, menu, rodapé, logótipo e idiomas, em `components/layout/` | Igual | Igual |
| `components/` | Peças reutilizáveis: banner, galeria, ícones, campos de formulário (`form/`), contactos (`contact/`), quarto (`room/`) | Igual | Só as que têm movimento |
| `pages/` | Uma vista por página | O que é só dessa página | |
| `base/` | | Cores, letras, grelha e classes utilitárias | |
| `utils/` | | | Funções partilhadas |

## Como o backend está organizado

O site e a API usam os mesmos modelos, regras e textos. Só mudam o controlador e a resposta: o site devolve páginas e a API devolve JSON.

| Pasta | O que faz |
|---|---|
| `routes/web.php` | Endereços do site |
| `routes/api.php`, `routes/api/v1.php` | Versões da API e endereços de cada versão |
| `app/Http/Controllers/Web/` | Controladores do site |
| `app/Http/Controllers/Api/V1/` | Controladores da versão 1 da API |
| `app/Http/Resources/V1/` | Formato do JSON da versão 1 |
| `app/Http/Middleware/` | Corre antes do controlador: `SetWebLocale` lê o idioma do endereço, `SetApiLocale` lê-o do cabeçalho e `AddSecurityHeaders` protege todas as respostas |
| `app/Http/Requests/` | Regras dos formulários. `PublicFormRequest` tem o que os dois partilham: campo contra robôs, idioma e regresso ao formulário |
| `app/Models/` | Tabelas da base de dados. `Room` sabe o seu preço (`priceLabel()`) e as suas características (`facts()`) |
| `app/Enums/EnquiryReason.php` | Motivos de contacto, com o texto e o link de cada um |
| `app/Support/` | `Locales` (idiomas) e `Price` (preços em meticais) |
| `config/` | Só o que é próprio do hotel. O resto usa os valores do Laravel e do `.env` |

Para alterar outra configuração do Laravel, corre `php artisan config:publish` e escolhe o ficheiro.

## API

Dá os dados do hotel em JSON, por exemplo para uma aplicação de telemóvel. A versão vem no endereço, a forma mais usada segundo [restfulapi.net](https://restfulapi.net/versioning/).

| Método | Endereço | O que faz |
|---|---|---|
| GET | `/api/v1/rooms` | Lista dos quartos |
| GET | `/api/v1/rooms/{slug}` | Um quarto |
| GET | `/api/v1/spaces` | Espaços do hotel |
| POST | `/api/v1/contact-messages` | Envia uma mensagem: `first_name`, `last_name`, `email`, `phone` (opcional), `reason` (`general`, `room`, `lagoon`, `events`), `message` |
| POST | `/api/v1/newsletter-subscribers` | Inscreve na newsletter: `name`, `email` |

```bash
curl -H "Accept-Language: en" http://127.0.0.1:8000/api/v1/rooms/twin-room
```

- **Idioma:** o do cabeçalho `Accept-Language` (`pt`, `en`, `es`, `fr`). Sem ele, português.
- **Respostas:** `200` ou `201` se correu bem, `404` se não existe, `422` se os dados estão errados, `429` se passou o limite de 60 pedidos por minuto.
- **As mensagens recebidas não são públicas:** a API só as recebe, nunca as mostra.

**Quando criar a versão 2:** só se uma mudança partir quem já usa a API, como retirar um campo, mudar o nome ou o tipo. Acrescentar campos ou endereços novos não precisa de versão nova.

1. Copia `Controllers/Api/V1` e `Resources/V1` para `V2` e muda lá o que for preciso.
2. Cria `routes/api/v2.php` e acrescenta a linha `v2` em `routes/api.php`.
3. Mantém a `v1` a funcionar e avisa quem a usa antes de a retirar.

## Segurança

| Ameaça | Proteção |
|---|---|
| **XSS** (injetar scripts na página) | O Blade escapa todos os textos, e a `Content-Security-Policy` impede o navegador de correr scripts que não sejam do site |
| **CSRF** (outro site enviar formulários em nome do visitante) | Código secreto em cada formulário (`@csrf`) e cookies `SameSite` |
| **Injeção de SQL** | Todos os dados passam pelo Eloquent, que os separa da consulta |
| **Demasiados pedidos** | Por visitante: 120 páginas e 60 pedidos à API por minuto; 5 formulários por minuto e 30 por hora |
| **Spam** | Campo invisível que só os robôs preenchem |
| **Clickjacking** (mostrar o site dentro de outro) | `X-Frame-Options` e `frame-ancestors` |
| **Roubo da sessão** | Sessão cifrada; cookies `HttpOnly` e, no servidor, só por HTTPS |
| **Domínio falso** | O site só responde ao domínio de `APP_URL` e aos seus subdomínios |

Os limites estão em `app/Providers/AppServiceProvider.php` e os cabeçalhos em `app/Http/Middleware/AddSecurityHeaders.php`. Para usar um serviço externo (mapa incorporado, Google Analytics, vídeo), é preciso acrescentar o endereço dele à `Content-Security-Policy`; sem isso, o navegador bloqueia-o.

As páginas de erro estão em `resources/views/errors/`, com os textos em `lang/*/errors.php`.

## Formulários

- **Contacto:** as mensagens ficam guardadas na tabela `contact_messages`.
- **Newsletter:** as inscrições ficam guardadas na tabela `newsletter_subscribers`, sem emails repetidos.
- Os dois formulários têm validação, limite de envios e um campo invisível (honeypot) contra spam. O limite é por visitante e partilhado pelos dois.

Para ver as mensagens recebidas:

```bash
php artisan tinker --execute="App\Models\ContactMessage::latest()->get()->toArray()"
```

## Testes

```bash
php artisan test
```

Estão em `tests/Feature/Web/` (site) e `tests/Feature/Api/` (API), um ficheiro por assunto.

## Estilo do código

```bash
npm run format        # formata PHP, Blade, CSS e JS com o Prettier
npm run lint          # só verifica, sem alterar
vendor/bin/pint       # ordena os imports de PHP e tira os que não são usados
```

Os comentários são em português e explicam o porquê, não o que o código já diz.

As mensagens de commit seguem o formato `[HotelReina] tipo: mensagem`, em inglês, no imperativo, com minúscula e sem ponto final. Tipos: `feat`, `fix`, `refact`, `perf`, `style`, `test`, `docs`, `build`, `ops`, `chore`.
