-- Users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'patient') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Patients table
CREATE TABLE IF NOT EXISTS patients (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    age INT,
    medical_history TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Doctors table
CREATE TABLE IF NOT EXISTS doctors (
    doctor_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    available_days VARCHAR(255), -- Comma separated days e.g. "Mon,Tue,Wed"
    working_hours_start TIME,
    working_hours_end TIME
);

-- Appointments table
CREATE TABLE IF NOT EXISTS appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id) ON DELETE CASCADE
);

-- Seed data for Doctors
INSERT INTO doctors (full_name, specialization, phone, email, available_days, working_hours_start, working_hours_end) VALUES
('Dr. Sanduk Ruit', 'Ophthalmology', '9841234567', 'sanduk.ruit@gmail.com', 'Mon,Wed,Fri', '09:00:00', '17:00:00'),
('Dr. Bhagwan Koirala', 'Cardiology', '9801234567', 'bhagwan.k@gmail.com', 'Tue,Thu,Sat', '10:00:00', '16:00:00');
 
-- Seed data for Admin User
-- Username: admin, Password: password
INSERT INTO users (username, email, password_hash, role) VALUES 
('admin', 'admin@clinic.com', '$2y$10$qkOwlpxuWJGMRzdocu89dOY9V.ZhS9aVtv7pRpy3zrWN9BKxdFEjW', 'admin');
