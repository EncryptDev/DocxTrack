# 📚 DocTrack - Document Version Tracking System

<div align="center">

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)
![Livewire](https://img.shields.io/badge/Livewire-3.x-pink.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-purple.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)

**A powerful, enterprise-grade document version control system built with Laravel & Livewire**

[Features](#-features) • [Installation](#-quick-start) • [Demo](#-demo-credentials) • [Documentation](#-documentation)

</div>

---

## 🌟 Overview

**DocTrack** is a sophisticated document management system that brings **Git-like version control** to your business documents. Never lose track of document changes, maintain complete audit trails, and collaborate seamlessly with role-based access control.

### 💡 Why DocTrack?

- 🔄 **Complete Version History** - Every change is tracked, nothing is lost
- 👥 **Role-Based Access** - Granular control over who can do what
- 📊 **Comprehensive Audit Logs** - Know exactly who did what, when
- 🚀 **Lightning Fast** - Built with modern technologies for optimal performance
- 🎨 **Beautiful UI** - Clean, intuitive interface that users love
- 🔒 **Enterprise Security** - Industry-standard security practices

---

## ✨ Features

### 🎭 Three Powerful User Roles

<table>
<tr>
<td width="33%" valign="top">

#### 👑 Administrator
- 📋 **Full System Control**
- 👤 User Management (CRUD)
- 🔐 Password Reset
- 📊 Complete Audit Access
- ⚙️ System Configuration
- 🔓 Activate/Deactivate Users

</td>
<td width="33%" valign="top">

#### 📤 Operator
- 📤 **Upload Documents**
- 🔄 Create New Versions
- 📝 Add Revision Notes
- 👁️ View Own Documents
- 🏷️ Tag & Categorize
- 📊 Track Upload History

</td>
<td width="33%" valign="top">

#### 👀 Viewer
- 👁️ **View All Documents**
- 📥 Download Any Version
- 🔍 Advanced Filtering
- 📅 Date Range Search
- 🏷️ Filter by Tags
- 📊 Access Full History

</td>
</tr>
</table>

### 🎯 Core Capabilities

#### 📂 Document Management
```
✓ Multi-format Support (PDF, DOCX, JPG, PNG)
✓ Rich Metadata (Title, Description, Tags, Type)
✓ Automatic Version Numbering
✓ Smart File Organization
✓ 10MB File Size Limit
✓ Secure Storage Layer
```

#### 🔄 Version Control
```
✓ Automatic Version Tracking
✓ Complete Revision History
✓ Detailed Change Logs
✓ Timestamp Every Change
✓ User Attribution
✓ Rollback Capability
```

#### 🔍 Search & Filter
```
✓ Real-time Search
✓ Filter by Operator
✓ Filter by Document Type
✓ Date Range Filtering
✓ Tag-based Search
✓ Sortable Columns
```

#### 📊 Audit & Compliance
```
✓ Every Action Logged
✓ IP Address Tracking
✓ User Agent Recording
✓ Timestamp Everything
✓ Filterable Audit Logs
✓ Export Capabilities
```

---

## 🚀 Quick Start

### Prerequisites

Before you begin, ensure you have:

- ✅ PHP 8.2 or higher
- ✅ Composer
- ✅ MySQL 8.0+
- ✅ Node.js & NPM
- ✅ Basic Laravel knowledge

### ⚡ Installation in 5 Minutes

#### Step 1️⃣: Create Project
```bash
composer create-project laravel/laravel document-tracking
cd document-tracking
```

#### Step 2️⃣: Install Livewire
```bash
composer require livewire/livewire
```

#### Step 3️⃣: Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit your `.env`:
```env
APP_NAME="DocTrack"
DB_DATABASE=document_tracking
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

#### Step 4️⃣: Setup Database
```bash
mysql -u root -p
CREATE DATABASE document_tracking;
exit;
```

#### Step 5️⃣: Install Authentication
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
```

#### Step 6️⃣: Add All Project Files

Copy all the files from the artifacts to your project:

**📁 Migrations** → `database/migrations/`
**📁 Models** → `app/Models/`
**📁 Services** → `app/Services/`
**📁 Livewire** → `app/Livewire/`
**📁 Controllers** → `app/Http/Controllers/`
**📁 Policies** → `app/Policies/`
**📁 Middleware** → `app/Http/Middleware/`
**📁 Views** → `resources/views/`
**📁 Seeders** → `database/seeders/`

#### Step 7️⃣: Configure Bootstrap

Add to `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

#### Step 8️⃣: Register Policy

In `app/Providers/AppServiceProvider.php`:
```php
use Illuminate\Support\Facades\Gate;
use App\Models\Document;
use App\Policies\DocumentPolicy;

public function boot(): void
{
    Gate::policy(Document::class, DocumentPolicy::class);
}
```

#### Step 9️⃣: Migrate & Seed
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

#### Step 🔟: Launch! 🎉
```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🎮 Demo Credentials

<table>
<tr>
<th>Role</th>
<th>Email</th>
<th>Password</th>
<th>Capabilities</th>
</tr>
<tr>
<td>👑 <strong>Admin</strong></td>
<td><code>admin@example.com</code></td>
<td><code>password</code></td>
<td>Everything!</td>
</tr>
<tr>
<td>📤 <strong>Operator 1</strong></td>
<td><code>operator1@example.com</code></td>
<td><code>password</code></td>
<td>Upload & Manage</td>
</tr>
<tr>
<td>📤 <strong>Operator 2</strong></td>
<td><code>operator2@example.com</code></td>
<td><code>password</code></td>
<td>Upload & Manage</td>
</tr>
<tr>
<td>👀 <strong>Viewer 1</strong></td>
<td><code>viewer1@example.com</code></td>
<td><code>password</code></td>
<td>View & Download</td>
</tr>
<tr>
<td>👀 <strong>Viewer 2</strong></td>
<td><code>viewer2@example.com</code></td>
<td><code>password</code></td>
<td>View & Download</td>
</tr>
</table>

---

## 🏗️ Architecture

### Database Schema

```
┌─────────────┐
│    Roles    │
└──────┬──────┘
       │
       │ 1:N
       ▼
┌─────────────┐      1:N     ┌──────────────┐      1:N      ┌────────────────────┐
│    Users    │─────────────▶│  Documents   │──────────────▶│ Document Revisions │
└─────────────┘              └──────────────┘               └────────────────────┘
       │
       │ 1:N
       ▼
┌─────────────┐
│ Audit Logs  │
└─────────────┘
```

### Tech Stack

| Layer | Technology | Purpose |
|-------|-----------|---------|
| **Backend** | Laravel 11 | PHP Framework |
| **Frontend** | Livewire 3 | Reactive Components |
| **Styling** | Tailwind CSS | Modern UI |
| **Database** | MySQL 8.0+ | Data Storage |
| **Auth** | Laravel Breeze | Authentication |
| **Storage** | Local Filesystem | File Management |

---

## 📖 Documentation

### 🎨 User Interface

#### Dashboard
![Dashboard Preview](https://via.placeholder.com/800x400/4F46E5/FFFFFF?text=Dashboard+Overview)

**Key Metrics at a Glance:**
- Total Documents
- Your Uploads (Operators)
- Active Users (Admins)
- Quick Actions

#### Document List
![Document List](https://via.placeholder.com/800x400/10B981/FFFFFF?text=Document+Management)

**Features:**
- 🔍 Real-time search
- 🎯 Multi-column filtering
- ⬆️⬇️ Sortable columns
- 📄 Paginated results

#### Version History
![Version History](https://via.placeholder.com/800x400/F59E0B/FFFFFF?text=Version+History)

**Track Everything:**
- Version numbers
- Upload timestamps
- Revision notes
- File metadata
- Download buttons

### 🔐 Security Features

```
✓ Role-Based Access Control (RBAC)
✓ Policy-Based Authorization
✓ CSRF Protection
✓ SQL Injection Prevention
✓ XSS Protection
✓ Password Hashing (Bcrypt)
✓ Secure File Storage
✓ Input Validation
✓ Session Management
```

### 📊 File Structure

```
document-tracking/
├── 📁 app/
│   ├── Http/
│   │   ├── Controllers/        # Route controllers
│   │   └── Middleware/         # Custom middleware
│   ├── Livewire/              # Reactive components
│   │   ├── Admin/             # Admin components
│   │   └── Documents/         # Document components
│   ├── Models/                # Eloquent models
│   ├── Policies/              # Authorization
│   └── Services/              # Business logic
├── 📁 database/
│   ├── migrations/            # Database schema
│   └── seeders/               # Test data
├── 📁 resources/
│   └── views/                 # Blade templates
│       ├── admin/
│       ├── documents/
│       ├── layouts/
│       └── livewire/
├── 📁 routes/
│   └── web.php               # Application routes
└── 📁 storage/
    └── app/
        └── documents/        # Uploaded files
```

---

## 🎯 Use Cases

### 📋 Perfect For:

✅ **Legal Firms** - Contract version management  
✅ **Healthcare** - Patient record tracking  
✅ **Finance** - Document compliance  
✅ **Education** - Assignment submissions  
✅ **Engineering** - Technical documentation  
✅ **HR Departments** - Employee document management  
✅ **Government** - Policy document control  
✅ **Consulting** - Client deliverable tracking  

---

## 🛠️ Advanced Configuration

### File Upload Limits

Edit `php.ini`:
```ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
```

### Storage Configuration

In `config/filesystems.php`:
```php
'disks' => [
    'documents' => [
        'driver' => 'local',
        'root' => storage_path('app/documents'),
        'visibility' => 'private',
    ],
],
```

### Queue Configuration

For better performance:
```bash
php artisan queue:work
```

---

## 🐛 Troubleshooting

### Common Issues & Solutions

<details>
<summary><strong>🔴 Storage link not working</strong></summary>

```bash
php artisan storage:link
# If still not working:
ln -s ../storage/app/public public/storage
```
</details>

<details>
<summary><strong>🔴 Permission denied errors</strong></summary>

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```
</details>

<details>
<summary><strong>🔴 Livewire not loading</strong></summary>

```bash
composer dump-autoload
php artisan optimize:clear
php artisan livewire:discover
```
</details>

<details>
<summary><strong>🔴 Migration errors</strong></summary>

```bash
php artisan migrate:fresh --seed
```
</details>

<details>
<summary><strong>🔴 Class not found</strong></summary>

```bash
composer dump-autoload
php artisan clear-compiled
php artisan optimize
```
</details>

---

## 🚀 Production Deployment

### Pre-Deployment Checklist

- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure proper database
- [ ] Set strong `APP_KEY`
- [ ] Configure mail settings
- [ ] Set up queue workers
- [ ] Configure cron jobs
- [ ] Set proper file permissions
- [ ] Enable HTTPS
- [ ] Configure backup strategy

### Optimization Commands

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### Recommended Server Configuration

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/document-tracking/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 📈 Performance Tips

### Caching Strategy

```php
// Cache document list for viewers
Cache::remember('documents_list', 3600, function () {
    return Document::with('creator', 'latestRevision')->get();
});
```

### Database Optimization

```sql
-- Add indexes for better performance
CREATE INDEX idx_documents_title ON documents(title);
CREATE INDEX idx_documents_type ON documents(document_type);
CREATE INDEX idx_revisions_document ON document_revisions(document_id);
```

### Queue Jobs for Large Files

```php
// Dispatch file processing to queue
ProcessDocument::dispatch($document);
```

---

## 🤝 Contributing

We welcome contributions! Here's how you can help:

1. 🍴 Fork the repository
2. 🌟 Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. 💾 Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. 📤 Push to the branch (`git push origin feature/AmazingFeature`)
5. 🔀 Open a Pull Request

---

## 📝 Roadmap

### Version 2.0 (Coming Soon)

- [ ] 📧 Email notifications
- [ ] 🔔 Real-time alerts
- [ ] 📱 Mobile app
- [ ] 🌐 Multi-language support
- [ ] 📊 Advanced analytics
- [ ] 🔄 Document comparison
- [ ] 🤖 AI-powered search
- [ ] 📎 File preview
- [ ] 🔐 Two-factor authentication
- [ ] ☁️ Cloud storage integration

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👏 Acknowledgments

- Built with ❤️ using [Laravel](https://laravel.com)
- Powered by [Livewire](https://livewire.laravel.com)
- Styled with [Tailwind CSS](https://tailwindcss.com)
- Icons from [Heroicons](https://heroicons.com)

---

## 📞 Support

Need help? We've got you covered!

- 📧 Email: bayufebriyono@encryptdev.com
- 🐛 Bug Reports: [GitHub Issues](https://github.com/yourusername/doctrack/issues)

---

<div align="center">

### ⭐ Star us on GitHub — it motivates us a lot!

Made with ❤️ by EncryptDev, for developers

[⬆ Back to Top](#-doctrack---document-version-tracking-system)

</div>
