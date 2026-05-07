CREATE TABLE bookings (
id INT AUTO_INCREMENT PRIMARY KEY,
pickup VARCHAR(255),
drop_location VARCHAR(255),
vehicle VARCHAR(50),
passengers INT,
distance_km FLOAT,
fare INT,
payment VARCHAR(50),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);