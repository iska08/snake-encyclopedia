#!/bin/bash

# Jalankan PHP-FPM di background
php-fpm -D

# Tunggu sejenak agar PHP-FPM siap
sleep 2

# Jalankan Reverb di foreground/main process
php artisan reverb:start --host=0.0.0.0 --port=8080