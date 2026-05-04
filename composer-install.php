<?php
/**
 * Script to install dependencies via composer
 * Run: php composer-install.php
 */

$composer = 'composer update';

echo "Installing dependencies...\n";
echo "Running: $composer\n\n";

chdir(__DIR__);
passthru($composer);

echo "\n\nRunning migrations...\n";
$migrate = 'php bin/console doctrine:migrations:migrate --no-interaction';
echo "Running: $migrate\n\n";
passthru($migrate);

echo "\n\nClearing cache...\n";
$cache = 'php bin/console cache:clear';
echo "Running: $cache\n\n";
passthru($cache);

echo "\nDone!\n";
?>
