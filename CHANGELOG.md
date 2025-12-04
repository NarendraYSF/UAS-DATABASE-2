# 📝 CHANGELOG

All notable changes to Library Management System will be documented in this file.

## [1.0.0] - 2025-11-28

### 🎉 Initial Release - Complete Library Management System

#### ✨ Added - Database
- Created 5 tables: users, members, books, categories, loans
- Implemented Primary Keys and Foreign Keys with constraints
- Added indexes for query optimization
- Created 2 views for reporting: v_books_with_category, v_loan_details
- Created 2 stored procedures: sp_borrow_book, sp_return_book
- Added 70+ sample data records
- Implemented ON DELETE RESTRICT and ON UPDATE CASCADE

#### ✨ Added - Authentication & Security
- Login system with password hashing (bcrypt)
- Session management with 30-minute timeout
- Role-based access control (admin/staff)
- SQL injection protection with prepared statements
- XSS prevention with htmlspecialchars()
- Session hijacking prevention

#### ✨ Added - Dashboard
- Real-time statistics (6 key metrics)
- Doughnut chart for books by category
- Line chart for monthly loan trends
- Recent loans list (last 10)
- Most popular books (top 5)
- Responsive card layout

#### ✨ Added - Members Management
- Full CRUD operations (Create, Read, Update, Delete)
- List view with DataTables (sorting, pagination, search)
- Detail view with loan history and statistics
- Form validation (client & server side)
- Search by code, name, email, phone
- Filter by status (active/inactive/suspended)
- Member code auto-generation
- Delete prevention for members with active loans

#### ✨ Added - Books Management
- Full CRUD operations
- List view with category display
- Detail view with loan history
- Availability tracking (quantity vs available)
- Search by ISBN, title, author, publisher
- Filter by category
- ISBN validation (10/13 digits)
- Delete prevention for books with active loans
- Location tracking (shelf number)

#### ✨ Added - Categories Management
- Full CRUD operations
- Grid view with book count per category
- Modal form for add/edit
- Delete with validation (check if has books)
- Search functionality
- Clean UI with card layout

#### ✨ Added - Loans Management
- Complex JOIN queries (4 tables)
- Create loan with validation (member status, book availability)
- Return book with automatic fine calculation (Rp 5,000/day)
- Detail view with complete information
- Search by member, book, ISBN
- Filter by status (borrowed/returned/overdue)
- Overdue tracking and display
- Due date calculation (14 days default)
- Status badges with color coding

#### ✨ Added - Export Features
- Export to CSV for all data (members, books, categories, loans)
- UTF-8 encoding with BOM
- Dynamic filename with timestamp
- API endpoint: api/export_csv.php

#### ✨ Added - UI/UX
- Bootstrap 5.3.0 framework
- Bootstrap Icons 1.11.0
- Responsive design (mobile-friendly)
- Hover effects on cards
- Loading states
- Confirmation dialogs for destructive actions
- Flash messages for user feedback
- DataTables for advanced table features
- Chart.js 4.4.0 for visualizations
- Clean and modern interface
- Consistent color scheme
- Touch-friendly buttons for mobile

#### ✨ Added - Database Features
- 15+ complex JOIN queries
- Aggregate functions: COUNT, SUM, AVG, MAX
- DATEDIFF for date calculations
- GROUP BY and HAVING clauses
- Subqueries for advanced filtering
- Views for simplified access
- Stored procedures for business logic
- Foreign key constraints for data integrity

#### ✨ Added - API Endpoints
- api/check_availability.php - Check book availability
- api/check_member_status.php - Check member status
- api/export_csv.php - Export data to CSV

#### ✨ Added - Automation
- cron/update_overdue.php - Auto-update overdue loan status
- Automatic fine calculation on return
- Automatic availability update on borrow/return

#### ✨ Added - Documentation
- README.md - Complete project documentation (800+ lines)
- INSTALL.md - Detailed installation guide
- DATABASE_QUERIES.md - Query documentation with examples
- PROJECT_SUMMARY.md - Project overview and checklist
- CHANGELOG.md - This file
- .gitignore - Version control configuration
- Inline code comments throughout the project

#### ✨ Added - Configuration
- config/database.php - Database connection with PDO
- config/session.php - Session management functions
- Centralized configuration for easy deployment

#### 🎨 Design Decisions
- Used native PHP instead of framework for learning purposes
- PDO for database abstraction and security
- Bootstrap for rapid UI development
- DataTables for advanced table functionality
- Chart.js for data visualization
- Modular code structure for maintainability

#### 🔧 Technical Specifications
- PHP 7.4+ compatible
- MySQL 5.7+ compatible
- No external dependencies (uses CDN)
- RESTful API structure
- Separation of concerns
- Reusable components

---

## [Roadmap] - Future Enhancements

### Planned for v1.1.0
- [ ] Export to PDF functionality
- [ ] Email notifications for overdue loans
- [ ] Advanced reporting with date ranges
- [ ] Book cover image upload
- [ ] Barcode generation for books and members

### Planned for v1.2.0
- [ ] Member self-service portal
- [ ] Online book reservation
- [ ] Reading history tracking
- [ ] Book recommendations
- [ ] Multi-library support

### Planned for v2.0.0
- [ ] REST API for mobile app
- [ ] React/Vue.js frontend
- [ ] Real-time notifications with WebSocket
- [ ] Multi-language support (i18n)
- [ ] Advanced analytics dashboard

---

## Version Format

We use [Semantic Versioning](https://semver.org/):
- **MAJOR** version for incompatible API changes
- **MINOR** version for added functionality (backwards-compatible)
- **PATCH** version for bug fixes (backwards-compatible)

---

## Tags

- `Added` - New features
- `Changed` - Changes in existing functionality
- `Deprecated` - Soon-to-be removed features
- `Removed` - Removed features
- `Fixed` - Bug fixes
- `Security` - Security improvements

---

**Maintained by:** Database Management Course  
**Last Updated:** 2025-11-28



