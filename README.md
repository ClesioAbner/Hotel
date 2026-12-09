# Hotel Reina — site do hotel em Laravel

Site do **Hotel Reina** (Av. de Moçambique n.º 1718, Kumbeza, Marracuene) em **Laravel 13**, com Blade, CSS próprio e JavaScript simples, sem frameworks de front-end.

> A estrutura, o visual e as animações são os do template Aurélion. Os textos, contactos, quartos e espaços são os do Hotel Reina, tirados de [hotelreina.co.mz](https://hotelreina.co.mz). **Ainda falta:** confirmar os preços dos quartos com o hotel e trocar as fotografias, que ainda são as do template.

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
4. Junta a chave `de` aos ficheiros de `database/data/`.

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
- **Estrutura das páginas:** em `resources/views/`.
- **Visual (cores, tipografia, espaçamentos):** em `resources/css/app.css`. As cores estão em variáveis no topo do ficheiro.
- **Animações** (iguais às do template): em `resources/css/app.css` e `resources/js/app.js`.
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

## Formulários

- **Contacto:** as mensagens ficam guardadas na tabela `contact_messages`.
- **Newsletter:** as inscrições ficam guardadas na tabela `newsletter_subscribers`, sem emails repetidos.
- Os dois formulários têm validação, limite de 5 envios por minuto e um campo invisível (honeypot) contra spam.

Para ver as mensagens recebidas:

```bash
php artisan tinker --execute="App\Models\ContactMessage::latest()->get()->toArray()"
```

## Testes

```bash
php artisan test
```

Os testes verificam se todas as páginas abrem, se a estrutura do template se mantém, os preços em meticais, os idiomas (traduções completas, seletor, redirecionamentos), o 404, o formulário de contacto, o honeypot e a newsletter.
