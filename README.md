# 🚀 Smart Live SEO Analyzer

**V3.4 – Stable Image Engine | Ultimate AI SEO Platform**

![Version](https://img.shields.io/badge/Version-3.4.0-blue)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-purple)
![MySQL](https://img.shields.io/badge/Database-MySQL-orange)
![Platform](https://img.shields.io/badge/Platform-Web-green)
![Status](https://img.shields.io/badge/Status-Development-yellow)
![Responsive](https://img.shields.io/badge/UI-Fully%20Responsive-blue)

## 📖 About

Smart Live SEO Analyzer is an AI-powered website auditing and SEO analysis platform designed for developers, SEO professionals, digital marketing agencies and website owners.

The platform combines live website auditing, technical SEO analysis, image inspection, interactive analytics and AI-assisted recommendations in a modern responsive dashboard.

## ✨ Key Features

### 🔍 Website SEO Analyzer

- Basic SEO analysis
- Advanced SEO analysis
- Live website scanning
- Multi-page website auditing
- SEO health score
- Meta title and description analysis
- Heading structure analysis
- Canonical URL inspection
- Open Graph analysis
- HTTP and HTTPS checks
- Security header inspection
- Website response time analysis

### 🖼️ Ultimate Image Analyzer

- Automatic image discovery
- Real image thumbnails
- Full-screen image viewer
- Image gallery and list view
- Unique image URL detection
- Repeated image occurrence counting
- Missing and empty ALT detection
- Image dimensions and file sizes
- Image format identification
- SVG-to-PNG conversion
- Tracking pixel filtering
- Image pagination
- Image category filters
- Automatic image loading
- Failed image retry
- Image download progress

### 📊 Live Analytics

- SEO score gauges
- Interactive charts
- Audit progress indicators
- SEO check results
- Image statistics
- Website health dashboard
- Detailed audit findings

### 🤖 AI SEO Studio

- AI-assisted SEO recommendations
- SEO question and answer interface
- Website audit interpretation
- Online AI provider configuration
- Local AI integration through compatible endpoints
- Evidence-based recommendations

AI features require a configured compatible AI provider.

### 📱 Responsive Interface

Designed for:

- Mobile phones
- Tablets
- Laptops
- Desktop computers
- 2K displays
- 4K displays

Includes collapsible sidebar, premium dashboard, dark mode, light mode and system theme.

### 📄 Reports

- JSON export
- CSV export
- Print and Save as PDF
- Saved audit report support

### 🛡️ Security

- SSRF protection
- Public URL validation
- Private IP restrictions
- Secure image fetching
- Image size restrictions
- SVG content validation
- SQL prepared statements
- Image request rate limiting
- Separate development and public limits

## 🆕 What's New in V3.4

- Fixed hardcoded image request limit.
- Added configurable hourly image limits.
- Added localhost development mode.
- Added HTTP 429 handling.
- Added Retry-After support.
- Automatic image queue pause and resume.
- Improved rate-limit error handling.
- Preserved existing SVG security checks.
- Improved image loading stability.

| Configuration | Default limit |
|---|---:|
| Local development | 2,000 requests/hour |
| Public access | 200 requests/hour |

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| HTML5 | Frontend structure |
| CSS3 | Responsive dashboard |
| JavaScript | Interactive interface |
| PHP | Backend processing |
| MySQL | Database |
| Python | SVG conversion |
| CairoSVG | SVG rasterization |
| MSYS2 | Windows Cairo runtime |
| Playwright | Optional browser testing worker |
| Lighthouse | Optional performance auditing worker |
| Apache | Web server |

## 💻 System Requirements

- Windows or compatible Linux environment
- PHP 8.2 or newer
- MySQL or compatible MariaDB
- Apache web server
- PHP cURL, DOM and PDO MySQL extensions
- Python for SVG conversion
- Cairo runtime
- Node.js for optional browser workers
- Internet connection for live website audits

## ⚙️ Installation

### 1. Download the project

Download the latest ZIP from the repository's Releases section or clone the repository.

### 2. Extract the project

For XAMPP, extract the project into:

`C:\xampp\htdocs\Smart-Live-SEO-Analyzer-V3.4`

### 3. Start XAMPP

Start Apache and MySQL from the XAMPP Control Panel.

### 4. Configure the database

- Create a MySQL database.
- Import the supplied database schema for a new installation.
- Update the database settings in `config.php`.
- For existing installations, follow the migration documentation.

### 5. Install SVG dependencies

Run:

`python -m pip install cairosvg defusedxml pillow`

Windows users also need the Cairo native runtime.

### 6. Configure Apache

Add the following settings to Apache's `httpd.conf`, adjusting paths for your installation:

`SetEnv SMARTSEO_SVG_PYTHON "C:/Python314/python.exe"`

`SetEnv CAIROCFFI_DLL_DIRECTORIES "C:/msys64/ucrt64/bin"`

For private localhost development only:

`SetEnv SMARTSEO_LOCAL_DEV "1"`

Restart Apache after saving the configuration.

### 7. Open the application

http://localhost/Smart-Live-SEO-Analyzer-V3.4/

## 🧪 Testing

The V3.4 build testing report records 43 passed automated checks.

| Test category | Passed |
|---|---:|
| PHP syntax validation | 14 |
| Core and security tests | 7 |
| Image metadata tests | 7 |
| Rate-limit tests | 7 |
| JavaScript syntax tests | 2 |
| Queue timer test | 1 |
| SVG conversion and security tests | 5 |
| **Total** | **43** |

Refer to `TESTING.txt` for detailed testing information.

## 🚧 Known Limitations

- Persistent server-side image caching is pending.
- Cross-scan image download deduplication is pending.
- Advanced browser worker dashboard integration is incomplete.
- Some complex SVG files may be rejected for security reasons.
- Live MySQL integration testing remains pending.
- Full browser queue integration testing remains pending.
- Production security and load testing are required.
- Standalone SVG conversion without Cairo is planned.

This version is intended for development and local testing.

## 🗺️ Development Roadmap

### V3.5 – Advanced Image Intelligence

- Persistent image caching
- Image optimization recommendations
- Spacer image filtering
- Advanced image format support
- Image dependency diagnostics

### V4.0 – Ultimate AI SEO Platform

- Integrated Playwright browser auditing
- Lighthouse dashboard integration
- Real device-specific screenshots
- Advanced technical SEO
- Competitor analysis
- Keyword research
- Google Search Console integration
- Google Analytics integration
- Scheduled website audits
- Advanced AI recommendations
- Professional administration panel

Roadmap features are planned, not currently guaranteed to be available.

## 🌐 Deployment

The application is designed for PHP-compatible environments such as:

- XAMPP
- Apache
- cPanel hosting with supported dependencies
- VPS hosting
- Dedicated servers

GitHub Pages does not support the PHP and MySQL backend.

Production deployment requires additional security verification. Never enable local development mode on public hosting.

## 🔒 Responsible Usage

Use this software responsibly. Respect website access restrictions, robots policies, rate limits and applicable laws.

Do not upload database credentials, API keys or private configuration values to public repositories.

## 🤝 Contributing

Contributions, bug reports, security improvements and feature suggestions are welcome.

## 👨‍💻 Developer

**Avinash Hatakar**

GitHub: https://github.com/avinashhatakar

## ⭐ Support

If you find this project useful, consider starring the repository.

---

**Smart Live SEO Analyzer – Analyze. Optimize. Improve.**

Built with PHP, MySQL, JavaScript and AI-assisted development.
