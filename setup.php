<?php
/**
 * Setup script to migrate database
 * Run: php setup.php
 */

chdir(__DIR__);

echo "=== Database Setup ===\n\n";

// Create database if not exists
echo "Creating database...\n";
system('php bin/console doctrine:database:create --if-not-exists');

echo "\n\nRunning migrations...\n";
system('php bin/console doctrine:migrations:migrate --no-interaction');

echo "\n\nClearing cache...\n";
system('php bin/console cache:clear');

echo "\n\n✓ Database setup complete!\n";
echo "You can now register and login at: http://127.0.0.1:8000/register\n";
?>
