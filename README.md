# HSL Labs Command Center - Setup & Usage Guide

## 📋 Table of Contents

1. [Project Overview](#project-overview)
2. [System Requirements](#system-requirements)
3. [Installation & Setup](#installation--setup)
4. [Project Structure](#project-structure)
5. [Usage Guide](#usage-guide)
6. [API Endpoints](#api-endpoints)
7. [Features](#features)
8. [Troubleshooting](#troubleshooting)

---

## 📊 Project Overview

**HSL Labs Command Center** is a comprehensive healthcare laboratory operations management dashboard built with Laravel, Vue.js, and Chart.js. It provides real-time monitoring of patient intake, inventory management, billing records, training progress, and operational tasks.

### Key Capabilities:

- Real-time KPI monitoring with interactive doughnut charts
- Patient intake management with status tracking
- Inventory management with stock alerts
- Billing record tracking (Pending/Paid status)
- Training program progress monitoring
- Operations task management
- Mobile-responsive design (Mobile, Tablet, Desktop)
- Advanced filtering (Search, Module, Status)
- Action Tracker for quick task management

---

## 🖥️ System Requirements

### Backend Requirements:

- **PHP**: 8.1+
- **Laravel**: 10.x
- **MySQL/MariaDB**: 5.7+
- **Composer**: Latest version

### Frontend Requirements:

- **Node.js**: 16.x or higher
- **npm**: 8.x or higher
- **Modern Browser**: Chrome, Firefox, Safari, Edge (latest versions)

### Optional:

- **Git**: For version control
- **VS Code/IDE**: For development

---

## 🚀 Installation & Setup

### Step 1: Clone/Download Project

```bash
# If using git
git clone <repository-url>
cd hsl-labs-command-center

# Or extract the project folder
```

### Step 2: Install Backend Dependencies

```bash
composer install
```

### Step 3: Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Configure Database

Edit `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hsl_labs
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Database Setup

```bash
# Run migrations to create tables
php artisan migrate

# (Optional) Seed with sample data
php artisan db:seed
```

### Step 6: Install Frontend Dependencies

```bash
npm install
```

### Step 7: Build Frontend Assets

```bash
# Development build
npm run dev

# Production build
npm run build
```

### Step 8: Start Development Server

```bash
# In separate terminals:

# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server (for HMR)
npm run dev
```

**Access application:** `http://localhost:8000`

---

## 📁 Project Structure

```
hsl-labs-command-center/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── PatientsController.php
│   │       ├── InventoryController.php
│   │       ├── BillingController.php
│   │       ├── TrainingController.php
│   │       ├── DisclosuresController.php
│   │       ├── PackagingController.php
│   │       └── OperationsController.php
│   ├── Models/
│   │   ├── Patient.php
│   │   ├── InventoryItem.php
│   │   ├── BillingRecord.php
│   │   ├── TrainingItem.php
│   │   ├── Disclosure.php
│   │   ├── PackagingItem.php
│   │   └── OperationTask.php
│   └── View/
│       └── Components/
│           ├── TopNav.php
│           ├── KpiCard.php
│           ├── CenteredModal.php
├── database/
│   ├── migrations/
│   │   ├── *_create_patients_table.php
│   │   ├── *_create_inventory_items_table.php
│   │   ├── *_create_billing_records_table.php
│   │   └── ... (other migrations)
│   └── factories/
│       └── UserFactory.php
├── resources/
│   ├── css/
│   │   └── app.css (Tailwind CSS)
│   ├── js/
│   │   ├── app.js (Entry point)
│   │   └── dashboard.js (Dashboard logic)
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── dashboard/
│       │   └── index.blade.php
│       └── components/
│           └── (Blade components)
├── routes/
│   ├── web.php (Web routes)
│   └── api.php (API routes)
├── public/
│   └── assets/
│       └── icons/
├── composer.json
├── package.json
├── tailwind.config.js
├── vite.config.js
└── .env
```

---

## 📖 Usage Guide

### Accessing the Dashboard

1. **Start the application**

   ```bash
   php artisan serve
   npm run dev
   ```

2. **Open in browser**
   ```
   http://localhost:8000
   ```

### Main Dashboard Features

#### 1. **Top Navigation Bar**

- HSL Labs branding and header information
- Mobile menu toggle (hamburger icon)
- Responsive header for all device sizes

#### 2. **Sidebar Navigation**

- **Desktop**: Always visible on left (260px width)
- **Mobile**: Collapsible hamburger menu
- Modules: Dashboard, Patient Intake, Disclosures, Inventory, Packaging, Billing, Training, Operations

#### 3. **KPI Cards Section**

- **4 Interactive Cards**: Patients, Inventory, Billing, Training
- Click any card to view detailed overview chart
- Shows status breakdown in doughnut charts
- Responsive: 1 column (mobile) → 2 columns (tablet) → 4 columns (desktop)

#### 4. **Desktop Filters (MD breakpoint and above)**

- **Search Box**: Filter by name/text across all modules
- **Module Dropdown**: Filter by specific module or "All Modules"
- **Status Dropdown**: Filter by status (Pending, Approved, Completed, Paid)

#### 5. **Mobile Filter Sheet (Below MD breakpoint)**

- Floating green search button (bottom-right)
- Slides up bottom sheet with same filters
- Close button (×) to dismiss

#### 6. **Overview Chart**

- Dynamic line chart showing selected module data
- Updates when clicking KPI cards
- Responsive height: 64px (mobile) → 72px (tablet) → 80px (desktop)

#### 7. **Action Tracker**

- Table showing pending items per module
- Quick action buttons: "Approve" and "Mark done"
- Instantly updates KPI cards and charts

### Managing Data

#### Adding New Records

1. **Patient Intake**

   - Click "Patient Intake" in sidebar
   - Enter patient name
   - Click "Add"
   - Status auto-set to "pending"

2. **Inventory Items**

   - Click "Inventory" in sidebar
   - Enter item name
   - Click "Add"
   - Stock auto-set to 20 units

3. **Billing Records**

   - Click "Billing" in sidebar
   - Enter amount (numeric)
   - Click "Add"
   - Status auto-set to "pending"

4. **Training Items**

   - Click "Training" in sidebar
   - Enter training title
   - Click "Add"
   - Completion auto-set to false

5. **Other Modules**
   - Similar pattern for Disclosures, Packaging, Operations

#### Updating Records (via Action Tracker)

1. **Approve Action**

   - Changes status: pending → approved

2. **Mark Done Action**
   - Patients: Changes status to "completed"
   - Billing: Changes status to "paid"
   - Training: Sets completed to "true"
   - Inventory/Operations: Updates display

### Filtering Data

**Desktop Users:**

- Type in search box for real-time filtering
- Select module from dropdown
- Select status from dropdown
- Filters sync across desktop and mobile

**Mobile Users:**

- Click green 🔍 button to open filter sheet
- Same filter options as desktop
- Filters sync automatically

---

## 🔌 API Endpoints

### Base URL: `http://localhost:8000/api`

#### Patients

```
GET    /patients              (List all patients)
POST   /patients              (Create patient)
PATCH  /patients/{patient}    (Update patient)
```

**Request Body (Create):**

```json
{
  "name": "John Doe"
}
```

**Response:**

```json
{
  "id": 1,
  "name": "John Doe",
  "status": "pending",
  "created_at": "2025-12-29T00:00:00Z",
  "updated_at": "2025-12-29T00:00:00Z"
}
```

#### Inventory

```
GET    /inventory             (List all items)
POST   /inventory             (Create item)
PATCH  /inventory/{item}      (Update item)
```

**Request Body (Create):**

```json
{
  "item": "Gloves Box"
}
```

#### Billing

```
GET    /billing               (List all records)
POST   /billing               (Create record)
PATCH  /billing/{record}      (Update record)
```

**Request Body (Create):**

```json
{
  "amount": 5000.0
}
```

#### Training

```
GET    /training              (List all items)
POST   /training              (Create item)
PATCH  /training/{item}       (Update item)
```

**Request Body (Create):**

```json
{
  "title": "Safety Training"
}
```

#### Disclosures

```
GET    /disclosures           (List all)
POST   /disclosures           (Create)
```

#### Packaging

```
GET    /packaging             (List all)
POST   /packaging             (Create)
```

#### Operations

```
GET    /operations            (List all)
POST   /operations            (Create)
```

---

## ✨ Features

### 1. **Real-Time Data Visualization**

- Chart.js integration for interactive charts
- Doughnut charts for KPI cards
- Line charts for overview analytics
- Auto-update on data changes

### 2. **Responsive Design**

- Mobile-first approach
- Tailwind CSS utility classes
- Breakpoints: SM (640px), MD (768px), LG (1024px)
- Perfect on phones, tablets, and desktops

### 3. **State Management**

- JavaScript state object for data consistency
- Real-time filter syncing between desktop/mobile
- Instant UI updates on action completion

### 4. **Accessibility**

- Semantic HTML structure
- ARIA attributes for screen readers
- Keyboard navigation support
- High color contrast (WCAG AA)

### 5. **Performance**

- Efficient DOM manipulation
- Lazy chart initialization
- Optimized event listeners
- CSS animations for smooth transitions

### 6. **User Experience**

- Intuitive modal dialogs for data entry
- Clear visual feedback on actions
- Floating action button for mobile filters
- Collapsible sidebar on mobile

---

## 🛠️ Troubleshooting

### Issue: Charts Not Rendering

**Solution:**

```bash
# Clear cache and rebuild
php artisan cache:clear
npm run build
```

### Issue: Database Connection Error

**Solution:**

```bash
# Check .env file settings
# Verify MySQL is running
# Test connection: php artisan migrate
```

### Issue: Port 8000 Already in Use

**Solution:**

```bash
php artisan serve --port=8001
```

### Issue: npm node_modules Issues

**Solution:**

```bash
rm -rf node_modules package-lock.json
npm install
npm run build
```

### Issue: Migrations Not Running

**Solution:**

```bash
php artisan migrate:refresh
php artisan migrate
```

### Issue: Mobile Charts Oversized

**Solution:**

```bash
# Already fixed in latest code
# Ensure you have latest dashboard.js with:
# - responsive: true
# - maintainAspectRatio: false
# - Multiple resize timeouts
```

### Issue: CORS Errors (if using separate frontend)

**Solution:**
Add to `config/cors.php`:

```php
'allowed_origins' => ['*'],
```

---

## 📝 Development Workflow

### Making Changes

1. **Update Model**

   ```bash
   php artisan make:model YourModel -m
   ```

2. **Create Migration**

   ```bash
   php artisan make:migration create_your_table
   ```

3. **Run Migration**

   ```bash
   php artisan migrate
   ```

4. **Create Controller**

   ```bash
   php artisan make:controller YourController
   ```

5. **Add Route** (routes/api.php or routes/web.php)

6. **Build Frontend**
   ```bash
   npm run build
   ```

### Testing the API

Use **Postman** or **curl**:

```bash
# Get all patients
curl http://localhost:8000/api/patients

# Create patient
curl -X POST http://localhost:8000/api/patients \
  -H "Content-Type: application/json" \
  -d '{"name":"John Doe"}'
```

---

## 📚 Technology Stack

| Layer               | Technology                 |
| ------------------- | -------------------------- |
| **Backend**         | Laravel 10.x               |
| **Frontend**        | Blade Templates, Alpine.js |
| **Styling**         | Tailwind CSS 3.x           |
| **Charts**          | Chart.js                   |
| **Build Tool**      | Vite                       |
| **Database**        | MySQL 8.0+                 |
| **Package Manager** | Composer, npm              |

---

## 📞 Support & Documentation

- **Laravel Docs**: https://laravel.com/docs
- **Tailwind CSS**: https://tailwindcss.com/docs
- **Chart.js**: https://www.chartjs.org/docs/latest/
- **Blade Templates**: https://laravel.com/docs/blade

---

## ✅ Checklist Before Deployment

- [ ] Environment variables configured (.env)
- [ ] Database migrations completed
- [ ] Frontend assets built (`npm run build`)
- [ ] Composer dependencies installed
- [ ] API endpoints tested
- [ ] Mobile responsiveness verified
- [ ] Performance optimized
- [ ] Error logging configured
- [ ] Backup strategy in place
- [ ] Security headers configured

---

## 📌 Version History

- **v1.0** (Dec 29, 2025): Initial release with core features
  - Patient intake management
  - Inventory tracking
  - Billing records
  - Training progress
  - Operations management
  - Mobile-responsive dashboard

---

**Last Updated:** December 29, 2025
**Maintained by:** HSL Labs Development Team
