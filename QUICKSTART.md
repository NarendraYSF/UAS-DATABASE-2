# ⚡ Quick Start Guide - Library Management System

Get up and running in **5 minutes**!

## 🚀 Super Fast Setup (XAMPP)

### Step 1: Install XAMPP (2 minutes)
Download dan install XAMPP dari https://www.apachefriends.org/

### Step 2: Copy Project (30 seconds)
```bash
# Copy folder ke htdocs
C:\xampp\htdocs\library-management-system
```

### Step 3: Setup Database (1 minute)
1. Start XAMPP → Apache & MySQL
2. Open http://localhost/phpmyadmin
3. Click "New" → Database name: `library_db`
4. Click "Import" → Choose `database/library_db.sql`
5. Click "Go"

### Step 4: Configure (30 seconds)
File `config/database.php` sudah pre-configured untuk XAMPP default:
```php
DB_HOST: localhost
DB_USER: root
DB_PASS: (empty)
DB_NAME: library_db
```

### Step 5: Access (10 seconds)
Open browser: http://localhost/library-management-system/

**Login:**
- Username: `admin`
- Password: `admin123`

✅ **Done!** You're ready to use the system!

---

## 📱 First Login Tutorial

### 1. Login
- Use default credentials above
- You'll see the dashboard

### 2. Explore Dashboard
- View statistics (total books, members, loans)
- Check charts (books by category, monthly trends)
- See recent activity

### 3. Try Adding a Member
1. Click "Members" in navigation
2. Click "Add New Member" button
3. Fill the form:
   - Click "Generate" for member code
   - Enter name, email, phone
   - Set join date and expiry date
4. Click "Save Member"

### 4. Try Adding a Book
1. Click "Books" in navigation
2. Click "Add New Book"
3. Fill book details:
   - ISBN, title, author
   - Select category
   - Set quantity and available quantity
4. Click "Save Book"

### 5. Create a Loan
1. Click "Loans" in navigation
2. Click "New Loan"
3. Select member (must be active)
4. Select book (must be available)
5. System auto-fills loan date and due date (14 days)
6. Click "Create Loan"

### 6. Return a Book
1. Find the loan in "Loans" list
2. Click green "Return" button
3. Confirm return date
4. System will auto-calculate fine if late (Rp 5,000/day)
5. Click "Confirm Return"

---

## 🎯 Common Tasks

### View Statistics
**Dashboard** → See all metrics and charts

### Search Members
**Members** → Use search box → Type name/email/code

### Filter Books by Category
**Books** → Category dropdown → Select category → Click Filter

### Export Data to CSV
Any page → Click "Export CSV" button → File downloads

### Check Overdue Loans
**Loans** → Status dropdown → Select "Overdue" → Click Filter

---

## 🔑 Default Accounts

### Admin Access
```
Username: admin
Password: admin123
Role: Administrator (full access)
```

### Staff Access
```
Username: staff1
Password: admin123
Role: Staff (full access)
```

⚠️ **Change passwords after first login!**

---

## 📊 Sample Data Included

After database import, you'll have:
- ✅ 4 Users (1 admin, 3 staff)
- ✅ 15 Members with realistic data
- ✅ 20 Books across 10 categories
- ✅ 10 Categories (Fiction, Non-Fiction, Science, etc.)
- ✅ 15 Loans (borrowed, returned, overdue)

**Ready to use immediately!**

---

## 🐛 Quick Troubleshooting

### Can't Login?
- Check database imported successfully
- Try username: `admin`, password: `admin123`
- Clear browser cache

### "Connection Error"?
- Start MySQL in XAMPP
- Check `config/database.php` settings
- Verify database name is `library_db`

### Page Not Found?
- Check URL: http://localhost/library-management-system/
- Ensure Apache is running
- Check folder name in htdocs

### CSS/JS Not Loading?
- Check internet connection (CDN)
- Clear browser cache
- Try different browser

---

## 📚 Next Steps

After quick start, explore:

1. **Read Full Documentation**
   - README.md - Complete guide
   - INSTALL.md - Detailed installation
   - DATABASE_QUERIES.md - Query examples

2. **Customize**
   - Change logo/branding
   - Adjust fine calculation
   - Modify due date period

3. **Advanced Features**
   - Setup cron job for auto-update overdue
   - Configure email notifications (future)
   - Add custom reports

4. **Learn the Code**
   - Explore file structure
   - Read inline comments
   - Understand database design

---

## 💡 Pro Tips

1. **Use DataTables Features**
   - Click column headers to sort
   - Use "Show X entries" for pagination
   - Search works across all columns

2. **Keyboard Shortcuts**
   - Tab through form fields
   - Enter to submit forms
   - Esc to close modals

3. **Mobile Use**
   - Responsive design works on phones
   - Swipe tables to scroll
   - Touch-friendly buttons

4. **Export Data**
   - Export before making bulk changes
   - Use for backup
   - Import to Excel for analysis

5. **Check Overdue Daily**
   - Monitor overdue loans
   - Contact members early
   - Run cron job for auto-update

---

## 🎓 Learning Path

### Beginner (Day 1)
- [ ] Complete quick setup
- [ ] Add 5 members
- [ ] Add 10 books
- [ ] Create 3 loans
- [ ] Return 1 book

### Intermediate (Week 1)
- [ ] Use all search/filter features
- [ ] Export data to CSV
- [ ] Understand dashboard charts
- [ ] Manage categories
- [ ] Handle overdue loans

### Advanced (Month 1)
- [ ] Understand database structure
- [ ] Read complex SQL queries
- [ ] Customize fine calculation
- [ ] Setup cron job
- [ ] Modify reports

---

## 📞 Need Help?

### Documentation
- README.md - Main documentation
- INSTALL.md - Installation guide
- DATABASE_QUERIES.md - SQL examples
- PROJECT_SUMMARY.md - Project overview

### Common Issues
Check INSTALL.md "Troubleshooting" section

### Community
- Open an issue on GitHub
- Check existing issues
- Read CONTRIBUTING.md to contribute

---

## ✅ Checklist: Am I Ready?

After quick start, you should be able to:
- [ ] Login successfully
- [ ] View dashboard with statistics
- [ ] Add a new member
- [ ] Add a new book
- [ ] Create a loan
- [ ] Return a book
- [ ] Search and filter data
- [ ] Export to CSV
- [ ] Navigate all pages

If you checked all boxes: **Congratulations! You're ready to use the system! 🎉**

---

## 🚀 Performance Tips

### For Best Experience:
- Use modern browser (Chrome, Firefox, Edge)
- Stable internet connection (for CDN)
- MySQL 8.0+ for better performance
- PHP 8.0+ for improved speed

### For Production:
- Enable PHP OPcache
- Use MySQL indexes (already included)
- Setup proper server configuration
- Enable HTTPS

---

## 📈 What's Next?

1. **Customize for Your Needs**
   - Adjust business logic
   - Modify UI colors/theme
   - Add custom fields

2. **Enhance Features**
   - Add email notifications
   - Generate PDF reports
   - Implement barcode scanning

3. **Scale Up**
   - Add more librarians (users)
   - Import bulk data
   - Setup automated backups

4. **Learn & Improve**
   - Study the code
   - Understand design patterns
   - Contribute improvements

---

**Time to Get Started: ~5 minutes**  
**Learning Curve: Easy to Medium**  
**Satisfaction Level: High! 🎉**

---

*Happy Library Managing! 📚*

**Last Updated:** 2025-11-28  
**Version:** 1.0.0



