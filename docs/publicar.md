# Publicar o site

## Automático, com o GitHub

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

## À mão, sem Docker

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
