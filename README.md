# Tor Onion Web Deployment Lab

## Overview

This project demonstrates how to host a simple PHP web application on Linux and make it accessible through the Tor network using a v3 Onion Service.

The lab uses Apache, PHP, and Tor to deploy and test a basic website through a `.onion` address.

---

## Requirements

- Linux
- Apache2
- PHP
- Tor!
- Tor Browser

---

## 1. Install dependencies

```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php tor -y
```

---

## 2. Deploy the PHP application

Clone the repository:

```bash
git clone https://github.com/ilyess-sellami/Tor-Onion-Web-Deployment-Lab.git
```

Copy the application to Apache's web directory:

```bash
sudo cp Tor-Onion-Web-Deployment-Lab/index.php /var/www/html/index.php
```

Set permissions:

```bash
sudo chown www-data:www-data /var/www/html/index.php
sudo chmod 644 /var/www/html/index.php
```

Start Apache:

```bash
sudo systemctl enable --now apache2
```

Test locally:

```bash
curl http://127.0.0.1/
```

---

## 3. Configure Apache for local access

Edit the Apache ports configuration:

```bash
sudo nano /etc/apache2/ports.conf
```

Ensure Apache listens only on localhost:

```apache
Listen 127.0.0.1:8080
```

Edit the default virtual host:

```bash
sudo nano /etc/apache2/sites-available/000-default.conf
```

Set the virtual host to:

```apache
<VirtualHost 127.0.0.1:8080>
    DocumentRoot /var/www/html
</VirtualHost>
```

Restart Apache:

```bash
sudo apache2ctl configtest
sudo systemctl restart apache2
```

Verify:

```bash
curl http://127.0.0.1:8080/
```

---

## 4. Configure the Tor Onion Service

Create a dedicated directory:

```bash
sudo mkdir -p /var/lib/tor/php_onion
sudo chown debian-tor:debian-tor /var/lib/tor/php_onion
sudo chmod 700 /var/lib/tor/php_onion
```

Edit the Tor configuration:

```bash
sudo nano /etc/tor/torrc
```

Add:

```text
HiddenServiceDir /var/lib/tor/php_onion/
HiddenServicePort 80 127.0.0.1:8080
```

Restart Tor:

```bash
sudo systemctl restart tor@default
```

Check its status:

```bash
sudo systemctl status tor@default
```

---

## 5. Retrieve the Onion address

Execute:

```bash
sudo cat /var/lib/tor/php_onion/hostname
```

Copy the generated v3 `.onion` address.

---

## 6. Test the Onion Service

1. Launch Tor Browser.
2. Connect to the Tor network.
3. Enter your generated `.onion` address.
4. Verify that the PHP application loads.

The expected page should display:

- Welcome to My Onion Service
- Service Status: Operational
- Hosting Environment: Linux
- Application: PHP

---

## 7. Deployment verification

Check Apache:

```bash
sudo systemctl status apache2
```

Check Tor:

```bash
sudo systemctl status tor@default
```

Check the local application:

```bash
curl http://127.0.0.1:8080/
```

Check listening ports:

```bash
sudo ss -lntp
```

Confirm Apache is listening only on `127.0.0.1:8080`.

---

## Security Considerations

- Keep the Onion Service private keys protected.
- Do not expose Apache directly to external networks.
- Do not enable PHP error display in production.
- Keep and installed packages updated.
- Do not publish the contents of the Tor service directory.
- This demonstration website is public to anyone who knows its Onion address.

---

## Disclaimer

This project is intended for educational purposes and authorized lab environments. All deployment and testing activities should be performed on systems you own or have permission to administer.
