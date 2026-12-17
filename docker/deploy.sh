#!/bin/sh
# Publica uma versão do site. Corre no servidor, na pasta que tem o .env e o compose.prod.yml:
#   sh deploy.sh ghcr.io/clesioabner/hotel:sha-...
set -eu

image=${1:?Falta a imagem a publicar}

if [ ! -f .env ]; then
    echo "Falta o ficheiro .env nesta pasta. O modelo é o .env.production.example." >&2
    exit 1
fi

# Descarrega a versão nova com o site ainda a funcionar.
sed "s|\${APP_IMAGE}|$image|" compose.prod.yml > compose.next.yml
docker compose -f compose.next.yml pull --quiet

if [ -f compose.yml ]; then
    cp compose.yml compose.previous.yml

    # Cópia da base de dados, porque a versão nova pode alterar as tabelas.
    if [ -n "$(docker compose ps --status running --quiet app)" ]; then
        docker compose exec -T app php -r \
            '(new SQLite3(getenv("DB_DATABASE")))->backup(new SQLite3("/var/lib/hotel/backup.sqlite")) || exit(1);'
    fi
fi

mv compose.next.yml compose.yml

if docker compose up -d --wait --wait-timeout 120; then
    # Apaga as versões antigas do site, para não encherem o disco.
    docker image prune --all --force --filter label=app=hotel-reina > /dev/null
    echo "Publicado: $image"
    exit 0
fi

echo "A versão nova não arrancou:" >&2
docker compose logs --tail 50 app >&2

if [ -f compose.previous.yml ]; then
    echo "A voltar à versão anterior." >&2
    mv compose.previous.yml compose.yml
    docker compose up -d --wait --wait-timeout 120
fi

exit 1
