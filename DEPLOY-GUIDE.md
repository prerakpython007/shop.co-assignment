# Deploy Shop.co Theme — Full Step-by-Step Guide

---

## PART 1: Prepare Your Local Database

### Step 1: Install Better Search Replace Plugin
1. Open your local WordPress admin (`http://shopco.local/wp-admin`)
2. Go to **Plugins → Add New**
3. Search "Better Search Replace" by Delicious Brains
4. Click **Install Now**, then **Activate**

### Step 2: Run Search & Replace
1. Go to **Tools → Better Search Replace**
2. In the **Search for** field:
   ```
   http://shopco.local
   ```
3. In the **Replace with** field, leave it blank for now — we just want to see what will be replaced
4. Select **all tables** (hold Ctrl/Cmd to select all)
5. Check **Run as dry run**
6. Click **Run Search/Replace** — this shows you everything that will be changed
6. Uncheck **Run as dry run**
7. Click **Run Search/Replace**

> All `http://shopco.local` references in the database are now replaced with the new domain. **Do not close this tab yet.**

### Step 3: Export the Database
1. Open **phpMyAdmin** (`http://shopco.local/phpmyadmin`)
2. Click your database in the left sidebar
3. Click **Export** tab at the top
4. Click **Go** (or **Export** with default settings)
5. Your database SQL file downloads

---

## PART 2: Set Up Oracle Cloud Free VPS

### Step 1: Create Oracle Cloud Account
1. Go to [cloud.oracle.com](https://cloud.oracle.com)
2. Click **Sign Up** → use your email
3. Verify your email and complete registration
4. Add a payment method (required — free tier doesn't charge)

### Step 2: Create a Free VPS Instance
1. Log into Oracle Cloud Console
2. From the hamburger menu (top left), go to:
   **Compute → Instances**
3. Click **Create Instance**
4. Settings:
   - **Name:** `wordpress-vps`
   - **Image:** Oracle Linux 8 (default)
   - **Shape:** Select **Ampere** (ARM) or **Intel** — look for "Always Free" label
   - **SSH Keys:** Click **Save Private Key** — save the `.pem` file to your Downloads folder
5. Click **Create** — wait 2-3 minutes for it to provision

### Step 3: Note Your Public IP Address
Once the instance is running, you'll see a **Public IP Address** (e.g. `123.45.67.89`). Save this — you'll need it.

---

## PART 3: Connect to Your VPS via SSH

### On Mac/Linux:
Open Terminal and run:
```bash
ssh -i ~/Downloads/your-key-file.pem opc@YOUR_PUBLIC_IP
```
*(The key file is the `.pem` you downloaded in Part 2 Step 3)*

### On Windows (PowerShell):
```powershell
ssh -i .\Downloads\your-key-file.pem opc@YOUR_PUBLIC_IP
```

You'll see a security warning the first time — type `yes` and press Enter.

---

## PART 4: Set Up LAMP Stack on the VPS

Run these commands one by one:

### Update the system
```bash
sudo dnf update -y
```

### Install Apache (web server)
```bash
sudo dnf install httpd -y
sudo systemctl start httpd
sudo systemctl enable httpd
```

### Install MySQL
```bash
sudo dnf install mysql mysql-server -y
sudo systemctl start mysqld
sudo systemctl enable mysqld
```

### Secure MySQL setup
```bash
sudo mysql_secure_installation
```
Press Enter for all defaults — set a root password and remember it.

### Install PHP 8.x
```bash
sudo dnf install php php-mysqlnd php-fpm php-gd php-xml php-mbstring -y
sudo systemctl restart httpd
```

### Open Firewall
```bash
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --reload
```

---

## PART 5: Set Up WordPress Database

```bash
sudo mysql -u root -p
```

Enter the root password you set above. Then run:

```sql
CREATE DATABASE wordpress;
CREATE USER 'wpuser'@'localhost' IDENTIFIED BY 'YourStrongPassword123';
GRANT ALL PRIVILEGES ON wordpress.* TO 'wpuser'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

> Replace `YourStrongPassword123` with a real password — save it somewhere.

---

## PART 6: Upload Your Theme to the VPS

### Option A: Download from Local (easiest)

On your local machine, zip the theme folder:
```bash
cd /var/www/shopco/wp-content/themes/
zip -r shopco-theme.zip shopco-theme/
```

Upload to your live server using **FileZilla** or similar FTP client:
- Host: `YOUR_PUBLIC_IP`
- Username: `opc`
- Password: (your SSH password or key)

Navigate to `/var/www/html/` and upload the theme zip there.

Then SSH back into your VPS and run:
```bash
cd /var/www/html
unzip shopco-theme.zip
sudo mv shopco-theme /var/www/html/wp-content/themes/
sudo chown -R apache:apache /var/www/html/wp-content/themes/shopco-theme
```

### Option B: Direct Upload via FileZilla
Connect via SFTP on port 22 using the `.pem` key file. Navigate to `/var/www/html/wp-content/themes/` and upload the theme folder directly.

---

## PART 7: Import Your Database

### Upload the SQL file to the VPS

Using FileZilla, upload your exported `.sql` file to `/home/opc/` on the VPS.

Then SSH in and run:
```bash
mysql -u wpuser -p wordpress < /home/opc/your-database-file.sql
```

Enter the password `YourStrongPassword123`.

---

## PART 8: Configure WordPress

### Update wp-config.php
```bash
sudo nano /var/www/html/wp-config.php
```

Or create it if it doesn't exist:
```bash
sudo nano /var/www/html/wp-config.php
```

Add this content:
```php
<?php
define( 'DB_NAME', 'wordpress' );
define( 'DB_USER', 'wpuser' );
define( 'DB_PASSWORD', 'YourStrongPassword123' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8' );

define( 'WP_HOME', 'http://YOUR_PUBLIC_IP' );
define( 'WP_SITEURL', 'http://YOUR_PUBLIC_IP' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', false );

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
```

Press `Ctrl+O` to save, `Ctrl+X` to exit.

### Set correct permissions
```bash
sudo chown -R apache:apache /var/www/html
sudo chmod -R 755 /var/www/html
```

### Fix SELinux (if needed)
```bash
sudo setsebool -P httpd_can_network_connect=1
```

### Restart Apache
```bash
sudo systemctl restart httpd
```

---

## PART 9: Access Your Site

Open your browser and go to:
```
http://YOUR_PUBLIC_IP
```

Your WordPress site should now be live!

---

## PART 10: Point a Domain Name (Optional)

If you have a domain name and want to use it instead of the IP:

1. Go to your domain registrar (Namecheap, GoDaddy, Cloudflare, etc.)
2. Add a DNS **A record** pointing to your VPS public IP:
   - **Host:** `@` (or `www`)
   - **Value:** `YOUR_PUBLIC_IP`
   - **TTL:** 3600 (or Auto)

3. Update `wp-config.php`:
   ```php
   define( 'WP_HOME', 'https://yourdomain.com' );
   define( 'WP_SITEURL', 'https://yourdomain.com' );
   ```

4. Enable free SSL with Let's Encrypt:
   ```bash
   sudo dnf install certbot python3-certbot-apache -y
   sudo certbot --apache -d yourdomain.com
   ```

5. After SSL is set up, update wp-config.php to use `https://`.

---

## Quick Checklist Before Going Live

- [ ] Better Search Replace run on local database
- [ ] Database exported
- [ ] Oracle Cloud VPS created
- [ ] LAMP stack installed
- [ ] WordPress database created
- [ ] Theme uploaded to VPS
- [ ] SQL file imported to live database
- [ ] `wp-config.php` configured
- [ ] Permissions set
- [ ] Site accessible at public IP
- [ ] SSL certificate installed (if using domain)
