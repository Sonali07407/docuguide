# DocuGuide &mdash; Step-by-Step Build Guide (Full Project)

**Stack: HTML + CSS + PHP + MySQL**
**All 10 modules from the proposal + system flow**

Read this like a recipe. Each step: **what to do**, **why**, **what you'll see**.

---

## Before you start

| Tool | What it does |
|---|---|
| **XAMPP** | PHP + MySQL in one install (apachefriends.org) |
| **VS Code** | Editor to write and run the code |

Start XAMPP -> **Apache** and **MySQL** must be green.

---

## The folder structure (memorize this &mdash; viva question!)

```
htdocs/docuguide/
+-- config/
|   +-- db.php            <- MySQL connection (PDO)
|   +-- auth.php          <- sessions, login checks, CSRF
+-- includes/
|   +-- header.php        <- top bar + nav + login buttons
|   +-- footer.php        <- footer + links
+-- assets/
|   +-- style.css         <- all Design A styles + print rules
+-- admin/
|   +-- _layout_start.php <- admin sidebar wrapper (open)
|   +-- _layout_end.php   <- admin sidebar wrapper (close)
|   +-- login.php         <- admin login
|   +-- dashboard.php     <- stats + new feedback
|   +-- documents.php     <- add / edit / delete documents
|   +-- categories.php    <- add / delete categories
|   +-- feedback.php      <- mark feedback reviewed
|   +-- logout.php
+-- index.php             <- Modules 1+2+3 (Home, Search, Categories)
+-- category.php          <- one category&rsquo;s documents
+-- document.php          <- Module 6 (Application Guide) + favourite save
+-- eligibility.php       <- Module 4 (Eligibility Checker)
+-- checklist.php         <- Module 5 (Checklist + Print/PDF)
+-- login.php             <- Module 7 (User login)
+-- register.php          <- Module 7 (User register)
+-- account.php           <- Module 7 (Favourites / My Account)
+-- feedback.php          <- Module 8 (Feedback form)
+-- database.sql          <- Module 10 (MySQL schema + sample data)
+-- STEP_BY_STEP.md       <- this file
```

---

## Step 1 &mdash; Database (Module 10)

1. `http://localhost/phpmyadmin` -> **Import** -> `database.sql` -> **Go**
2. Tables created: `ADMIN, USER, CATEGORY, DOCUMENT, REQUIREMENT,
   APPLICATION_STEP, FAQ, ELIGIBILITY_QUESTION, FEEDBACK, FAVOURITE`

**Why:** every page reads/writes these tables. `ELIGIBILITY_QUESTION`
supports Module 4; `FAVOURITE` supports Module 7.

**Demo logins (real bcrypt hashes in the DB):**
| Role | Username | Password |
|---|---|---|
| User | demo@docuguide.local | demo123 |
| Admin | admin | docuguide2026 |

---

## Step 2 &mdash; `config/db.php` (connection)

PDO connection with friendly error page if MySQL is down.
**One file** &mdash; change password here only.

## Step 3 &mdash; `config/auth.php` (sessions)

- `current_user()` &mdash; who is logged in (or null)
- `is_admin()` &mdash; admin flag in session
- `require_login()` / `require_admin()` &mdash; redirect if not allowed
- `csrf_token()` / `csrf_check()` &mdash; stops fake form posts

**Viva line:** *&ldquo;All write operations are protected with CSRF tokens,
and passwords are stored as bcrypt hashes, never plain text.&rdquo;*

---

## Step 4 &mdash; `includes/header.php` + `footer.php`

Same shell on every page. Detects:
- logged-out -> **Login / Sign In** buttons
- logged-in user -> *** My Favourites** + first name
- admin -> **Admin Panel / Logout**

`$base` variable fixes asset/nav links when inside `/admin/`.

---

## Step 5 &mdash; `assets/style.css` (Design A)

Official-portal look: navy top bar, Poppins font, tricolor hero,
6 category icons, trust bar, attention banner.

Plus module styles: forms, quiz, checklist, admin tables, flow columns.
**Print rules** hide nav/footer so the checklist prints clean.

---

## Step 6 &mdash; `index.php` (Modules 1, 2, 3 + System Flow)

1. **Search** &mdash; `?q=` -> SQL `LIKE` on name, description, category
2. **Categories** &mdash; 6 cards with SVG icons (DB-driven)
3. **Guides list** &mdash; all 16 documents
4. **10 Module cards** &mdash; each links to its working module
5. **System Flow** &mdash; Visitor / User / Admin columns (from Use Case diagram)
6. **Trust bar + Attention banner + About**

## Step 7 &mdash; `category.php` / `document.php`

- `category.php?id=` -> documents of that category
- `document.php?id=` -> Application Guide from 4 tables:
  DOCUMENT, REQUIREMENT, APPLICATION_STEP, FAQ
- Action bar: **Check eligibility &middot; Open checklist &middot; Save to favourites**

---

## Step 8 &mdash; Module 4: `eligibility.php`

1. Step 1: pick a document
2. Step 2: answer Yes/No questions from `ELIGIBILITY_QUESTION`
3. Result: **[OK] Eligible** (all yes) or ** Not yet** (with note what to do first)

## Step 9 &mdash; Module 5: `checklist.php?id=`

- Lists REQUIREMENT rows as tick boxes
- Progress bar updates
- **Print / Save as PDF** button -> `@media print` CSS hides everything else

---

## Step 10 &mdash; Module 7: User Account

- `register.php` -> INSERT into USER with `password_hash()`
- `login.php` -> `password_verify()` -> session
- `account.php` -> list/add/remove FAVOURITE rows, logout

## Step 11 &mdash; Module 8: `feedback.php`

- Form -> INSERT into FEEDBACK (status = 'New')
- Shows your past feedback + recently reviewed public ones

---

## Step 12 &mdash; Module 9: Admin Panel (`admin/`)

| Page | Does |
|---|---|
| `login.php` | checks ADMIN table, sets `isAdmin` session |
| `dashboard.php` | 4 stat cards + new feedback + recent docs |
| `documents.php` | **Add / Edit / Delete** documents (full CRUD) |
| `categories.php` | Add / Delete categories (blocked if docs exist) |
| `feedback.php` | Mark **New -> Reviewed**, delete |

Every admin page calls `require_admin()` first &mdash; normal users get redirected.

---

## Test checklist (do this before your demo)

- [ ] Home: hero, 6 categories, 16 guides, 10 module cards, system flow
- [ ] Search "passport" -> 1 result
- [ ] Eligibility: Driving Licence -> 3 questions -> Yes = eligible, No = note
- [ ] Checklist: tick items, progress moves, Print shows only the list
- [ ] Register new user -> account page shows name
- [ ] Save favourite -> appears in account, remove works
- [ ] Feedback submit -> admin sees it as **New**
- [ ] Admin login -> dashboard stats -> add a document -> it appears on home
- [ ] Admin feedback -> Mark reviewed -> status turns green
- [ ] Non-admin visiting `admin/dashboard.php` -> redirected to admin login

---

## Viva: explain the System Flow (30 seconds)

> &ldquo;Three actors use the system. A **visitor** searches, browses categories,
> checks eligibility, prints the checklist and opens the official link.
> A **registered user** additionally saves favourites and sends feedback &mdash;
> stored in the USER, FAVOURITE and FEEDBACK tables.
> An **admin** logs in, manages DOCUMENT and CATEGORY rows and reviews
> feedback. All data lives in MySQL; passwords are hashed; forms use CSRF tokens.&rdquo;

---

## Viva: how does search work?

> &ldquo;The form sends the keyword in the URL. PHP reads it and runs a SQL LIKE
> query on document name, description and category, then prints results
> with a PHP loop.&rdquo;

## Viva: how does document.php show different pages?

> &ldquo;It reads `id` from the URL, then queries DOCUMENT, REQUIREMENT,
> APPLICATION_STEP and FAQ with that id. Same file, different data.&rdquo;

---

## Common errors

| Error | Fix |
|---|---|
| Database connection failed | XAMPP MySQL not started, or import database.sql |
| Page looks unstyled | Check header.php CSS path (`$base` for admin) |
| Redirect loop on admin | Session lost &mdash; login again at admin/login.php |
| Favourite not saving | Must be logged in first |
| Print shows whole site | Hard-refresh &mdash; print CSS may be cached |

---

## Make it YOURS (before submission)

1. Add one document via **Admin -> Documents -> Add**
2. Change one FAQ answer in phpMyAdmin
3. Be able to explain Step 12 (admin CRUD) without notes
4. Keep the disclaimer: *&ldquo;We only guide, official portals decide.&rdquo;*

Good luck &mdash; you&rsquo;ve got this. 
