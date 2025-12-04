# 🤝 Contributing to Library Management System

Terima kasih atas minat Anda untuk berkontribusi! Dokumen ini berisi guidelines untuk kontribusi.

## 📋 Table of Contents
- [Code of Conduct](#code-of-conduct)
- [How Can I Contribute?](#how-can-i-contribute)
- [Development Setup](#development-setup)
- [Coding Standards](#coding-standards)
- [Commit Guidelines](#commit-guidelines)
- [Pull Request Process](#pull-request-process)

## 📜 Code of Conduct

Proyek ini mengikuti prinsip-prinsip:
- Respect untuk semua kontributor
- Constructive feedback
- Focus pada pembelajaran dan improvement
- Professional communication

## 🎯 How Can I Contribute?

### Reporting Bugs
Jika menemukan bug, buatlah issue dengan detail:
- Deskripsi jelas tentang bug
- Steps to reproduce
- Expected behavior vs actual behavior
- Screenshots jika applicable
- Environment (PHP version, MySQL version, OS)

### Suggesting Enhancements
Enhancement suggestions welcome! Include:
- Use case yang jelas
- Benefit untuk users
- Possible implementation approach

### Code Contributions
1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 🔧 Development Setup

```bash
# Clone repository
git clone <repository-url>
cd library-management-system

# Setup database
mysql -u root -p library_db < database/library_db.sql

# Configure database connection
cp config/database.php config/database_local.php
# Edit database_local.php with your credentials

# Start development server
php -S localhost:8000
```

## 📝 Coding Standards

### PHP
- Follow PSR-12 coding standard
- Use meaningful variable names
- Add PHPDoc comments for functions
- Use type hints where possible
- Keep functions small and focused

**Example:**
```php
/**
 * Get all active members
 * 
 * @param PDO $conn Database connection
 * @return array Array of member records
 */
function getActiveMembers(PDO $conn): array {
    $stmt = $conn->query("SELECT * FROM members WHERE status = 'active'");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
```

### SQL
- Use uppercase for SQL keywords
- Use snake_case for table and column names
- Always use prepared statements
- Add comments for complex queries

**Example:**
```sql
-- Get loan statistics by category
SELECT 
    c.category_name,
    COUNT(l.loan_id) AS total_loans
FROM categories c
LEFT JOIN books b ON c.category_id = b.category_id
LEFT JOIN loans l ON b.book_id = l.book_id
GROUP BY c.category_id;
```

### JavaScript
- Use camelCase for variables and functions
- Use const/let instead of var
- Add JSDoc comments
- Keep functions pure when possible

**Example:**
```javascript
/**
 * Export table to CSV
 * @param {jQuery} table - jQuery table object
 * @param {string} filename - Output filename
 */
function exportTableToCSV(table, filename) {
    // Implementation
}
```

### CSS
- Use kebab-case for class names
- Group related properties
- Add comments for sections
- Follow BEM methodology where applicable

**Example:**
```css
/* Dashboard Statistics Cards */
.stat-card {
    border-left: 4px solid var(--primary-color);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}
```

## 📤 Commit Guidelines

### Commit Message Format
```
<type>(<scope>): <subject>

<body>

<footer>
```

### Types
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation only
- `style`: Formatting, missing semicolons, etc
- `refactor`: Code restructuring
- `test`: Adding tests
- `chore`: Maintenance tasks

### Examples
```
feat(loans): Add email notification for overdue books

- Implement email service
- Add email template
- Schedule daily cron job

Closes #123
```

```
fix(members): Prevent deletion of members with history

Added check for loan history before allowing deletion

Fixes #456
```

## 🔍 Pull Request Process

1. **Update Documentation**
   - Update README.md if adding features
   - Add JSDoc/PHPDoc comments
   - Update CHANGELOG.md

2. **Test Your Changes**
   - Test all CRUD operations
   - Test on different browsers
   - Test responsive design
   - Check for PHP/MySQL errors

3. **Code Review**
   - Address review comments
   - Update PR based on feedback
   - Squash commits if requested

4. **Merge Requirements**
   - All tests passing
   - Code review approved
   - Documentation updated
   - No merge conflicts

## 🧪 Testing Checklist

Before submitting PR, test:
- [ ] Login/logout functionality
- [ ] All CRUD operations
- [ ] Search and filter features
- [ ] Export functionality
- [ ] Charts display correctly
- [ ] Responsive design (mobile, tablet, desktop)
- [ ] Browser compatibility (Chrome, Firefox, Edge)
- [ ] Database queries performance
- [ ] Error handling
- [ ] Session timeout

## 📚 Resources

- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)
- [Bootstrap Documentation](https://getbootstrap.com/docs/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Chart.js Documentation](https://www.chartjs.org/docs/)

## ❓ Questions?

Jika ada pertanyaan tentang contributing, silakan:
- Open an issue dengan label `question`
- Email: [your-email]
- Discussion forum: [link]

## 🙏 Attribution

Contributors akan di-credit di:
- README.md (Contributors section)
- CHANGELOG.md (per version)
- Code comments (jika applicable)

---

**Thank you for contributing to Library Management System! 🎉**



