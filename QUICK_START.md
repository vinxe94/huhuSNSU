# Quick Start Guide

## The Problem
You're seeing: `ECONNREFUSED` or `ERR_CONNECTION_REFUSED`

This means **your PHP server is not running**.

## Solution: Start Your PHP Server

### Option A: Use XAMPP/WAMP (If Installed)

1. **Open XAMPP Control Panel** (or WAMP)
2. **Click "Start"** next to **Apache** 
3. **Click "Start"** next to **MySQL**
4. Wait for both to show "Running" ✅

**Then test**: Open `http://localhost/snsu-app/login.php` in your browser

### Option B: Use PHP Built-in Server (Easiest!)

1. **Double-click** `start-php-server.bat` (Windows)
   - OR open Terminal and run: `php -S localhost:8080 -t .`
   
2. **Keep the window open** (server runs there)

3. **Update proxy** (if using port 8080):
   - Change `proxy.conf.json` target to `http://localhost:8080`

4. **Start MySQL separately** (via XAMPP/WAMP if you have it)

**Then test**: Open `http://localhost:8080/snsu-app/login.php` in your browser

## After Starting Server

1. **Restart your Ionic dev server**:
   ```
   ionic serve
   ```

2. **Try logging in/registering** - should work now! ✅

## Still Not Working?

1. **Check if server is running**:
   - Open `http://localhost/snsu-app/login.php` in browser
   - Should see JSON response (even if error)

2. **Check port**:
   - XAMPP/WAMP usually uses port **80**
   - PHP built-in server can use **8080**
   - Update `proxy.conf.json` to match your port

3. **Check MySQL**:
   - Make sure MySQL is running
   - Database will be created automatically

