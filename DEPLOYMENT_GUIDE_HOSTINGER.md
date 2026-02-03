# Hostinger Deployment Guide for MB IT Skill Institute

Follow this step-by-step guide to upload your website to Hostinger.

## Phase 1: Preparation (Local Computer)

1.  **Locate Your Project Folder**:
    *   Go to your folder: `e:\xampp\htdocs\mb`
2.  **Create a ZIP File**:
    *   Select **ALL** files and folders inside `mb` (including `.htaccess`, `vendor`, `assets`, etc.).
    *   Right-click -> **Send to** -> **Compressed (zipped) folder**.
    *   Name it `website_backup.zip`.

---

## Phase 2: Database Setup (Hostinger Dashboard)

1.  **Log in to Hostinger**: Go to [hpanel.hostinger.com](https://hpanel.hostinger.com/).
2.  **Go to Databases**:
    *   Click on **Hosting** -> **Manage** (next to your domain).
    *   Scroll down to the **Databases** section and click **Management**.
3.  **Create a New Database**:
    *   **MySQL Database Name**: e.g., `u123456789_mb_institute`
    *   **MySQL Username**: e.g., `u123456789_admin`
    *   **Password**: *Create a strong password and save it!*
    *   Click **Create**.
4.  **Save Credentials**:
    *   Copy the **Database Name**, **Username**, and **Password**. You will need these in the next step.
    *   *Note: Your "DB Host" is almost always `localhost` on Hostinger.*

---

## Phase 3: Configuration Update (Crucial Step)

1.  **Open `db_connect.php`** (either locally before zipping, or edit it on Hostinger later).
2.  Update the file with your **Hostinger DB details**:

```php
<?php
$db_host = 'localhost';          // Keep as localhost
$db_user = 'u123456789_admin';   // REPLACE with your Hostinger Username
$db_pass = 'YourStrongPassword'; // REPLACE with your Hostinger Password
$db_name = 'u123456789_mb';      // REPLACE with your Hostinger Database Name

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
// ... rest of the file
?>
```

---

## Phase 4: Upload Files (File Manager)

1.  **Go to File Manager**:
    *   In Hostinger Dashboard, go to **Files** -> **File Manager**.
    *   Click **Access files of [yourwebsite.com]**.
2.  **Navigate to public_html**:
    *   Double-click the `public_html` folder.
    *   *Delete any default files like `default.php` if they exist.*
3.  **Upload the Zip**:
    *   Click the **Upload** icon (up arrow) in the top right.
    *   Select your `website_backup.zip` file.
4.  **Extract the Zip**:
    *   Right-click `website_backup.zip`.
    *   Select **Extract**.
    *   Choose `.` (dot) or ensure extracting directly to `public_html`.
    *   *Ensure your files are not inside a subfolder like `mb/` inside `public_html`. If they are, move them out to the main `public_html` folder.*

---

## Phase 5: Final Verification

1.  **Visit Your Website**: Go to `www.your-domain.com`.
2.  **Test the Admin Panel**:
    *   Go to `www.your-domain.com/admin_login.php`.
    *   Login with `muneezabilal` / `muneeza8090`.
3.  **Test Admission Form**:
    *   Fill out a dummy admission form.
    *   Check if it appears in the dashboard.
    *   Check if email is sent (if SMTP is configured correctly).

**Note on Email**: Gmail SMTP might block sign-ins from new locations (Hostinger server). You might need to check your Google Account activity or ensure your App Password is valid for this new server location.
