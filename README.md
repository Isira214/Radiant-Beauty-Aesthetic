# Radiant Beauty Aesthetic Website

A modern, fully-responsive aesthetic clinic website built with HTML, CSS, JavaScript, PHP, and MySQL.

## 🌟 Features

- **Modern Design**: Beautiful UI with gold and dark theme
- **Fully Responsive**: Works perfectly on all devices
- **Appointment Booking System**: Online appointment scheduling with database storage
- **Contact Form**: Functional contact form with email notifications
- **Newsletter Subscription**: Email subscription with welcome emails
- **Service Management**: Dynamic services display from database
- **Team Section**: Display doctors and staff members
- **Blog/News Section**: Share beauty tips and updates
- **Gallery**: Showcase your work with lightbox effect
- **Admin Dashboard Ready**: Database structure for admin panel
- **SEO Optimized**: Clean code and semantic HTML
- **Fast Loading**: Optimized assets and lazy loading

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Modern web browser

## 🚀 Installation

### Step 1: Setup Files

1. Download all files and extract to your web server directory
2. Organize files in this structure:

```
radiant-beauty/
├── index.html
├── about.html
├── services.html
├── team.html
├── pricing.html
├── news.html
├── contact.html
├── css/
│   └── style.css
├── js/
│   └── script.js
├── php/
│   ├── config.php
│   ├── process_appointment.php
│   ├── process_contact.php
│   └── process_newsletter.php
├── uploads/
└── README.md
```

### Step 2: Database Setup

1. Open phpMyAdmin or your MySQL client
2. Create a new database named `radiant_beauty`
3. Import the `database.sql` file
4. Verify all tables are created successfully

### Step 3: Configuration

1. Open `php/config.php`
2. Update database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'radiant_beauty');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

3. Update site URL:

```php
define('SITE_URL', 'http://yourdomain.com');
```

4. Update email configuration for contact forms:

```php
define('SITE_EMAIL', 'info@yourdomain.com');
define('ADMIN_EMAIL', 'admin@yourdomain.com');
```

### Step 4: Update HTML Forms

Update form action attributes in HTML files to point to PHP handlers:

**In index.html (consultation form):**
```html
<form id="consultationForm" action="php/process_appointment.php" method="POST">
```

**In contact.html:**
```html
<form action="php/process_contact.php" method="POST">
```

**Newsletter forms (in footer):**
```html
<form action="php/process_newsletter.php" method="POST">
```

### Step 5: Permissions

Set proper file permissions:

```bash
chmod 755 php/
chmod 644 php/*.php
chmod 755 uploads/
chmod 777 uploads/  # For file uploads
```

## 📧 Email Configuration

For production, install PHPMailer for reliable email sending:

```bash
composer require phpmailer/phpmailer
```

Then update the email functions in PHP files to use PHPMailer instead of native mail().

## 🎨 Customization

### Colors

Update colors in `css/style.css`:

```css
:root {
    --primary-color: #d4a574;      /* Gold */
    --secondary-color: #8b6f47;    /* Dark Gold */
    --dark-bg: #1a1a1a;            /* Dark Background */
    --light-bg: #f8f5f2;           /* Light Background */
}
```

### Images

Replace placeholder images in:
- Hero section background
- Team member photos
- Gallery images
- Blog post images

### Content

Update text content in HTML files:
- Company information
- Services descriptions
- Team member details
- Contact information

## 🔒 Security Recommendations

1. **Never commit sensitive credentials** to version control
2. **Use environment variables** for sensitive configuration
3. **Implement CSRF protection** for forms
4. **Add rate limiting** for form submissions
5. **Use prepared statements** (already implemented) for database queries
6. **Enable HTTPS** in production
7. **Regular backups** of database
8. **Keep software updated** (PHP, MySQL, libraries)

## 📱 Additional Pages to Create

Based on the navigation, you should create these pages:

1. **about.html** - About us page with company history
2. **services.html** - Detailed services listing
3. **team.html** - Full team directory
4. **pricing.html** - Pricing tables
5. **news.html** - Blog/news listing page
6. **contact.html** - Contact page with form and map

## 🛠️ Testing

Test all features:

- ✅ Appointment booking
- ✅ Contact form submission
- ✅ Newsletter subscription
- ✅ Responsive design on mobile
- ✅ Form validation
- ✅ Email notifications
- ✅ Database connections
- ✅ Navigation links

## 📊 Database Tables

The database includes these main tables:

- `appointments` - Store appointment bookings
- `consultations` - Store consultation requests
- `newsletter_subscribers` - Email subscribers
- `contact_messages` - Contact form submissions
- `services` - Service listings
- `staff` - Team members
- `blog_posts` - News/blog articles
- `testimonials` - Client reviews
- `gallery_images` - Photo gallery
- `admin_users` - Admin access

## 🎯 Future Enhancements

Consider adding:

1. **Admin Dashboard** - Manage appointments and content
2. **Payment Integration** - Online payments for services
3. **Client Portal** - User accounts for appointment history
4. **SMS Notifications** - Appointment reminders
5. **Live Chat** - Real-time customer support
6. **Before/After Gallery** - Treatment results showcase
7. **Review System** - Collect and display client reviews
8. **Multi-language Support** - Reach more customers
9. **Blog Comments** - Engage with readers
10. **Social Media Integration** - Auto-post to social platforms

## 📞 Support

For issues or questions:
- Email: support@radiantbeauty.com
- Documentation: Check inline code comments
- Database: Review SQL file for schema details

## 📄 License

This project is proprietary. All rights reserved.

## 🙏 Credits

- Bootstrap 5.3
- Font Awesome 6.4
- Google Fonts (Poppins)

---

**Version:** 1.0.0  
**Last Updated:** December 2024  
**Author:** Radiant Beauty Development Team