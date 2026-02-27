# Cookie Auto Electrical Performance Shop Website

A complete, modern, production-ready website for **Cookie Auto Electrical Performance Shop**, owned and operated by **Kelvin Garcia**.

## Business Information
- **Owner:** Kelvin Garcia
- **Phone:** 372-9515
- **Industry:** Auto Electrical Diagnostics & Performance Installations

## Key Features
- **Mobile-First Design:** Fully responsive and optimized for touch devices.
- **Conversion Focused:** Prominent click-to-call buttons and floating WhatsApp integration.
- **Lead Generation:** Dedicated forms for "Installation / Quote Requests" and "Performance Consultations".
- **Performance Oriented:** Fast loading times, minimal heavy JavaScript, and lazy-loaded images.
- **SEO Optimized:** Local SEO keywords, meta tags, schema markup, sitemap.xml, and robots.txt included.
- **Modern UI:** Dark theme (charcoal) with electric red accents for a professional, aggressive automotive feel.

## Project Structure
```text
/
├── index.html                  # Home Page
├── services.html               # Standard Auto Electrical Services
├── performance-services.html   # Performance & High-Power Upgrades
├── gallery.html                # Recent Builds & Project Gallery
├── about.html                  # About Kelvin Garcia & FAQ
├── contact.html                # Contact Information & Lead Forms
├── contact.php                 # Backend Form Handler (PHP Example)
├── sitemap.xml                 # SEO Sitemap
├── robots.txt                  # Search Engine Instructions
├── assets/
│   ├── css/
│   │   └── style.css           # Main Stylesheet (Modular & Responsive)
│   ├── js/
│   │   └── main.js             # Core Functionality (Tabs, Menus, Lazy Load)
│   └── img/                    # Optimized Project Images (Placeholders)
└── .htaccess                   # Basic Security & Performance Config
```

## Setup & Deployment Instructions

### 1. Local Development
1. Clone or download this repository.
2. Open `index.html` in any modern web browser to preview.
3. For form functionality testing, use a local PHP environment like XAMPP or MAMP.

### 2. Customization
- **Images:** Replace the placeholder images in `assets/img/` with actual project photos of your work.
- **Email:** Update the `$to_email` variable in `contact.php` to your professional business email.
- **Map:** Update the Google Maps `iframe` in `contact.html` with your actual business location.

### 3. Production Deployment
1. **Hosting:** Upload all files to your web server (compatible with any Linux/Apache hosting).
2. **HTTPS:** Ensure an SSL certificate is active for secure form submissions.
3. **SEO:** Submit `sitemap.xml` to Google Search Console to speed up indexing.

## Technical Details
- **Frontend:** HTML5, CSS3 (Flexbox/Grid), Vanilla JavaScript.
- **Icons:** FontAwesome 6.4.0.
- **Backend:** Lightweight PHP for email notifications.
- **SEO:** JSON-LD LocalBusiness Schema markup.

---
**Developed with focus on performance, conversion, and professional craftsmanship.**
