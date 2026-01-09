# AI Resume Analyzer

An intelligent resume analysis system powered by Google Gemini AI that provides ATS (Applicant Tracking System) scoring, skill extraction, and personalized improvement suggestions.

## Features

### User Features

- 📄 **Resume Upload** - Support for PDF and DOCX formats
- 🤖 **AI-Powered Analysis** - Comprehensive resume evaluation using Google Gemini
- 📊 **ATS Score** - Get a score out of 100 for ATS compatibility
- 💡 **Smart Suggestions** - Receive actionable improvement recommendations
- 🎯 **Role-Specific Analysis** - Tailored feedback for different job roles
- 📈 **Analysis History** - Track all your resume submissions

### Admin Features

- 👥 **User Management** - View, activate/deactivate, and manage users
- 📑 **Resume Management** - Monitor all uploaded resumes
- 📊 **Dashboard Analytics** - View platform statistics and metrics

## Tech Stack

- **Backend**: PHP 8.2+ (Core PHP with MVC pattern)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **AI**: Google Gemini API
- **Server**: Apache (XAMPP)

## Prerequisites

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache Web Server
- Google Gemini API Key

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/ai-resume-analyzer.git
cd ai-resume-analyzer
```

### 2. Database Setup

1. Create a MySQL database:

```sql
CREATE DATABASE ai_resume_analyzer;
```

1. Import the database schema:

```bash
mysql -u root -p ai_resume_analyzer < database/database.sql
```

### 3. Configuration

1. Copy the example configuration file:

```bash
cp config/config.example.php config/config.php
```

1. Edit `config/config.php` and update:
   - Database credentials
   - Google Gemini API key (get from [Google AI Studio](https://aistudio.google.com/app/apikey))

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ai_resume_analyzer');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');

define('GEMINI_API_KEY', 'your_api_key_here');
```

### 4. Create Upload Directory

```bash
mkdir -p uploads/resumes
chmod 755 uploads/resumes
```

### 5. Start the Server

If using XAMPP:

1. Place the project in `C:\xampp\htdocs\`
2. Start Apache and MySQL from XAMPP Control Panel
3. Access the application at `http://localhost/ai-resume-analyzer/`

## Default Credentials

### Admin Login

- **URL**: `http://localhost/ai-resume-analyzer/views/admin/login.php`
- **Username**: `admin`
- **Password**: `password`

> ⚠️ **Important**: Change the default admin password after first login!

### Test User

- **Email**: `test@example.com`
- **Password**: `password123`

## Project Structure

```
ai-resume-analyzer/
├── api/                    # API endpoints
│   ├── admin.php          # Admin operations
│   ├── auth.php           # Authentication
│   └── resume.php         # Resume operations
├── assets/                # Static assets
│   ├── css/              # Stylesheets
│   └── js/               # JavaScript files
├── config/               # Configuration files
│   ├── config.php        # Main config (gitignored)
│   └── config.example.php # Config template
├── controllers/          # Business logic
│   ├── AdminAuthController.php
│   ├── AdminController.php
│   ├── AuthController.php
│   └── ResumeController.php
├── core/                 # Core classes
│   └── Database.php      # Database connection
├── database/             # Database files
│   └── database.sql      # Schema and seed data
├── services/             # External services
│   ├── AIAnalyzer.php    # Gemini AI integration
│   └── ResumeParser.php  # PDF/DOCX text extraction
├── uploads/              # Uploaded files (gitignored)
│   └── resumes/
├── utils/                # Utility classes
│   └── Validator.php     # Input validation
└── views/                # UI pages
    ├── admin/            # Admin panel
    └── user/             # User pages
```

## Usage

### For Users

1. **Register**: Create an account at `/views/register.php`
2. **Login**: Sign in at `/views/login.php`
3. **Upload Resume**: Navigate to the upload page
4. **Select Job Role**: Choose the target position
5. **Analyze**: Submit for AI analysis
6. **View Results**: See your ATS score, skills, and suggestions

### For Admins

1. **Login**: Access admin panel at `/views/admin/login.php`
2. **Dashboard**: View platform statistics
3. **Manage Users**: View and moderate user accounts
4. **Manage Resumes**: Monitor all resume submissions

## API Endpoints

### Authentication

- `POST /api/auth.php?action=register` - User registration
- `POST /api/auth.php?action=login` - User login
- `GET /api/auth.php?action=logout` - User logout

### Resume Operations

- `POST /api/resume.php?action=upload` - Upload and analyze resume
- `GET /api/resume.php?action=history` - Get user's resume history
- `GET /api/resume.php?action=analysis&id={id}` - Get specific analysis

### Admin Operations

- `POST /api/admin.php?action=login` - Admin login
- `GET /api/admin.php?action=stats` - Dashboard statistics
- `GET /api/admin.php?action=users` - List all users
- `GET /api/admin.php?action=resumes` - List all resumes

## Supported Job Roles

- Frontend Developer
- Backend Developer
- Full Stack Developer
- Cybersecurity Specialist
- Data Analyst

## File Upload Limits

- **Max File Size**: 2MB
- **Allowed Formats**: PDF, DOCX

## Security Features

- Password hashing (bcrypt)
- SQL injection prevention (prepared statements)
- XSS protection
- CSRF protection
- Session management
- Input validation and sanitization

## Troubleshooting

### Resume Analysis Not Working

**Issue**: "Unable to analyze resume at this time"

**Solutions**:

1. Check Gemini API key is valid
2. Verify API quota hasn't been exceeded
3. Check internet connection
4. Review error logs

### Admin Login Failed

**Issue**: Can't access admin panel

**Solution**: Verify default credentials or reset admin password in database:

```sql
UPDATE admin_users SET password = '$2y$10$...' WHERE username = 'admin';
```

### File Upload Errors

**Issue**: Resume upload fails

**Solutions**:

1. Check `uploads/resumes/` directory exists and is writable
2. Verify file size is under 2MB
3. Ensure file format is PDF or DOCX

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Acknowledgments

- Google Gemini AI for resume analysis
- Bootstrap for UI components
- Chart.js for analytics visualization

## Support

For issues and questions:

- Open an issue on GitHub
- Contact: <your-email@example.com>

## Roadmap

- [ ] Multi-language support
- [ ] Resume templates
- [ ] Cover letter analysis
- [ ] LinkedIn profile integration
- [ ] Interview preparation tips
- [ ] Job matching recommendations

---

**Made with ❤️ for job seekers worldwide**
