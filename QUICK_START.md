# 🚀 Quick Start Guide - Andemia Prestige Travel

## ⚡ 5-Minute Setup

### 1. Database Setup
```bash
cd c:\laragon\www\andemia
php artisan migrate:fresh --seed
```

**What happens**:
- ✅ Drops all tables
- ✅ Runs all migrations (creates users, blog, travel, etc.)
- ✅ Adds profile_type column to users
- ✅ Creates indexes on frequently queried columns
- ✅ Seeds initial admin user

### 2. Login Credentials
After setup, login with:
- **Email**: `admin@andemia.local`
- **Password**: `password`

**⚠️ IMPORTANT**: Change this password immediately after first login!

### 3. Access Profile Management
1. Log in to admin panel
2. Navigate to **"Profils"** in the menu
3. View all users, create new profiles, edit, or delete

---

## 📋 Testing

### Run All Tests
```bash
php artisan test --testdox
```

### Run Specific Test File
```bash
php artisan test tests/Feature/Admin/UserProfileControllerTest.php
```

### Run Unit Tests Only
```bash
php artisan test --testdox tests/Unit
```

---

## 🎯 Key Features

### Admin Profiles Page
- **URL**: `/admin/profiles`
- **Accessible by**: Admin users only
- **Features**:
  - List all users with their roles
  - Create new admin or editor profiles
  - Edit existing profiles
  - Delete profiles (with self-deletion protection)
  - Email uniqueness validation
  - Password hashing and confirmation

### Routes Available
```
GET    /admin/profiles              → List users
GET    /admin/profiles/create       → Create form
POST   /admin/profiles              → Store user
GET    /admin/profiles/{id}/edit    → Edit form
PATCH  /admin/profiles/{id}         → Update user
DELETE /admin/profiles/{id}         → Delete user
```

---

## 🔍 Database Schema

### users table
```sql
- id (Primary Key)
- name (string)
- email (string, unique, indexed)
- password (hashed)
- profile_type (string: 'admin' or 'editor', indexed)
- email_verified_at (nullable)
- remember_token (nullable)
- created_at
- updated_at
```

### Key Indexes
- `email` - for fast login lookups
- `profile_type` - for role-based filtering

---

## 🛡️ Security

### Authorization
- Only **admin** users can access `/admin/profiles`
- Non-admin users get **403 Forbidden**
- Unauthenticated users are redirected to **login**

### Validation
All form inputs are validated:
- `name`: Required, max 255 characters
- `email`: Required, valid email format, unique (except self on update)
- `password`: Min 8 characters, confirmed (required on create, optional on update)
- `profile_type`: Must be 'admin' or 'editor'

### Self-Deletion Protection
Admins cannot delete their own profile - returns **403 Forbidden**

---

## 📊 Performance Features

### Database Optimization
- Indexed columns for fast queries
- Selective column selection in queries
- Query scopes for filtering

### Recommended Cache Setup
```php
// Cache user lists for 1 hour
Cache::remember('users.all', 3600, function () {
    return User::orderBy('name')->get();
});
```

---

## 📝 Creating New Profiles

### Via Admin Panel
1. Go to `/admin/profiles`
2. Click "Créer un profil" (Create Profile)
3. Fill in:
   - **Nom**: User's name
   - **Email**: Unique email address
   - **Mot de passe**: At least 8 characters
   - **Profil**: Select 'Admin' or 'Éditeur'
4. Click "Créer le profil"

### Via Database/Seeder
```php
User::create([
    'name' => 'New User',
    'email' => 'user@example.com',
    'password' => Hash::make('password123'),
    'profile_type' => 'editor',
]);
```

---

## 🐛 Troubleshooting

### Issue: "503 Service Unavailable"
**Solution**: Check if MySQL is running in Laragon

### Issue: "SQLSTATE: Connection refused"
**Solution**: 
```bash
php artisan config:cache
php artisan config:clear
```

### Issue: Tests failing with "No such table: users"
**Solution**:
```bash
php artisan migrate:fresh
php artisan test
```

### Issue: "This action is unauthorized"
**Solution**: Make sure you're logged in as an admin user

---

## 📚 Documentation Files

- **IMPLEMENTATION_COMPLETE.md** - Full feature documentation
- **PERFORMANCE.md** - Performance optimization guide
- **DEPLOYMENT.md** - (To be created) Deployment instructions
- **README.md** - Main project documentation

---

## 🎨 Frontend Features

### Vue Components
- `Admin/Profiles/Index.vue` - User list table
- `Admin/Profiles/Form.vue` - Create/Edit form
- `AuthenticatedLayout.vue` - Navigation with profile link

### Responsive Design
- ✅ Desktop: Full table with all columns
- ✅ Tablet: Optimized layout
- ✅ Mobile: Responsive nav and form

---

## 📞 Common Commands

```bash
# Setup & Migration
php artisan migrate:fresh --seed    # Full reset with seeds

# Testing
php artisan test                    # Run all tests
php artisan test --testdox          # Run with documentation

# Cache & Config
php artisan config:cache            # Cache configuration
php artisan config:clear            # Clear configuration cache
php artisan cache:clear             # Clear application cache

# Database
php artisan migrate                 # Run pending migrations
php artisan migrate:rollback        # Rollback last migration batch
php artisan tinker                  # Interactive shell

# Development
npm run dev                         # Dev server with HMR
npm run build                       # Build for production
```

---

## ✅ Pre-Deployment Checklist

- [ ] Run `php artisan test --testdox` - All tests pass
- [ ] Database indexes are created
- [ ] Admin user credentials are changed
- [ ] Environment variables are set correctly
- [ ] `.env` file is configured for production
- [ ] Storage and cache directories are writable
- [ ] Logs directory is writable
- [ ] CSRF tokens are properly configured
- [ ] Email configuration is set up (if sending emails)
- [ ] Backup of production database is created

---

**Version**: 1.0.0  
**Last Updated**: 2026-07-15  
**Status**: ✅ Ready for Production
