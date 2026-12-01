# GM Hospitals Website — Modular PHP Microservices + HTML, CSS & JavaScript

Modern full-stack multi-specialty hospital website for **GM Hospitals (Nagarabhavi & Basaveshwaranagar, Bengaluru)** migrated to a **modular PHP 8.2 microservices backend** and **vanilla HTML, CSS & JavaScript frontend**, connected directly to **`GM_HMS` MySQL databases** (`hmsci` and `hmsc_basaveshwranagara`) with persistent local continuity fallback when MySQL is offline.

## Microservices Architecture

- **`api/index.php` & `framework/Gateway/ApiGateway.php`** — Central API Gateway routing `/api/*` requests across 5 decoupled domain microservices via either **distributed HTTP (`cURL`)** or **isolated In-Process kernel dispatch** (zero-config on XAMPP Apache).
- **`services/CatalogService/` (Port `8001`)** — Institutional metadata, dual-campus branch profiles, Centres of Excellence, 16 Clinical Specialties (merged with live `departments`), Symptom Navigator, Facilities, Golden Hour Protocols, and FAQs.
- **`services/DoctorService/` (Port `8002`)** — Specialist consultant roster, `GM_HMS` doctor photo resolver (`/hms-assets/*`), live OPD availability status, and real-time 30-minute slot scheduling engine.
- **`services/AppointmentService/` (Port `8003`)** — Family profile lookup by mobile (`patient` table, up to 5 members), real-time OPD booking (`PID` / `APT` IDs & token assignment), and live OPD Queue Token Tracker (with cross-service doctor verification via `DoctorService`).
- **`services/DiagnosticsService/` (Port `8004`)** — 24*7 Pathology Lab (`lab_services`), Radiology Imaging (`radiology_services`), and Live Ward/ICU Bed Availability Telemetry (`hospital_beds`).
- **`services/InquiryService/` (Port `8005`)** — Patient Relations Desk callback & inquiry intake (`website_inquiries`).
- **`frontend/` + `assets/`** — Server-rendered HTML views (`frontend/pages/*`) hydrated with modular vanilla ES6+ JavaScript (`assets/js/*`), Lucide-compatible inline SVG icons (`shared/Icons/SvgIcon.php` & `assets/js/icons.js`), and the `#ffffff` / `#1ba6b1` architectural CSS design system (`assets/css/*`).

## Running the Application

### Option 1: XAMPP Apache (Zero-Config Single Entry)
Ensure Apache (and optionally MySQL) are running in XAMPP, then open:
- `http://localhost/gm_website/`

### Option 2: Distributed Multi-Process PHP Microservices Cluster (`http` Transport)
Launch all 5 independent PHP microservices on ports `8001`–`8005` plus the API Gateway & Web Host on port `8000`:

```powershell
# Start distributed microservices cluster
powershell -ExecutionPolicy Bypass -File .\bin\start-microservices.ps1

# Open Web App & Gateway
# http://127.0.0.1:8000/
# Inspect live service topology: http://127.0.0.1:8000/api/microservices/status

# Stop all microservice processes
powershell -ExecutionPolicy Bypass -File .\bin\stop-microservices.ps1
```

## Verification Suite

```powershell
php .\bin\verify-architecture.php
```
