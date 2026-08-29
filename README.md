# বাংলাদেশ ইসলামী ছাত্রশিবির — নোয়াখালী জেলা শাখা (Official Unit Website)

Official, modern, and accessible web application for **Bangladesh Islami Chhatrashibir, Noakhali District Unit (বাংলাদেশ ইসলামী ছাত্রশিবির — নোয়াখালী জেলা শাখা)**.

---

## 🌟 Tech Stack & Design System

- **Framework**: Laravel 12.x (PHP 8.2+)
- **Authentication & Authorization**: Laravel Breeze with custom Role-Based Access Control (`super_admin` and `content_editor`)
- **Frontend & Styling**: Tailwind CSS v3 with exact design tokens from `shibir.org.bd`:
  - Institutional Navy (`#114575`)
  - Accent Red (`#E93E3F`)
  - Bright Cyan (`#00B3F1`)
  - Ice Blue Surface (`#E0F2FE` / `#D0E7FF`)
  - Dark Slate Text (`#212529`)
- **Interactivity**: Alpine.js (Lightweight interactive mobile menu, modal confirmations, image lightbox)
- **Typography**: `Hind Siliguri` (Bengali Display & Body), `Noto Serif Bengali` (Editorial & Headers), `Inter` (English)
- **Database**: SQLite (default / testing) or MySQL/MariaDB (XAMPP production)

---

## 🚀 Key Modules & Features

### 1. Public Portal & Localization
- **Bilingual Interface**: Full Bengali (`bn`) & English (`en`) parallel translation support with real-time session switcher.
- **Home Page (`/`)**:
  - Full-bleed Institutional Navy hero section with centered typography and dual CTA actions.
  - Latest 4 news & press releases with category tags and publication dates.
  - Upcoming & ongoing programs preview in dedicated surface color-blocked band.
  - District unit leadership highlight.
  - Publications library showcase with direct download links.
  - Full-width membership call-to-action banner.
- **About Page (`/about`)**: Organization background, 5-point manifesto (দাওয়াত, সংগঠন, প্রশিক্ষণ, ছাত্র আন্দোলন, ইসলামী সমাজ বিনির্মাণ), and Noakhali district unit overview.
- **Leadership Roster (`/leadership`)**: 3-tier organizational hierarchy (District Unit, Thana/Upazila, Campus/Ward) ordered by display rank with contact info.
- **News & Press Releases (`/news` & `/news/{slug}`)**: Category filtering chips, keyword search, Open Graph social cards, share buttons (Facebook, X/Twitter, WhatsApp), and recent news sidebar.
- **Events Calendar (`/events` & `/events/{slug}`)**: Split into "Upcoming & Ongoing Programs" and "Past Programs" with venue, time, and date cards.
- **Photo Gallery (`/gallery` & `/gallery/{slug}`)**: Categorized photo albums with interactive **Alpine.js Lightbox Viewer** for full-screen photo browsing.
- **Publications Library (`/publications`)**: PDF booklets with download counters and secure file streaming (`/publications/{slug}/download`).
- **Membership Application Form (`/membership`)**: Validated submission form, honeypot anti-spam protection (`website_url_hp`), rate limiting, and in-panel administrative review workflow.
- **Contact Page (`/contact`)**: Office address, telephone, email, map info, and validated contact form with honeypot & throttling.
- **Dynamic XML Sitemap (`/sitemap.xml`)**: Auto-generated XML sitemap covering all static routes, news items, events, photo albums, and publications.
- **Robots Configuration (`/robots.txt`)**: Crawler guidelines protecting administrative areas while exposing public content and sitemap.

### 2. Administrative Control Panel (`/admin`)
- **Role-Based Security**:
  - `super_admin`: Full access across all modules, Site Settings, and Admin Users management.
  - `content_editor`: Scoped access to create, edit, and publish News, Events, Leadership, Gallery, and Publications.
- **Dashboard (`/admin`)**: Real-time metrics, quick action buttons, pending applications badge counter, and unread contact messages.
- **News Management (`/admin/news`)**: Rich text editor support, featured image uploads, publication status (`published`/`draft`), and bilingual content fields.
- **Event Management (`/admin/events`)**: Date, time, venue, description, banner upload, and featured event toggle.
- **Leadership Management (`/admin/committee`)**: Photo upload, committee hierarchy selector, ordering rank, and public visibility toggle.
- **Gallery Management (`/admin/gallery`)**: Album creation and multi-photo drag-and-drop bulk uploader with photo captions and deletion.
- **Publications Management (`/admin/publications`)**: PDF file uploads (up to 20MB), cover image uploads, and download analytics.
- **Membership Applications Manager (`/admin/applications`)**: Status workflow (`new`, `reviewed`, `approved`, `rejected`), applicant details inspection, admin internal notes, and secure deletion.
- **Contact Messages Inbox (`/admin/messages`)**: Read/unread status toggle, `mailto:` automated response launcher, and message pruning.
- **Site Settings (`/admin/settings` - Super Admin)**: Organization names, taglines, logo upload, office address, phone, email, social links, and SEO defaults.
- **Admin Users Management (`/admin/users` - Super Admin)**: User invitation, role assignment, password modification, and self-deletion safeguards.

---

## 🔒 Security & Performance Hardening

- **Honeypot Spam Defense**: Invisible honeypot inputs on public membership and contact forms to reject automated bot spam without CAPTCHA friction.
- **Rate Limiting**: Built-in `throttle:10,1` (max 10 requests/minute) on public submission endpoints.
- **Strict File Upload Validation**: Enforced MIME type checking (`image/jpeg,png,webp,svg`, `application/pdf`) and size caps (5MB images, 20MB PDFs).
- **Cross-Site Request Forgery (CSRF)**: CSRF token verification across all forms.
- **Output Sanitization**: Blade HTML escaping on all dynamic data.

---

## 🛠️ Local Development & Setup

### Prerequisites
- PHP 8.2 or higher (with `pdo`, `mbstring`, `openssl`, `fileinfo`, `gd` or `imagick` extensions)
- Composer 2.x
- Node.js 18+ and NPM
- SQLite or MySQL (XAMPP)

### Installation Steps

1. **Clone repository and navigate to root**:
   ```bash
   cd c:\xampp\htdocs\shibir-noakhali
   ```

2. **Install dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Prepare Storage & Database**:
   ```bash
   php artisan storage:link
   php artisan migrate:fresh --seed
   ```

5. **Build Frontend Assets**:
   ```bash
   npm run build
   # or for live development:
   # npm run dev
   ```

6. **Serve the Application**:
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000` (or `http://localhost/shibir-noakhali` via XAMPP Apache).

---

## 🔑 Default Credentials (Seed Data)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Super Admin** | `superadmin@shibir.org.bd` | `password` |
| **Content Editor** | `editor@shibir.org.bd` | `password` |

---

## 🧪 Running Automated Tests

Run the full PHPUnit test suite:
```bash
php artisan test
```
All **46 unit and feature test cases** will run and verify public routing, guest redirects, authentication, role authorization (HTTP 403 barriers), CRUD operations, form submissions, and sitemap generation.

---

## 🚢 Production Deployment Commands

When deploying to a production server:
```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
