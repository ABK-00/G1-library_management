USE library_db;
INSERT IGNORE INTO books (title,author,isbn,category,publisher,published_year,shelf_location,total_copies,available_copies) VALUES
('The Student Library','A. Author','9780000000001','Fiction','Example Press',2020,'A1-1',3,3),
('PHP Basics','B. Coder','9780000000002','Technology','Tech Books',2023,'B2-4',2,2),
('Ghana History','C. Historian','9780000000003','History','Heritage',2019,'C3-2',1,1);
