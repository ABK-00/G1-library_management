# Library Management System — Database Schema & Pages

Stack: PHP 8 + PDO (prepared statements everywhere), MySQL 8/MariaDB
(primary target; standard SQL so PostgreSQL porting is easy), Bootstrap 5,
vanilla JS. Import `sql/` sketch below via phpMyAdmin/Azure Data Studio
or `mysql < schema.sql`. Credentials live in `.env` (never committed).

## Tables

```sql
CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  role          ENUM('librarian','member') NOT NULL DEFAULT 'member',
  full_name     VARCHAR(120) NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,          -- password_hash()
  phone         VARCHAR(30) NULL,
  address       VARCHAR(255) NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE books (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  title            VARCHAR(255) NOT NULL,
  author           VARCHAR(160) NOT NULL,
  isbn             VARCHAR(20) NULL UNIQUE,     -- NULLs allowed (older books)
  category         VARCHAR(80) NOT NULL,        -- MVP: plain field + filter list
  publisher        VARCHAR(160) NULL,
  published_year   SMALLINT NULL,
  shelf_location   VARCHAR(60) NULL,            -- e.g. A3-12
  total_copies     INT NOT NULL CHECK (total_copies >= 1),
  available_copies INT NOT NULL CHECK (available_copies >= 0),
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_avail CHECK (available_copies <= total_copies)
);

CREATE TABLE loans (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  book_id         INT NOT NULL,
  member_id       INT NOT NULL,                 -- -> users.id (role=member)
  issued_by       INT NOT NULL,                 -- -> users.id (librarian)
  borrowed_at     DATE NOT NULL,
  due_at          DATE NOT NULL,
  returned_at     DATE NULL,
  fine_amount     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  FOREIGN KEY (book_id)   REFERENCES books(id),
  FOREIGN KEY (member_id) REFERENCES users(id),
  FOREIGN KEY (issued_by) REFERENCES users(id),
  INDEX idx_loans_member (member_id),
  INDEX idx_loans_due (due_at)
);

CREATE TABLE library_settings (                 -- single row, id=1 (#10)
  id             INT PRIMARY KEY,
  library_name   VARCHAR(160) NOT NULL DEFAULT 'My Library',
  loan_days      INT NOT NULL DEFAULT 14,
  fine_per_day   DECIMAL(10,2) NOT NULL DEFAULT 0.00
);
INSERT INTO library_settings VALUES (1,'My Library',14,0.00);
-- Seed first librarian (replace hash: php -r "echo password_hash('admin123', PASSWORD_DEFAULT);")
-- INSERT INTO users (role,full_name,email,password_hash) VALUES
--   ('librarian','Head Librarian','librarian@library.local','<hash-from-command>');
```

Invariants enforced in PHP **inside transactions** (#13/#20):
issue = `INSERT loan` + `UPDATE books SET available_copies=available_copies-1
WHERE id=? AND available_copies>0` (check rowCount=1);
return = set `returned_at`, `fine = max(0, DATEDIFF(returned,due))*fine_per_day`,
increment availability once (only when `returned_at IS NULL`).

Backlog only: `holds(id, book_id, member_id, created_at, status)` (#21),
`reading_list(member_id, book_id, PK both)` (#23).

## Bootstrap 5 pages

**Shared:** `layout/header.php` (navbar), `layout/footer.php`, public vs
member vs librarian menus by `$_SESSION['role']`; `.env`/PDO `config.php`;
flash messages (Bootstrap alerts); JS: catalogue live-search/filter
submit, confirm dialogs, loan due-date preview.

| Area | Pages |
|---|---|
| Public | `index.php` catalogue browse+search+category filter (#12), `book.php` details/availability, `login.php`, `register.php` (#7/#8) |
| Member | `my-loans.php` current + overdue badges (#15), `profile.php` (#10), `reset-password.php` (#14) |
| Librarian | `admin/dashboard.php` counts + overdue list (#15), `admin/books.php` list, `admin/book-add.php` (#11), `admin/book-edit.php` (#17), `admin/members.php`, `admin/loans.php` issue (#13) / return (#20), `admin/overdue.php`, `admin/export.php` CSV (#18), `admin/settings.php` loan rules (#10) |

Seed demo data in #19: librarian account, 2 members, 5 sample books,
1 overdue loan — so the Sprint Review demo works without manual setup.
