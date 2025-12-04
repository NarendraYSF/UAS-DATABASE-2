-- ================================================================
-- ADD MORE BOOKS TO LIBRARY
-- This script adds 100+ additional books to make it a real library
-- Run this after the main library_db.sql has been imported
-- ================================================================

-- Fiction Books (Category 1)
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-0-14-028333-6', 'Pride and Prejudice', 'Jane Austen', 'Penguin Classics', 1813, 1, 6, 5, 'A-107', 'Classic romance novel'),
('978-0-7432-7356-6', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Scribner', 1925, 1, 5, 4, 'A-108', 'American classic about the Jazz Age'),
('978-0-571-05686-5', 'Lord of the Flies', 'William Golding', 'Faber and Faber', 1954, 1, 4, 3, 'A-109', 'Allegorical novel about civilization'),
('978-0-679-42001-2', 'The Kite Runner', 'Khaled Hosseini', 'Riverhead Books', 2003, 1, 7, 6, 'A-110', 'Story of friendship and redemption'),
('978-0-385-50438-5', 'The Book Thief', 'Markus Zusak', 'Knopf', 2005, 1, 5, 4, 'A-111', 'Nazi Germany story narrated by Death'),
('978-0-06-112008-5', 'The Alchemist', 'Paulo Coelho', 'HarperOne', 1988, 1, 8, 7, 'A-112', 'Philosophical novel about following dreams'),
('978-0-14-303943-3', 'The Handmaid Tale', 'Margaret Atwood', 'McClelland and Stewart', 1985, 1, 6, 5, 'A-113', 'Dystopian feminist novel'),
('978-0-06-112008-6', 'The Picture of Dorian Gray', 'Oscar Wilde', 'Lippincott Monthly Magazine', 1890, 1, 4, 4, 'A-114', 'Gothic philosophical novel'),
('978-0-14-028333-7', 'Jane Eyre', 'Charlotte Brontë', 'Smith, Elder & Co.', 1847, 1, 5, 4, 'A-115', 'Gothic romance novel'),
('978-0-06-112008-7', 'Wuthering Heights', 'Emily Brontë', 'Thomas Cautley Newby', 1847, 1, 4, 3, 'A-116', 'Gothic romance and revenge story'),
('978-0-385-50438-6', 'The Chronicles of Narnia', 'C.S. Lewis', 'Geoffrey Bles', 1950, 1, 10, 8, 'A-117', 'Fantasy series for children'),
('978-0-06-112008-8', 'The Hobbit', 'J.R.R. Tolkien', 'Allen & Unwin', 1937, 1, 6, 5, 'A-118', 'Fantasy adventure novel'),
('978-0-06-112008-9', 'The Lord of the Rings', 'J.R.R. Tolkien', 'Allen & Unwin', 1954, 1, 8, 6, 'A-119', 'Epic fantasy trilogy'),
('978-0-14-028333-8', 'Animal Farm', 'George Orwell', 'Secker & Warburg', 1945, 1, 5, 4, 'A-120', 'Political allegory'),
('978-0-06-112008-0', 'Brave New World', 'Aldous Huxley', 'Chatto & Windus', 1932, 1, 4, 3, 'A-121', 'Dystopian science fiction');

-- Non-Fiction Books (Category 2)
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-1-5247-6313-8', 'Becoming', 'Michelle Obama', 'Crown', 2018, 2, 6, 5, 'B-203', 'Memoir of the former First Lady'),
('978-0-06-256654-9', 'Educated', 'Tara Westover', 'Random House', 2018, 2, 5, 4, 'B-204', 'Memoir about education and family'),
('978-0-06-231501-0', 'Born a Crime', 'Trevor Noah', 'Spiegel & Grau', 2016, 2, 5, 4, 'B-205', 'Memoir about growing up in South Africa'),
('978-0-06-231501-1', 'The Diary of a Young Girl', 'Anne Frank', 'Contact Publishing', 1947, 2, 7, 6, 'B-206', 'Diary of a Jewish girl during WWII'),
('978-0-06-231501-2', 'I Know Why the Caged Bird Sings', 'Maya Angelou', 'Random House', 1969, 2, 4, 3, 'B-207', 'Autobiography of Maya Angelou'),
('978-0-06-231501-3', 'Long Walk to Freedom', 'Nelson Mandela', 'Little, Brown', 1994, 2, 5, 4, 'B-208', 'Autobiography of Nelson Mandela'),
('978-0-06-231501-4', 'The Autobiography of Malcolm X', 'Malcolm X & Alex Haley', 'Grove Press', 1965, 2, 4, 3, 'B-209', 'Autobiography of civil rights leader'),
('978-0-06-231501-5', 'Wild', 'Cheryl Strayed', 'Alfred A. Knopf', 2012, 2, 5, 4, 'B-210', 'Memoir of hiking the Pacific Crest Trail'),
('978-0-06-231501-6', 'Into the Wild', 'Jon Krakauer', 'Villard Books', 1996, 2, 4, 3, 'B-211', 'True story of Christopher McCandless'),
('978-0-06-231501-7', 'The Immortal Life of Henrietta Lacks', 'Rebecca Skloot', 'Crown', 2010, 2, 5, 4, 'B-212', 'Story of HeLa cells and medical ethics');

-- Science & Technology (Category 3)
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-0-385-49081-9', 'A Brief History of Time', 'Stephen Hawking', 'Bantam Dell', 1988, 3, 5, 4, 'C-303', 'Cosmology and theoretical physics'),
('978-0-385-50438-8', 'The Selfish Gene', 'Richard Dawkins', 'Oxford University Press', 1976, 3, 4, 3, 'C-304', 'Evolutionary biology and genetics'),
('978-0-385-50438-9', 'Cosmos', 'Carl Sagan', 'Random House', 1980, 3, 5, 4, 'C-305', 'Astronomy and space exploration'),
('978-0-385-50439-0', 'The Double Helix', 'James D. Watson', 'Atheneum', 1968, 3, 4, 3, 'C-306', 'Discovery of DNA structure'),
('978-0-385-50439-1', 'Silent Spring', 'Rachel Carson', 'Houghton Mifflin', 1962, 3, 5, 4, 'C-307', 'Environmental science and conservation'),
('978-0-385-50439-2', 'The Elegant Universe', 'Brian Greene', 'W.W. Norton', 1999, 3, 4, 3, 'C-308', 'String theory and physics'),
('978-0-385-50439-3', 'Guns, Germs, and Steel', 'Jared Diamond', 'W.W. Norton', 1997, 3, 5, 4, 'C-309', 'History of human societies'),
('978-0-385-50439-4', 'The Code Book', 'Simon Singh', 'Fourth Estate', 1999, 3, 4, 3, 'C-310', 'History of cryptography'),
('978-0-385-50439-5', 'The Innovator Dilemma', 'Clayton Christensen', 'Harvard Business Review Press', 1997, 3, 5, 4, 'C-311', 'Technology and business innovation'),
('978-0-385-50439-6', 'The Singularity is Near', 'Ray Kurzweil', 'Viking', 2005, 3, 4, 3, 'C-312', 'Future of technology and AI');

-- History (Category 4)
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-0-06-231500-9', 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Harper', 2015, 4, 6, 5, 'D-402', 'History of human species - Second Copy'),
('978-0-06-231501-9', 'Homo Deus', 'Yuval Noah Harari', 'Harper', 2016, 4, 5, 4, 'D-403', 'Future of humanity'),
('978-0-06-231502-0', 'The Guns of August', 'Barbara Tuchman', 'Macmillan', 1962, 4, 4, 3, 'D-404', 'History of World War I'),
('978-0-06-231502-1', 'A People History of the United States', 'Howard Zinn', 'Harper & Row', 1980, 4, 5, 4, 'D-405', 'US history from perspective of common people'),
('978-0-06-231502-2', 'The Rise and Fall of the Third Reich', 'William L. Shirer', 'Simon & Schuster', 1960, 4, 4, 3, 'D-406', 'History of Nazi Germany'),
('978-0-06-231502-3', '1776', 'David McCullough', 'Simon & Schuster', 2005, 4, 5, 4, 'D-407', 'American Revolutionary War'),
('978-0-06-231502-4', 'Team of Rivals', 'Doris Kearns Goodwin', 'Simon & Schuster', 2005, 4, 4, 3, 'D-408', 'Abraham Lincoln and his cabinet'),
('978-0-06-231502-5', 'The Wright Brothers', 'David McCullough', 'Simon & Schuster', 2015, 4, 4, 3, 'D-409', 'Biography of aviation pioneers'),
('978-0-06-231502-6', 'The Warmth of Other Suns', 'Isabel Wilkerson', 'Random House', 2010, 4, 5, 4, 'D-410', 'Great Migration of African Americans'),
('978-0-06-231502-7', 'SPQR: A History of Ancient Rome', 'Mary Beard', 'Liveright', 2015, 4, 4, 3, 'D-411', 'History of ancient Rome');

-- Business & Economics (Category 5)
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-1-59184-280-4', 'The Lean Startup', 'Eric Ries', 'Crown Business', 2011, 5, 6, 5, 'E-503', 'Entrepreneurship and innovation - Second Copy'),
('978-1-59184-280-5', 'Good to Great', 'Jim Collins', 'HarperBusiness', 2001, 5, 5, 4, 'E-504', 'Why some companies make the leap'),
('978-1-59184-280-6', 'The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'Free Press', 1989, 5, 8, 7, 'E-505', 'Personal and professional effectiveness'),
('978-1-59184-280-7', 'Rich Dad Poor Dad', 'Robert Kiyosaki', 'Warner Books', 1997, 5, 6, 5, 'E-506', 'Financial education and wealth building'),
('978-1-59184-280-8', 'The Intelligent Investor', 'Benjamin Graham', 'Harper & Brothers', 1949, 5, 4, 3, 'E-507', 'Value investing principles'),
('978-1-59184-280-9', 'Zero to One', 'Peter Thiel', 'Crown Business', 2014, 5, 5, 4, 'E-508', 'Startup and innovation'),
('978-1-59184-281-0', 'The Hard Thing About Hard Things', 'Ben Horowitz', 'HarperBusiness', 2014, 5, 4, 3, 'E-509', 'Building and running a startup'),
('978-0-06-112241-6', 'Thinking, Fast and Slow', 'Daniel Kahneman', 'Farrar, Straus and Giroux', 2011, 5, 5, 4, 'E-510', 'Behavioral economics and decision making - Second Copy'),
('978-1-59184-281-2', 'Outliers', 'Malcolm Gladwell', 'Little, Brown and Company', 2008, 5, 6, 5, 'E-511', 'Success and opportunity'),
('978-1-59184-281-3', 'The Tipping Point', 'Malcolm Gladwell', 'Little, Brown and Company', 2000, 5, 5, 4, 'E-512', 'How little things can make a big difference');

-- Self-Help (Category 6)
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-1-5011-2425-9', 'Atomic Habits', 'James Clear', 'Avery', 2018, 6, 10, 8, 'F-604', 'Building good habits and breaking bad ones - Second Copy'),
('978-1-4767-5876-5', 'The Subtle Art of Not Giving a F*ck', 'Mark Manson', 'HarperOne', 2016, 6, 8, 7, 'F-605', 'Self-help counterintuitive approach - Second Copy'),
('978-1-5011-2426-1', 'The 4-Hour Workweek', 'Tim Ferriss', 'Crown Archetype', 2007, 6, 6, 5, 'F-606', 'Lifestyle design and productivity'),
('978-1-5011-2426-2', 'Daring Greatly', 'Brené Brown', 'Gotham Books', 2012, 6, 5, 4, 'F-607', 'Vulnerability and courage'),
('978-1-5011-2426-3', 'The Power of Habit', 'Charles Duhigg', 'Random House', 2012, 6, 6, 5, 'F-608', 'Why we do what we do'),
('978-1-5011-2426-4', 'Mindset: The New Psychology of Success', 'Carol S. Dweck', 'Random House', 2006, 6, 5, 4, 'F-609', 'Fixed vs growth mindset'),
('978-1-5011-2426-5', 'The 5 Love Languages', 'Gary Chapman', 'Northfield Publishing', 1992, 6, 7, 6, 'F-610', 'Understanding love and relationships'),
('978-1-5011-2426-6', 'How to Win Friends and Influence People', 'Dale Carnegie', 'Simon & Schuster', 1936, 6, 8, 7, 'F-611', 'Interpersonal skills and communication'),
('978-1-5011-2426-7', 'The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'Free Press', 1989, 6, 7, 6, 'F-612', 'Personal and professional effectiveness'),
('978-1-5011-2426-8', 'Man Search for Meaning', 'Viktor E. Frankl', 'Beacon Press', 1946, 6, 5, 4, 'F-613', 'Logotherapy and finding purpose');

-- Children & Youth (Category 7)
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-0-439-13959-6', 'The Hunger Games', 'Suzanne Collins', 'Scholastic Press', 2008, 7, 7, 6, 'G-703', 'Young adult dystopian novel - Second Copy'),
('978-0-439-13959-7', 'Catching Fire', 'Suzanne Collins', 'Scholastic Press', 2009, 7, 6, 5, 'G-704', 'Second book in Hunger Games trilogy'),
('978-0-439-13959-8', 'Mockingjay', 'Suzanne Collins', 'Scholastic Press', 2010, 7, 6, 5, 'G-705', 'Third book in Hunger Games trilogy'),
('978-0-439-13959-9', 'The Giver', 'Lois Lowry', 'Houghton Mifflin', 1993, 7, 5, 4, 'G-706', 'Dystopian young adult novel'),
('978-0-439-13960-0', 'Percy Jackson & The Olympians', 'Rick Riordan', 'Disney Hyperion', 2005, 7, 8, 7, 'G-707', 'Fantasy adventure series'),
('978-0-439-13960-1', 'The Fault in Our Stars', 'John Green', 'Dutton Books', 2012, 7, 6, 5, 'G-708', 'Young adult romance novel'),
('978-0-439-13960-2', 'Divergent', 'Veronica Roth', 'Katherine Tegen Books', 2011, 7, 5, 4, 'G-709', 'Dystopian young adult novel'),
('978-0-439-13960-3', 'The Maze Runner', 'James Dashner', 'Delacorte Press', 2009, 7, 5, 4, 'G-710', 'Young adult science fiction'),
('978-0-439-13960-4', 'Wonder', 'R.J. Palacio', 'Knopf', 2012, 7, 6, 5, 'G-711', 'Children novel about acceptance'),
('978-0-439-13960-5', 'Charlotte Web', 'E.B. White', 'Harper & Brothers', 1952, 7, 7, 6, 'G-712', 'Children classic about friendship');

-- Arts & Culture (Category 8)
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-0-14-028333-9', 'The Story of Art', 'E.H. Gombrich', 'Phaidon Press', 1950, 8, 4, 3, 'H-801', 'Introduction to art history'),
('978-0-14-028334-0', 'Ways of Seeing', 'John Berger', 'Penguin Books', 1972, 8, 4, 3, 'H-802', 'Art criticism and visual culture'),
('978-0-14-028334-1', 'The Art Book', 'Various', 'Phaidon Press', 1994, 8, 5, 4, 'H-803', 'Encyclopedia of art'),
('978-0-14-028334-2', 'Musicophilia', 'Oliver Sacks', 'Knopf', 2007, 8, 4, 3, 'H-804', 'Music and the brain'),
('978-0-14-028334-3', 'This is Your Brain on Music', 'Daniel J. Levitin', 'Dutton', 2006, 8, 4, 3, 'H-805', 'Neuroscience of music'),
('978-0-14-028334-4', 'The Culture Code', 'Daniel Coyle', 'Bantam', 2018, 8, 5, 4, 'H-806', 'Secrets of highly successful groups'),
('978-0-14-028334-5', 'Sapiens: A Graphic History', 'Yuval Noah Harari', 'Harper', 2020, 8, 4, 3, 'H-807', 'Graphic novel adaptation'),
('978-0-14-028334-6', 'The Art of the Start', 'Guy Kawasaki', 'Portfolio', 2004, 8, 4, 3, 'H-808', 'Entrepreneurship and innovation'),
('978-0-14-028334-7', 'Steal Like an Artist', 'Austin Kleon', 'Workman Publishing', 2012, 8, 5, 4, 'H-809', 'Creativity and artistic process'),
('978-0-14-028334-8', 'The Elements of Style', 'William Strunk Jr. & E.B. White', 'Longman', 1918, 8, 6, 5, 'H-810', 'Writing style guide');

-- Religion & Philosophy (Category 9)
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-0-679-76489-9', 'The Power of Now', 'Eckhart Tolle', 'New World Library', 1997, 9, 5, 4, 'I-903', 'Spiritual enlightenment - Second Copy'),
('978-0-679-76490-0', 'Meditations', 'Marcus Aurelius', 'Various', 180, 9, 4, 3, 'I-904', 'Stoic philosophy'),
('978-0-679-76490-1', 'The Republic', 'Plato', 'Various', -380, 9, 4, 3, 'I-905', 'Philosophical dialogue'),
('978-0-452-28423-5', 'The Art of War', 'Sun Tzu', 'Various', -500, 9, 6, 5, 'I-906', 'Ancient Chinese military treatise - Second Copy'),
('978-0-679-76490-3', 'The Bhagavad Gita', 'Vyasa', 'Various', -200, 9, 4, 3, 'I-907', 'Hindu scripture'),
('978-0-679-76490-4', 'The Tao Te Ching', 'Lao Tzu', 'Various', -400, 9, 5, 4, 'I-908', 'Taoist philosophy'),
('978-0-679-76490-5', 'The Quran', 'Various', 'Various', 610, 9, 3, 2, 'I-909', 'Islamic holy book'),
('978-0-679-76490-6', 'The Bible', 'Various', 'Various', -1400, 9, 4, 3, 'I-910', 'Christian holy book'),
('978-0-679-76490-7', 'Thus Spoke Zarathustra', 'Friedrich Nietzsche', 'Ernst Schmeitzner', 1883, 9, 4, 3, 'I-911', 'Philosophical novel'),
('978-0-679-76490-8', 'The Meaning of Life', 'Terry Eagleton', 'Oxford University Press', 2007, 9, 4, 3, 'I-912', 'Philosophical exploration');

-- Education (Category 10)
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-0-13-468599-1', 'Introduction to Algorithms', 'Thomas H. Cormen', 'MIT Press', 1990, 10, 5, 4, 'J-1001', 'Computer science algorithms textbook'),
('978-0-13-468599-2', 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 10, 6, 5, 'J-1002', 'Software craftsmanship'),
('978-0-13-468599-3', 'The Pragmatic Programmer', 'Andrew Hunt & David Thomas', 'Addison-Wesley', 1999, 10, 5, 4, 'J-1003', 'Software development practices'),
('978-0-13-468599-4', 'Design Patterns', 'Gang of Four', 'Addison-Wesley', 1994, 10, 4, 3, 'J-1004', 'Object-oriented design patterns'),
('978-0-13-468599-5', 'You Don Know JS', 'Kyle Simpson', 'O Reilly Media', 2014, 10, 5, 4, 'J-1005', 'JavaScript programming series'),
('978-0-13-468599-6', 'Python Crash Course', 'Eric Matthes', 'No Starch Press', 2015, 10, 6, 5, 'J-1006', 'Python programming tutorial'),
('978-0-13-468599-7', 'Head First Java', 'Kathy Sierra & Bert Bates', 'O Reilly Media', 2003, 10, 5, 4, 'J-1007', 'Java programming tutorial'),
('978-0-13-468599-8', 'Learning Web Design', 'Jennifer Niederst Robbins', 'O Reilly Media', 2012, 10, 5, 4, 'J-1008', 'Web design fundamentals'),
('978-0-13-468599-9', 'Database System Concepts', 'Abraham Silberschatz', 'McGraw-Hill', 1986, 10, 4, 3, 'J-1009', 'Database systems textbook'),
('978-0-13-468600-0', 'Operating System Concepts', 'Abraham Silberschatz', 'Wiley', 1983, 10, 4, 3, 'J-1010', 'Operating systems textbook');

-- Additional Popular Fiction
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-0-06-112008-1', 'The Girl with the Dragon Tattoo', 'Stieg Larsson', 'Norstedts Förlag', 2005, 1, 5, 4, 'A-122', 'Crime thriller novel'),
('978-0-06-112008-2', 'Gone Girl', 'Gillian Flynn', 'Crown Publishing', 2012, 1, 5, 4, 'A-123', 'Psychological thriller'),
('978-0-06-112008-3', 'The Girl on the Train', 'Paula Hawkins', 'Riverhead Books', 2015, 1, 4, 3, 'A-124', 'Psychological thriller'),
('978-0-14-028333-0', 'The Shining', 'Stephen King', 'Doubleday', 1977, 1, 6, 5, 'A-125', 'Horror novel'),
('978-0-14-028333-1', 'It', 'Stephen King', 'Viking Press', 1986, 1, 5, 4, 'A-126', 'Horror novel'),
('978-0-14-028333-2', 'The Stand', 'Stephen King', 'Doubleday', 1978, 1, 4, 3, 'A-127', 'Post-apocalyptic horror'),
('978-0-14-028333-3', 'Dune', 'Frank Herbert', 'Chilton Books', 1965, 1, 5, 4, 'A-128', 'Science fiction epic'),
('978-0-14-028333-4', 'Foundation', 'Isaac Asimov', 'Gnome Press', 1951, 1, 4, 3, 'A-129', 'Science fiction series'),
('978-0-14-028333-5', 'The Hitchhiker Guide to the Galaxy', 'Douglas Adams', 'Pan Books', 1979, 1, 6, 5, 'A-130', 'Science fiction comedy');

-- Additional Non-Fiction
INSERT INTO books (isbn, title, author, publisher, publication_year, category_id, quantity, available_quantity, location, description) VALUES
('978-0-06-231502-8', 'The Right Stuff', 'Tom Wolfe', 'Farrar, Straus and Giroux', 1979, 2, 4, 3, 'B-213', 'Early US space program'),
('978-0-06-231502-9', 'In Cold Blood', 'Truman Capote', 'Random House', 1966, 2, 4, 3, 'B-214', 'True crime novel'),
('978-0-06-231503-0', 'The Looming Tower', 'Lawrence Wright', 'Knopf', 2006, 2, 4, 3, 'B-215', 'Rise of al-Qaeda'),
('978-0-06-231503-1', 'The Devil in the White City', 'Erik Larson', 'Crown', 2003, 2, 5, 4, 'B-216', '1893 World Fair and serial killer'),
('978-0-06-231503-2', 'Unbroken', 'Laura Hillenbrand', 'Random House', 2010, 2, 4, 3, 'B-217', 'WWII survival story');

