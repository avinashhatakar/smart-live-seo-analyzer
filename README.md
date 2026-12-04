# 🚀 Smart Live SEO Analyzer V3.5



**GitHub Pages Edition | AI-powered Website Audit Platform**

[![Live Website](https://img.shields.io/badge/Live-Website-brightgreen)](https://avinashhatakar.github.io/smart-live-seo-analyzer/)
[![Source Code](https://img.shields.io/badge/GitHub-Source-black)](https://github.com/avinashhatakar/smart-live-seo-analyzer)
[![Downloads](https://img.shields.io/badge/Download-Releases-blue)](https://github.com/avinashhatakar/smart-live-seo-analyzer/releases)
![Version](https://img.shields.io/badge/Version-3.5-blue)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-purple)
![Status](https://img.shields.io/badge/Status-Development-orange)

## 🌐 Live Website

[![Launch Live Website](https://img.shields.io/badge/Launch-Live%20Website-brightgreen)](https://avinashhatakar.github.io/smart-live-seo-analyzer/Smart-Live-SEO-Analyzer-V3.5/frontend/)

[🚀 Open Smart Live SEO Analyzer V3.5](https://avinashhatakar.github.io/smart-live-seo-analyzer/Smart-Live-SEO-Analyzer-V3.5/frontend/)
- [Download ZIP from Releases](https://github.com/avinashhatakar/smart-live-seo-analyzer/releases)
- [Download Repository Source](https://github.com/avinashhatakar/smart-live-seo-analyzer/archive/refs/heads/main.zip)

The Pages URL is the intended frontend address; deployment has not been independently verified. A separately deployed PHP backend is required for live audits. The repository ZIP contains only the files committed to the main branch; publish the complete frontend/backend package as a release asset separately.

## 📖 About

Smart Live SEO Analyzer is a responsive website auditing platform with live SEO checks, image inspection, audit analytics and AI-assisted recommendations. V3.5 separates the static GitHub Pages frontend from the PHP/MySQL backend.

## ✨ Features

- Multi-page SEO audits, metadata, headings, canonical URLs and security header checks.
- Live progress using sequential authenticated HTTP requests.
- SEO gauges, audit charts and detailed findings.
- Image gallery, unique URL counts, repeated occurrences, ALT checks, dimensions, file sizes, pagination and category filters.
- Restricted SVG-to-PNG conversion with optional Python/Cairo dependencies.
- Image rate limiting, HTTP 429 handling and queue pause/resume.
- AI SEO Studio with configurable compatible local or online AI endpoints.
- JSON, CSV and print/save as PDF reports.
- Responsive mobile, tablet, desktop, 2K and 4K layouts, dark/light themes and offline PWA shell.
- Public access without login or manually entered access key.
- Separate Playwright and Lighthouse CLI workers; device layout previews are not remote screenshots.

## 🏗️ Architecture

GitHub Pages (HTML/CSS/JavaScript) → HTTPS API (PHP) → MySQL

Cross-origin requests use an explicit CORS allowlist and anonymous signed session tokens. Tokens expire after two hours and remain in browser memory; refreshing requires a new scan. CORS alone does not prevent abuse.

## 📁 Complete release structure

```text
frontend/   Static GitHub Pages files
backend/    PHP API, database schema, workers and tests
README.md
DEPLOYMENT.md
MIGRATION.md
TESTING.txt
```

## ⚙️ Deployment

1. Upload the contents of `frontend/` to the repository root. Enable Settings → Pages → main → / (root).
2. Deploy `backend/` on separate HTTPS PHP 8.2+ hosting with cURL, DOM and PDO MySQL enabled.
3. Create a MySQL database and import the schema (on cPanel omit CREATE DATABASE and USE statements).
4. Configure private server settings: `SEO_DSN`, `SEO_DB_USER`, `SEO_DB_PASSWORD`, `SEO_SESSION_SECRET`, `SEO_FRONTEND_ORIGINS` and `SEO_BACKEND_ORIGIN`.
5. Set `SEO_FRONTEND_ORIGINS` to `https://avinashhatakar.github.io` (without the repository path).
6. Edit `frontend/assets/backend-config.js` to point `window.SEO_API_BASE` to your actual HTTPS backend URL, including a trailing slash.
7. Commit the frontend changes and test the session endpoint, live scan, gallery, AI, exports and rate limits.

For XAMPP, deploy the backend folder in htdocs, configure the database and secret, and use the matching localhost origin. See DEPLOYMENT.md and MIGRATION.md in the full release for details.

## 🔒 Security

Keep database credentials, API keys and signing secrets server-side. Disable SMARTSEO_LOCAL_DEV on public hosting. Retain SSRF protections and rate limits. Configure administrator authentication separately. Do not expose the CLI browser worker to unrestricted public requests. Complete production security verification before public backend deployment.

## 🧪 Testing & Limitations

The supplied V3.5 testing report records 80 successful checks across syntax, unit, HTTP and browser fixture tests. Actual GitHub Pages deployment, live MySQL, external scanning, AI integration and cross-origin browser integration remain unverified. Persistent image caching and production security verification are pending. SVG support is restricted; Playwright and Lighthouse remain separate CLI workers.

## 👨‍💻 Developer

[Avinash Hatakar](https://github.com/avinashhatakar)

⭐ Star the repository if you find the project useful.

**Analyze. Optimize. Improve.**
