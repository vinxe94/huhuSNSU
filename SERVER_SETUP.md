# PHP Server Setup Guide

## The Error: `ERR_CONNECTION_REFUSED`

This means your PHP web server (Apache) is not running. You need to start it before the app can connect.

## Option 1: Using XAMPP (Recommended for Windows)

1. **Download XAMPP** (if not installed):
   - Go to: https://www.apachefriends.org/
   - Download and install XAMPP

2. **Start XAMPP Control Panel**:
   - Open XAMPP Control Panel
   - Click "Start" next to **Apache**
   - Click "Start" next to **MySQL**
   - Both should show green "Running" status

3. **Verify it's working**:
   - Open browser and go to: `http://localhost`
   - You should see the XAMPP welcome page

4. **Set up your project**:
   - Copy your project folder to: `C:\xampp\htdocs\SNSU-App\`
   - OR configure XAMPP to use your current folder location

## Option 2: Using WAMP

1. **Start WAMP Server**:
   - Open WAMP
   - Click the WAMP icon in system tray
   - Make sure Apache and MySQL are green/running

2. **Set up your project**:
   - Copy project to: `C:\wamp64\www\SNSU-App\`
   - OR configure virtual host

## Option 3: Using PHP Built-in Server (Easiest - Recommended!)

**Quick Start Script** (Windows):
1. Double-click `start-php-server.bat` in your project folder
2. Keep the window open (server runs in it)
3. Make sure MySQL is running (via XAMPP/WAMP)

**Manual Start** (Windows/Mac/Linux):
1. **Open Terminal/Command Prompt** in your project folder
2. **Run**:
   ```
   php -S localhost:8080 -t .
   ```
3. **Keep the terminal open** - server runs here
4. **Note**: You still need MySQL running (start via XAMPP/WAMP/MAMP)

**The proxy is configured for port 8080**, so this will work immediately!

## Verify Server is Running

After starting your server, test these URLs in your browser:

- `http://localhost:8080/snsu-app/login.php` - Should show JSON (even if it's an error)
- `http://localhost:8080/snsu-app/register.php` - Should show JSON (even if it's an error)

**Note**: If using XAMPP/WAMP on port 80, use `http://localhost/snsu-app/...` instead

If you see JSON responses, your server is working! ✅

## Common Issues

1. **Port 80 already in use**:
   - Another application is using port 80
   - Change Apache port in XAMPP/WAMP settings
   - Update `proxy.conf.json` to use the new port

2. **MySQL not starting**:
   - Check if MySQL service is already running
   - Check XAMPP/WAMP error logs

3. **Files not found**:
   - Make sure PHP files are in the correct location
   - Check Apache document root configuration

## After Starting Server

1. **Restart your Ionic dev server**:
   ```
   ionic serve
   ```
   or
   ```
   ng serve
   ```

2. **Try logging in/registering again** - it should work now!

