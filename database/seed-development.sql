-- Synthetic department choices for the local admissions test workflow only.
-- Replace these with institution-approved department data before any real use.
INSERT IGNORE INTO department (department_id, department_name) VALUES
    (9001, 'Demo - Computer Science'),
    (9002, 'Demo - Commerce'),
    (9003, 'Demo - Mathematics');
