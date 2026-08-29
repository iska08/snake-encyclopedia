#!/bin/bash

# Jalankan Reverb WebSocket Server di background
php artisan reverb:start --host=0.0.0.0 --port=8080 &

# Jalankan PHP-FPM sebagai proses utama (foreground)
exec php-fpm