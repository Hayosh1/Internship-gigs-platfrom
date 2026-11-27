-- Remote Internship & Micro-Gig Platform
-- Database schema + sample data
-- Import this file into an EMPTY database in phpMyAdmin (database name: internship_db)
-- All sample accounts use the password: 123456

SET NAMES utf8mb4;

-- Drop in this order so re-importing the file always works
DROP TABLE IF EXISTS saved_posts;
DROP TABLE IF EXISTS proposals;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS users;

-- ------------------------------------------------------------
-- users: admin, company and candidate accounts (role column)
-- ------------------------------------------------------------
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    first_name    VARCHAR(50)  NOT NULL,
    last_name     VARCHAR(50)  NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    phone         VARCHAR(20)  NULL,
    profile_image VARCHAR(255) NULL,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,
    role          ENUM('admin','company','candidate') NOT NULL,
    company_name  VARCHAR(100) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- posts: internship / gig posts created by companies
-- ------------------------------------------------------------
CREATE TABLE posts (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    company_id  INT NOT NULL,
    title       VARCHAR(150) NOT NULL,
    gig_type    ENUM('fixed','hourly') NOT NULL,
    budget      DECIMAL(10,2) NOT NULL,
    description TEXT NOT NULL,
    status      ENUM('pending','approved','rejected','closed') NOT NULL DEFAULT 'pending',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- proposals: candidates apply to a post
-- ------------------------------------------------------------
CREATE TABLE proposals (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    post_id      INT NOT NULL,
    candidate_id INT NOT NULL,
    message      TEXT NOT NULL,
    status       ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
    submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY one_proposal_per_post (post_id, candidate_id),
    FOREIGN KEY (post_id)      REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- saved_posts: posts a candidate saved (many-to-many)
-- ------------------------------------------------------------
CREATE TABLE saved_posts (
    user_id INT NOT NULL,
    post_id INT NOT NULL,
    PRIMARY KEY (user_id, post_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Sample data (password for every account is 123456, stored hashed)
-- ------------------------------------------------------------
INSERT INTO users (id, first_name, last_name, email, phone, username, password, role, company_name) VALUES
(1, 'Admin',   'User',  'admin@example.com',   '01000000001', 'admin',      '$2y$10$zFsR9yZhfnqCYB/XyMSOq.4IReP1fWCtKbzUsPH5tBoAwMN8JAzFe', 'admin',     NULL),
(2, 'Sara',    'Ali',   'techco@example.com',  '01000000002', 'techco',     '$2y$10$zFsR9yZhfnqCYB/XyMSOq.4IReP1fWCtKbzUsPH5tBoAwMN8JAzFe', 'company',   'TechCo'),
(3, 'Omar',    'Hany',  'designhub@example.com','01000000003','designhub',  '$2y$10$zFsR9yZhfnqCYB/XyMSOq.4IReP1fWCtKbzUsPH5tBoAwMN8JAzFe', 'company',   'DesignHub'),
(4, 'Mona',    'Samir', 'mona@example.com',    '01000000004', 'mona',       '$2y$10$zFsR9yZhfnqCYB/XyMSOq.4IReP1fWCtKbzUsPH5tBoAwMN8JAzFe', 'candidate', NULL),
(5, 'Karim',   'Adel',  'karim@example.com',   '01000000005', 'karim',      '$2y$10$zFsR9yZhfnqCYB/XyMSOq.4IReP1fWCtKbzUsPH5tBoAwMN8JAzFe', 'candidate', NULL);

INSERT INTO posts (id, company_id, title, gig_type, budget, description, status) VALUES
(1, 2, 'PHP Backend Intern',        'fixed',  3000.00, 'Help build REST APIs with PHP and MySQL.',        'approved'),
(2, 2, 'Landing Page Gig',          'fixed',  1500.00, 'Build a responsive landing page in HTML and CSS.', 'approved'),
(3, 2, 'Data Entry (waiting)',      'hourly',   80.00, 'Enter data into a spreadsheet. Waiting for admin.', 'pending'),
(4, 3, 'Logo Design',               'fixed',  1000.00, 'Design a simple logo for a startup.',              'approved'),
(5, 3, 'Social Media Assistant',    'hourly',  100.00, 'Schedule and publish posts for 4 weeks.',          'rejected');

INSERT INTO proposals (id, post_id, candidate_id, message, status) VALUES
(1, 1, 4, 'I know PHP and MySQL and I am available full time.', 'pending'),
(2, 1, 5, 'I built a small MVC project in my course.',          'pending'),
(3, 2, 4, 'I can finish this in one week.',                     'pending'),
(4, 4, 5, 'I have a design portfolio I can share.',             'pending');

INSERT INTO saved_posts (user_id, post_id) VALUES
(4, 4),
(5, 1),
(5, 2);
