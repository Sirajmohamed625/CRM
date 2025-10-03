

-- 2. Create Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','team','freelancer') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 3. Insert Sample Users
-- Passwords are hashed: "admin123", "team123", "freelancer123"
INSERT INTO users (name, email, password, role) VALUES
('King Siraj', 'king@crm.com', '$2y$10$R3dxqZ2wNqz0yZYk/9dOiOsdgl6cF/M2yZ7XhCgJpl2prnnh6pW5u', 'admin'),
('Umar', 'umar@crm.com', '$2y$10$g1Mn3x2rCgGfF1ZlK4t5xe6/3Qm3V8Zf4tXzHL4N0xy0pYFZx1vG6', 'team'),
('Shaza', 'shaza@crm.com', '$2y$10$QwLxYk6pN9G7H8r1a2B3Ce7bH0P3RjXyF6Tz4Yp6UqM7s1V8nA4yW', 'freelancer');

-- 4. Create Leads Table
CREATE TABLE leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    status ENUM('new','contacted','converted','lost') DEFAULT 'new',
    assigned_to INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- 5. Insert Sample Leads
INSERT INTO leads (name, email, phone, status, assigned_to) VALUES
('Ali Ahmed', 'ali@email.com', '1234567890', 'new', 2),
('Sara Khan', 'sara@email.com', '0987654321', 'contacted', 3);

-- 6. Create Contacts Table
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lead_id INT,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE
);

-- 7. Insert Sample Contacts
INSERT INTO contacts (lead_id, name, email, phone) VALUES
(1, 'Ali Ahmed', 'ali@email.com', '1234567890'),
(2, 'Sara Khan', 'sara@email.com', '0987654321');

-- 8. Create Deals Table
CREATE TABLE deals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact_id INT,
    title VARCHAR(100),
    value DECIMAL(10,2),
    stage ENUM('new','negotiation','won','lost') DEFAULT 'new',
    assigned_to INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- 9. Insert Sample Deals
INSERT INTO deals (contact_id, title, value, stage, assigned_to) VALUES
(1, 'Website Design', 1500.00, 'new', 2),
(2, 'SEO Service', 800.00, 'negotiation', 3);

-- 10. Create Tasks Table
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    description TEXT,
    assigned_to INT,
    status ENUM('pending','in_progress','completed') DEFAULT 'pending',
    due_date DATE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- 11. Insert Sample Tasks
INSERT INTO tasks (title, description, assigned_to, status, due_date) VALUES
('Call Ali Ahmed', 'Follow up on lead', 2, 'pending', '2025-10-05'),
('Prepare SEO proposal', 'Send SEO proposal to Sara', 3, 'in_progress', '2025-10-06');
