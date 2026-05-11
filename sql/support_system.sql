-- VB Support Ticket System Database
CREATE DATABASE IF NOT EXISTS vb_support;
USE vb_support;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('employee','helpdesk','support','hr','admin') DEFAULT 'employee',
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id VARCHAR(20) UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    category ENUM('H/W (Hardware)','Software','Operations','HR','Email','Network') NOT NULL,
    priority ENUM('Low','Medium','High','Critical') NOT NULL,
    status ENUM('Open','Assigned','Rejected','In Progress','Resolved','Closed') DEFAULT 'Open',
    submitted_by INT NOT NULL,
    assigned_to INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (submitted_by) REFERENCES users(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id)
);

CREATE TABLE ticket_levels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    level TINYINT NOT NULL COMMENT '1=Creation,2=Review,3=Resolution,4=Closure',
    assign_to INT DEFAULT NULL,
    internal_notes TEXT,
    remarks TEXT,
    resolution_details TEXT,
    attachments TEXT,
    priority ENUM('Low','Medium','High','Critical') DEFAULT NULL,
    status_update VARCHAR(100),
    submitted_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id),
    FOREIGN KEY (assign_to) REFERENCES users(id),
    FOREIGN KEY (submitted_by) REFERENCES users(id)
);

-- Sample users (password: password123)
INSERT INTO users (name, email, password, role) VALUES
('John Doe', 'john@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee'),
('Sarah Wilson', 'sarah@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee'),
('Michael Brown', 'michael@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee'),
('Emily Davis', 'emily@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee'),
('James Taylor', 'james@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee'),
('Linda Martinez', 'linda@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee'),
('Robert Johnson', 'robert@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee'),
('Alex Morgan', 'alex@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'support'),
('Priya Sharma', 'priya@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'support'),
('David Lee', 'david@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'support'),
('HR Admin', 'hradmin@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hr'),
('Helpdesk Admin', 'helpdesk@vb.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'helpdesk');

-- Sample tickets
INSERT INTO tickets (ticket_id, title, description, category, priority, status, submitted_by, assigned_to) VALUES
('TK-1001','Laptop not powering on','My laptop does not turn on since morning. No lights or sound.',  'H/W (Hardware)', 'High', 'Open', 1, 8),
('TK-1002','Email not syncing','Outlook emails not syncing for 2 hours.', 'Email', 'Medium', 'In Progress', 2, 9),
('TK-1003','Printer not working','Office printer gives error on every print job.', 'H/W (Hardware)', 'High', 'In Progress', 3, 10),
('TK-1004','Software installation','Need MS Office installed on new laptop.', 'Software', 'Low', 'Resolved', 4, 9),
('TK-1005','Network connectivity issue','Cannot connect to office WiFi.', 'Network', 'High', 'Resolved', 5, 8),
('TK-1006','Access to shared folder','Need access to Finance shared folder.', 'HR', 'Medium', 'Closed', 6, 10),
('TK-1007','Password reset request','Forgot domain password, need reset.', 'HR', 'Low', 'Closed', 7, 9);
