# Hammad Portfolio — PHP Backend Setup

No Node.js server needed. No MongoDB. Just PHP + JSON files.

---

## How It Works

```
client/ (React)  ──HTTP──▶  backend/ (PHP)  ──reads/writes──▶  backend/data/*.json
```

Every admin change saves instantly to JSON files.
The portfolio frontend reads from the same files — changes appear globally immediately.

---

## OPTION A — XAMPP (Recommended, easiest)

### Step 1 — Install XAMPP
Download from: https://www.apachefriends.org
Install it → Open XAMPP Control Panel → Start **Apache**

### Step 2 — Copy project to htdocs
Copy your entire `portfolio` folder into:
```
C:\xampp\htdocs\hammad-portfolio\
```
So the structure looks like:
```
C:\xampp\htdocs\hammad-portfolio\
├── backend\
│   ├── api\
│   ├── data\
│   ├── helpers\
│   ├── uploads\
│   └── seed.php
└── client\
```

### Step 3 — Run seed to create admin password
Open your browser and go to:
```
http://localhost/hammad-portfolio/backend/seed.php
```
You'll see: ✅ Seed complete!

### Step 4 — Start the React frontend
Open terminal in VS Code, go to client folder:
```bash
cd client
npm run dev
```

### Step 5 — Open your website
| URL | What you see |
|-----|-------------|
| http://localhost:5173 | Portfolio website |
| http://localhost:5173/login | Admin login |
| http://localhost:5173/admin | Admin dashboard |

**Login:** admin@hammad.dev / Admin@1234!

---

## OPTION B — PHP Built-in Server (no XAMPP)

### Step 1 — Check PHP is installed
```bash
php --version
```
If not installed: https://windows.php.net/download → download Thread Safe ZIP → extract to C:\php → add to PATH

### Step 2 — Start PHP server
Open terminal in the `backend` folder:
```bash
cd backend
php -S localhost:8000
```

### Step 3 — Update client .env
Open `client/.env` and change to:
```
VITE_API_URL=http://localhost:8000/api
```

### Step 4 — Run seed
```bash
php seed.php
```

### Step 5 — Start React
Open a second terminal:
```bash
cd client
npm run dev
```

---

## Files Updated in client/

After replacing the backend, copy these files:

| From `client-updates/` | Copy to |
|------------------------|---------|
| `api.js` | `client/src/services/api.js` |
| `portfolio.service.js` | `client/src/services/portfolio.service.js` |
| `AuthContext.jsx` | `client/src/context/AuthContext.jsx` |
| `.env` | `client/.env` |

---

## Data Storage

All data lives in `backend/data/` as JSON files:

| File | Content |
|------|---------|
| `about.json` | Your bio, stats, availability |
| `projects.json` | Portfolio projects |
| `experiences.json` | Work history |
| `skills.json` | Skill groups |
| `leads.json` | Contact form submissions |
| `users.json` | Admin accounts |
| `tokens.json` | Auth tokens (auto-managed) |

### Edit data directly
You can also open any `.json` file in VS Code and edit it directly.
Changes appear on the website instantly on next page refresh.

---

## Admin Credentials
- Email: `admin@hammad.dev`
- Password: `Admin@1234!`

---

## API Endpoints

| Method | URL | Auth | Description |
|--------|-----|------|-------------|
| POST | `/auth.php?action=login` | No | Login |
| POST | `/auth.php?action=logout` | Yes | Logout |
| GET | `/about.php` | No | Get about |
| PUT | `/about.php` | Yes | Update about |
| GET | `/projects.php` | No | List projects |
| POST | `/projects.php` | Yes | Create project |
| PUT | `/projects.php?id=X` | Yes | Update project |
| DELETE | `/projects.php?id=X` | Yes | Delete project |
| GET | `/experiences.php` | No | List experiences |
| POST | `/experiences.php` | Yes | Create experience |
| PUT | `/experiences.php?id=X` | Yes | Update experience |
| DELETE | `/experiences.php?id=X` | Yes | Delete experience |
| GET | `/skills.php` | No | List skills |
| PUT | `/skills.php` | Yes | Update skills |
| POST | `/leads.php` | No | Submit contact form |
| GET | `/leads.php` | Yes | List leads (admin) |
| PUT | `/leads.php?id=X` | Yes | Update lead status |
| POST | `/upload.php` | Yes | Upload image |
