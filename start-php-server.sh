#!/bin/bash
echo "========================================"
echo "Starting PHP Built-in Server"
echo "========================================"
echo ""
echo "This will start a PHP server on http://localhost:8080"
echo "Make sure MySQL is also running (via XAMPP/WAMP/MAMP)"
echo ""
echo "Press Ctrl+C to stop the server"
echo "========================================"
echo ""

cd "$(dirname "$0")"
php -S localhost:8080 -t .

