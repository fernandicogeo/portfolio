# Fernandico Geovardo — Portfolio

Personal portfolio website built with **Laravel 10**, showcasing professional background, technical skills, featured projects with interactive multi-screenshot modals, and downloadable/previewable ATS CV.

- **Repository:** https://github.com/fernandicogeo/portfolio
- **Live Website (GitHub Pages `/docs`):** https://fernandicogeo.github.io/portfolio/
- **LinkedIn:** https://www.linkedin.com/in/fernandicogeo
- **GitHub:** https://github.com/fernandicogeo
- **Instagram:** https://www.instagram.com/fernandicogeo_

## Features
- **Hero Section:** Introduction, role at PT Propan Raya ICC, experience summary, quick actions (`View Projects`, `Download CV`, `Preview CV`), and social links.
- **About Me:** Brief profile, Education (`S. Kom., Sriwijaya University`), Work Experience timeline, and Career Interests.
- **Technical Skills:** Programming languages (`PHP`, `JavaScript`, `Kotlin`, `C++`, `SQL`), frameworks (`Laravel`, `CodeIgniter`, `PHPRunner`, `.NET`, `ReactJS`), databases (`MySQL`, `SQL Server`), API & integration skills, soft skills, and achievements.
- **Featured Projects:** Clickable project cards opening a detail modal with a multi-screenshot carousel/slider.
- **Contact:** Direct email, LinkedIn, GitHub, Instagram, and WhatsApp/Phone contact actions.

## Local Setup (Laragon / PHP 8.1+)
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Customization
- Update portfolio content in `config/portfolio.php`.
- Replace `public/files/CV ATS - FERNANDICO GEOVARDO.pdf` with your latest CV PDF.
- Replace `public/files/FOTO - FERNANDICO GEOVARDO.png` with your portrait photo.
- Add project screenshots into `public/images/projects/`.
