#!/bin/bash
set -e

# Colores para output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${YELLOW}🔄 Esperando a que la base de datos esté lista...${NC}"

# Esperar a que MySQL esté disponible
max_attempts=10
attempt=0

while [ $attempt -lt $max_attempts ]; do
    if mysqladmin ping -h"$DB_HOST" -u"$DB_USERNAME" -p"$DB_PASSWORD" --silent 2>/dev/null; then
        echo -e "${GREEN}✅ Base de datos lista!${NC}"
        break
    fi
    
    attempt=$((attempt + 1))
    echo "Intento $attempt/$max_attempts: Esperando a MySQL..."
    sleep 2
done

if [ $attempt -eq $max_attempts ]; then
    echo -e "${YELLOW}⚠️  No se pudo conectar a la BD, pero continuando...${NC}"
fi

echo -e "${YELLOW}🔄 Ejecutando migraciones...${NC}"
php artisan migrate --force

echo -e "${GREEN}✅ Migraciones completadas!${NC}"
echo -e "${YELLOW}🚀 Iniciando servidor Laravel...${NC}"

# Iniciar el servidor
php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
