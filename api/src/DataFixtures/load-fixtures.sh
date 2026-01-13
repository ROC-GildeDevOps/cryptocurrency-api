#!/bin/bash

# docker exec -it cryptocurrency-api-php-1 bash /app/src/DataFixtures/load-fixtures.sh

echo "⚠️ WARNING: This will DROP the current database and re-build it with fixtures!"
echo "This action cannot be undone."
echo ""
read -p "Type 'DELETE' to confirm: " confirmation

if [ "$confirmation" != "DELETE" ]; then
    echo "Operation cancelled."
    exit 1
fi

php bin/console doctrine:database:drop --force
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction

echo ""
echo "✓ Fixtures loaded successfully!"
