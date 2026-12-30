-- Cloudflare D1 (SQLite) Schema
-- Employee and Visitor Gate Pass Logging System
-- Note: Do NOT wrap in BEGIN TRANSACTION / COMMIT; Cloudflare D1 manages transactions automatically.

CREATE TABLE IF NOT EXISTS department_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL UNIQUE,
  description TEXT NOT NULL DEFAULT '',
  status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS designation_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL UNIQUE,
  description TEXT NOT NULL DEFAULT '',
  status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS employee_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  employee_code TEXT NOT NULL UNIQUE,
  department_id INTEGER DEFAULT NULL,
  designation_id INTEGER DEFAULT NULL,
  fullname TEXT NOT NULL,
  status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (department_id) REFERENCES department_list(id) ON DELETE SET NULL,
  FOREIGN KEY (designation_id) REFERENCES designation_list(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS employee_meta (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  employee_id INTEGER NOT NULL,
  meta_field TEXT NOT NULL,
  meta_value TEXT NOT NULL DEFAULT '',
  FOREIGN KEY (employee_id) REFERENCES employee_list(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS logs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  employee_id INTEGER NOT NULL,
  type INTEGER NOT NULL DEFAULT 1 CHECK (type IN (1, 2)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (employee_id) REFERENCES employee_list(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS system_info (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  meta_field TEXT NOT NULL UNIQUE,
  meta_value TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  firstname TEXT NOT NULL,
  middlename TEXT DEFAULT NULL,
  lastname TEXT NOT NULL,
  username TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  avatar TEXT DEFAULT NULL,
  last_login TEXT DEFAULT NULL,
  type INTEGER NOT NULL DEFAULT 2 CHECK (type IN (1, 2)),
  date_added TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS user_meta (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  meta_field TEXT NOT NULL,
  meta_value TEXT NOT NULL DEFAULT '',
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS visitor_logs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  contact TEXT NOT NULL DEFAULT '',
  address TEXT NOT NULL DEFAULT '',
  purpose TEXT NOT NULL DEFAULT '',
  type INTEGER NOT NULL DEFAULT 1 CHECK (type IN (1, 2)),
  date_created TEXT NOT NULL DEFAULT (datetime('now'))
);

-- Indexes
CREATE INDEX IF NOT EXISTS idx_employee_department ON employee_list(department_id);
CREATE INDEX IF NOT EXISTS idx_employee_designation ON employee_list(designation_id);
CREATE INDEX IF NOT EXISTS idx_employee_status ON employee_list(status);
CREATE INDEX IF NOT EXISTS idx_employee_meta_emp ON employee_meta(employee_id);
CREATE INDEX IF NOT EXISTS idx_logs_employee ON logs(employee_id);
CREATE INDEX IF NOT EXISTS idx_logs_date_created ON logs(date_created);
CREATE INDEX IF NOT EXISTS idx_visitor_logs_date_created ON visitor_logs(date_created);
CREATE INDEX IF NOT EXISTS idx_user_meta_user ON user_meta(user_id);

-- Seed Data (idempotent with INSERT OR IGNORE)
INSERT OR IGNORE INTO department_list (id, name, description, status, date_created, date_updated) VALUES
  (1, 'IT Department', 'Information Technology Department', 1, '2026-12-20 09:00:00', '2026-12-20 09:00:00'),
  (2, 'HR Department', 'Human Resource Department', 1, '2026-12-20 09:05:00', '2026-12-20 09:05:00'),
  (3, 'Accounting and Finance', 'Accounting and Finance Department', 1, '2026-12-20 09:10:00', '2026-12-20 09:10:00'),
  (4, 'Marketing Department', 'Marketing Department', 1, '2026-12-20 09:15:00', '2026-12-20 09:15:00');

INSERT OR IGNORE INTO designation_list (id, name, description, status, date_created, date_updated) VALUES
  (1, 'Department Head', 'Head of the Department', 1, '2026-12-20 09:20:00', '2026-12-20 09:20:00'),
  (2, 'Sr. Web Developer', 'Senior Web Developer', 1, '2026-12-20 09:21:00', '2026-12-20 09:21:00'),
  (3, 'Jr. Web Developer', 'Junior Web Developer', 1, '2026-12-20 09:22:00', '2026-12-20 09:22:00'),
  (4, 'Technical Project Manager', 'Technical Project Manager', 1, '2026-12-20 09:23:00', '2026-12-20 09:23:00'),
  (5, 'Project Manager', 'Project Manager', 1, '2026-12-20 09:24:00', '2026-12-20 09:24:00'),
  (6, 'Senior Manager IT', 'Senior Manager IT', 1, '2026-12-20 09:25:00', '2026-12-20 09:25:00'),
  (7, 'Accounting and Finance Manager', 'Accounting and Finance Manager', 1, '2026-12-20 09:26:00', '2026-12-20 09:26:00'),
  (8, 'Accounting and Finance Staff', 'Accounting and Finance Staff', 1, '2026-12-20 09:27:00', '2026-12-20 09:27:00'),
  (9, 'Graphic Designer', 'Graphic Designer', 1, '2026-12-20 09:28:00', '2026-12-20 09:28:00'),
  (10, 'Social Media Manager', 'Social Media Manager', 1, '2026-12-20 09:29:00', '2026-12-20 09:29:00'),
  (11, 'Marketing Manager', 'Marketing Manager', 1, '2026-12-20 09:30:00', '2026-12-20 09:30:00'),
  (12, 'HR Manager', 'HR Manager', 1, '2026-12-20 09:31:00', '2026-12-20 09:31:00'),
  (13, 'HR Office Clerk', 'HR Office Clerk', 1, '2026-12-20 09:32:00', '2026-12-20 09:32:00'),
  (14, 'HR Office Staff', 'HR Office Staff', 1, '2026-12-20 09:33:00', '2026-12-20 09:33:00');

INSERT OR IGNORE INTO employee_list (id, employee_code, department_id, designation_id, fullname, status, date_created, date_updated) VALUES
  (1, '2026-0001', 1, 2, 'Smith, Johnny D', 1, '2026-12-21 10:30:00', '2026-12-21 10:30:00'),
  (2, '2026-0002', 2, 12, 'Blake, Claire C', 1, '2026-12-21 10:45:00', '2026-12-21 10:45:00');

INSERT OR IGNORE INTO employee_meta (id, employee_id, meta_field, meta_value) VALUES
  (1, 1, 'lastname', 'Smith'),
  (2, 1, 'firstname', 'Johnny'),
  (3, 1, 'middlename', 'D'),
  (4, 1, 'gender', 'Male'),
  (5, 1, 'dob', '1997-06-23'),
  (6, 1, 'contact', '09546699871'),
  (7, 1, 'address', '42 Tech Park Avenue, Sector 5'),
  (8, 1, 'email', 'jsmith@sample.com'),
  (9, 2, 'lastname', 'Blake'),
  (10, 2, 'firstname', 'Claire'),
  (11, 2, 'middlename', 'C'),
  (12, 2, 'gender', 'Female'),
  (13, 2, 'dob', '1997-10-14'),
  (14, 2, 'contact', '09123456789'),
  (15, 2, 'address', '18 Corporate Plaza, Main Road'),
  (16, 2, 'email', 'cblake@sample.com');

INSERT OR IGNORE INTO logs (id, employee_id, type, date_created) VALUES
  (1, 2, 1, '2026-12-29 09:05:12'),
  (2, 1, 1, '2026-12-29 09:12:36'),
  (3, 1, 2, '2026-12-29 17:45:10'),
  (4, 2, 2, '2026-12-29 18:02:48'),
  (5, 1, 1, '2026-12-30 09:01:22'),
  (6, 2, 1, '2026-12-30 09:18:05');

INSERT OR IGNORE INTO system_info (id, meta_field, meta_value) VALUES
  (1, 'name', 'Employee and Visitor Gate Pass Logging System'),
  (2, 'short_name', 'EVGPLS'),
  (3, 'logo', 'uploads/logo-1635986546.png'),
  (4, 'user_avatar', 'dist/img/no-image-available.png'),
  (5, 'cover', 'uploads/cover-1635986546.png');

-- Seeded accounts (bcrypt password hashes):
-- admin  / admin123  (type = 1, Administrator)
-- cblake / cblake123 (type = 1, Administrator)
-- jsmith / jsmith123 (type = 2, Staff)
INSERT OR IGNORE INTO users (id, firstname, middlename, lastname, username, password, avatar, last_login, type, date_added, date_updated) VALUES
  (1, 'Administrator', NULL, 'Admin', 'admin', '$2y$10$1mbX8xTKaCcBDalPelyfM.unJxY/xeDDYluC1MsHyAfSAbMclUJsK', 'uploads/avatar-1.png', NULL, 1, '2026-12-20 08:00:00', '2026-12-20 08:00:00'),
  (2, 'Claire', NULL, 'Blake', 'cblake', '$2y$10$r3doFSgSbVdiZEsZIAO.QeiurZqkWP5ibNnN4Kc5V/xpnICtcgwWK', 'uploads/avatar-11.png', NULL, 1, '2026-12-20 08:05:00', '2026-12-20 08:05:00'),
  (3, 'John', NULL, 'Smith', 'jsmith', '$2y$10$gbLh6LnjpPIc5JDv6UAKXeFN0kyPSOdDvqyCsKawFgILp93txAZ4C', 'uploads/avatar-13.png', NULL, 2, '2026-12-20 08:10:00', '2026-12-20 08:10:00');

INSERT OR IGNORE INTO visitor_logs (id, name, contact, address, purpose, type, date_created) VALUES
  (1, 'Mike Williams', '0912365469', '25 Oak Street', 'Invited to attend a project review meeting.', 1, '2026-12-29 10:14:22'),
  (2, 'Mike Williams', '0912365469', '25 Oak Street', 'Project review meeting completed.', 2, '2026-12-29 12:30:54'),
  (3, 'Samantha Jane Lou', '0985566445', '88 Maple Avenue', 'Vendor delivery and invoice submission.', 1, '2026-12-30 11:14:45'),
  (4, 'Samantha Jane Lou', '0985566445', '88 Maple Avenue', 'Vendor delivery completed.', 2, '2026-12-30 12:05:16');
