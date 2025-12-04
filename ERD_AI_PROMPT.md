# ERD Visualization - AI Generation Prompt

## Prompt for AI Image Generator (DALL-E, Midjourney, Stable Diffusion, etc.)

```
Create a professional Entity Relationship Diagram (ERD) visualization for a Library Management System database. 

VISUAL STYLE:
- Modern, clean, minimalist design with gradient backgrounds
- Soft pastel color scheme with purple, pink, and blue gradients
- White background with subtle grid or light gray canvas area
- Professional typography, clear labels
- Rounded rectangle boxes for database tables
- Smooth curved lines connecting related tables
- Arrowheads on relationship lines pointing to referenced tables

LAYOUT:
Arrange 9 database tables in a 3x3 grid pattern with generous spacing:

TOP ROW (left to right):
1. "users" table - Purple gradient header, white body
2. "categories" table - Purple gradient header, white body  
3. "books" table - Pink gradient header, white body

MIDDLE ROW (left to right):
4. "members" table - Pink gradient header, white body
5. "loans" table - Pink gradient header, white body
6. "reservations" table - Blue gradient header, white body

BOTTOM ROW (left to right):
7. "fine_payments" table - Blue gradient header, white body
8. "audit_logs" table - Blue gradient header, white body
9. "notifications" table - Blue gradient header, white body

TABLE DESIGN:
Each table should show:
- Header bar with gradient color and table name with emoji icon
- List of columns with data types
- Primary keys marked with key icon (🔑) in red color
- Foreign keys marked with link icon (🔗) in blue color
- ENUM fields in purple color
- Clean, readable font (monospace or sans-serif)

RELATIONSHIPS:
Draw curved lines connecting tables:
- books → categories (category_id)
- loans → members (member_id)
- loans → books (book_id)
- loans → users (user_id)
- reservations → members (member_id)
- reservations → books (book_id)
- fine_payments → loans (loan_id)
- fine_payments → members (member_id)
- fine_payments → users (processed_by)
- audit_logs → users (user_id)
- notifications → users (user_id)
- notifications → members (member_id)

Lines should be purple/blue, 2-3px thick, with arrowheads at the end pointing to the referenced table.

COLOR SCHEME:
- Core tables (users, categories): Purple gradient (#667eea to #764ba2)
- Main entities (books, members, loans): Pink gradient (#f093fb to #f5576c)
- Advanced features (reservations, fine_payments, audit_logs, notifications): Blue gradient (#4facfe to #00f2fe)
- Primary keys: Red (#e74c3c)
- Foreign keys: Blue (#3498db)
- ENUM fields: Purple (#9b59b6)

ADDITIONAL ELEMENTS:
- Title at top: "Library Management System - Entity Relationship Diagram"
- Legend showing color coding for table types
- Statistics cards showing: 9 Tables, 15+ Relationships, 125+ Books, 50+ Members
- Professional, clean aesthetic suitable for documentation or presentation
- High resolution, detailed, vector-style illustration
```

## Alternative Shorter Prompt

```
Professional Entity Relationship Diagram (ERD) for Library Management System. 
9 database tables arranged in 3x3 grid: users, categories, books, members, loans, reservations, fine_payments, audit_logs, notifications. 
Each table shown as rounded rectangle with gradient header (purple/pink/blue) and white body listing columns with data types. 
Primary keys marked with red key icon, foreign keys with blue link icon. 
Curved purple lines with arrowheads connecting related tables showing relationships. 
Modern minimalist design, clean typography, soft pastel colors, white background, professional documentation style, high detail, vector illustration.
```

## Detailed Table Structure for Reference

### users table
- user_id (INT PK) 🔑
- username (VARCHAR)
- password (VARCHAR)
- full_name (VARCHAR)
- email (VARCHAR)
- role (ENUM)
- created_at (TIMESTAMP)

### categories table
- category_id (INT PK) 🔑
- category_name (VARCHAR)
- description (TEXT)
- created_at (TIMESTAMP)

### books table
- book_id (INT PK) 🔑
- isbn (VARCHAR)
- title (VARCHAR)
- author (VARCHAR)
- publisher (VARCHAR)
- publication_year (INT)
- category_id (INT FK) 🔗 → categories
- quantity (INT)
- available_quantity (INT)
- location (VARCHAR)

### members table
- member_id (INT PK) 🔑
- member_code (VARCHAR)
- full_name (VARCHAR)
- email (VARCHAR)
- phone (VARCHAR)
- address (TEXT)
- date_of_birth (DATE)
- gender (ENUM)
- join_date (DATE)
- expiry_date (DATE)
- status (ENUM)

### loans table
- loan_id (INT PK) 🔑
- member_id (INT FK) 🔗 → members
- book_id (INT FK) 🔗 → books
- user_id (INT FK) 🔗 → users
- loan_date (DATE)
- due_date (DATE)
- return_date (DATE)
- status (ENUM)
- fine_amount (DECIMAL)
- notes (TEXT)

### reservations table
- reservation_id (INT PK) 🔑
- member_id (INT FK) 🔗 → members
- book_id (INT FK) 🔗 → books
- reservation_date (DATE)
- expiry_date (DATE)
- status (ENUM)
- notification_sent (BOOLEAN)

### fine_payments table
- payment_id (INT PK) 🔑
- loan_id (INT FK) 🔗 → loans
- member_id (INT FK) 🔗 → members
- amount (DECIMAL)
- payment_date (DATE)
- payment_method (ENUM)
- receipt_number (VARCHAR)
- processed_by (INT FK) 🔗 → users

### audit_logs table
- log_id (INT PK) 🔑
- table_name (VARCHAR)
- record_id (INT)
- action (ENUM)
- old_values (JSON)
- new_values (JSON)
- user_id (INT FK) 🔗 → users
- ip_address (VARCHAR)

### notifications table
- notification_id (INT PK) 🔑
- user_id (INT FK) 🔗 → users
- member_id (INT FK) 🔗 → members
- type (ENUM)
- title (VARCHAR)
- message (TEXT)
- is_read (BOOLEAN)
- link (VARCHAR)

## Usage Instructions

1. **For DALL-E / ChatGPT Image Generation:**
   - Copy the "Alternative Shorter Prompt" above
   - Paste into DALL-E or ChatGPT image generator
   - Add "high quality, detailed, professional diagram" at the end

2. **For Midjourney:**
   - Use: `/imagine prompt: [paste the shorter prompt] --style raw --ar 16:9 --v 6`

3. **For Stable Diffusion:**
   - Use the detailed prompt
   - Add negative prompts: "blurry, low quality, distorted text, messy"

4. **For Other AI Tools:**
   - Adjust the prompt based on the tool's requirements
   - Focus on: "Entity Relationship Diagram", "database tables", "gradient colors", "professional design"

## Tips for Better Results

- Specify "vector style" or "illustration style" for cleaner lines
- Add "high resolution" or "4K" for better quality
- Include "professional documentation" for formal appearance
- Mention "color-coded" to emphasize the gradient system
- Add "with relationship lines" to ensure connections are shown

