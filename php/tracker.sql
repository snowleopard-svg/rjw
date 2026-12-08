
CREATE DATABASE IF NOT EXISTS joblistings;
USE joblistings;

CREATE TABLE IF NOT EXISTS applications (
    id BIGINT PRIMARY KEY,
    company VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    location VARCHAR(100) DEFAULT '',
    date_applied DATE NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'applied',
    link VARCHAR(255) DEFAULT '',
    notes TEXT
);


INSERT IGNORE INTO applications (id, company, role, location, date_applied, status, link, notes) VALUES
(1, 'Sample Company', 'Junior Web Developer', 'Toronto, ON', '2026-11-05', 'applied', '', 'Follow up next week.'),
(2, 'Another Company', 'IT Support Intern', 'Remote', '2026-10-28', 'interview', '', 'Interview on Nov 12.');