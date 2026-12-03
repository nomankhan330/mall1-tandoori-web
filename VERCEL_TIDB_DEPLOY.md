# Deploy Mall1 Tandoori (Laravel + TiDB Cloud MySQL) on Vercel

## Step 1: Create Free TiDB Cloud Database
1. Sign up at **https://tidbcloud.com** (Free Serverless Tier — 5 GB).
2. Create a **Serverless Cluster** (region: Singapore or closest to Pakistan).
3. Click **Connect** → copy these values:
   - `DB_HOST` (e.g., `gateway01.ap-southeast-1.prod.aws.tidbcloud.com`)
   - `DB_PORT` (`4000`)
   - `DB_DATABASE` (`mall1tandori` — create it in TiDB SQL Editor: `CREATE DATABASE mall1tandori;`)
   - `DB_USERNAME` (e.g., `2abcXYZ.root`)
   - `DB_PASSWORD` (your generated password)

## Step 2: Run Migrations & Seed TiDB Once from Local PC
Temporarily put your TiDB credentials in `.env` (or pass them in terminal) and run:
```bash
cd D:\laragon\www\mall1tandori\laravel
php artisan migrate --seed --force
```
*(This creates all 9 tables + Master Admin `admin / 123`, 5 Portal Users, and 5 Staff Employees inside TiDB!)*

## Step 3: Push `laravel` Folder to GitHub & Import on Vercel
1. Push `D:\laragon\www\mall1tandori\laravel` to a GitHub repo.
2. Go to **https://vercel.com/new** → Import that repo.
3. Add these **Environment Variables** in Vercel Project Settings:
   - `APP_KEY` = `base64:Szz9kmg5KOhY/5e/PXwC6Da5A8pwzwy80yIzMg+BFHM=` *(or generate a fresh one via `php artisan key:generate --show`)*
   - `APP_URL` = `https://your-project-name.vercel.app`
   - `DB_HOST` = `<your-tidb-host>`
   - `DB_PORT` = `4000`
   - `DB_DATABASE` = `mall1tandori`
   - `DB_USERNAME` = `<your-tidb-username>`
   - `DB_PASSWORD` = `<your-tidb-password>`
   - `CRON_SECRET` = `<any-random-secret>` *(optional, protects `/api/cron/rollover`)*
4. Click **Deploy**!

## Step 4: Build Live Android APK
1. Open your `android-app` GitHub repo → **Actions → Build Mall1 Tandoori Android APK → Run workflow**.
2. Paste your live Vercel URL (`https://your-project-name.vercel.app`) into `server_url` and click **Run workflow**.
3. Download **`Mall1Tandoori-base.apk`** and install on Android phones — 100% live synced with TiDB MySQL!
