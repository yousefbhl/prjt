-- Insert sample cars
INSERT INTO cars (make, model, year, price, mileage, color, transmission, fuel_type, status, description, image_url) VALUES
('Toyota', 'Camry', 2022, 25000.00, 15000, 'Silver', 'automatic', 'petrol', 'available', 'Excellent condition, one owner', 'assets/images/cars/camry.jpg'),
('Honda', 'Civic', 2021, 22000.00, 20000, 'Blue', 'automatic', 'petrol', 'available', 'Well maintained, low mileage', 'assets/images/cars/civic.jpg'),
('Tesla', 'Model 3', 2023, 45000.00, 5000, 'White', 'automatic', 'electric', 'available', 'Latest model, autopilot enabled', 'assets/images/cars/tesla.jpg'),
('Ford', 'Mustang', 2022, 35000.00, 12000, 'Red', 'manual', 'petrol', 'available', 'GT model, premium sound system', 'assets/images/cars/mustang.jpg'),
('BMW', 'X5', 2021, 55000.00, 25000, 'Black', 'automatic', 'diesel', 'available', 'Luxury SUV, panoramic roof', 'assets/images/cars/x5.jpg'),
('Hyundai', 'Tucson', 2022, 28000.00, 18000, 'Gray', 'automatic', 'hybrid', 'available', 'Hybrid model, great fuel economy', 'assets/images/cars/tucson.jpg'),
('Mercedes', 'C-Class', 2023, 48000.00, 8000, 'Silver', 'automatic', 'petrol', 'available', 'AMG Line, premium interior', 'assets/images/cars/c-class.jpg'),
('Audi', 'A4', 2022, 42000.00, 15000, 'Blue', 'automatic', 'petrol', 'available', 'Quattro, sport package', 'assets/images/cars/a4.jpg');

-- Insert sample sales staff
INSERT INTO users (username, password, email, full_name, role) VALUES
('john.smith', '$2y$10$8K1p/a0dR1xqM8K3h9z8Xe6Q9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9', 'john.smith@carsales.com', 'John Smith', 'sales'),
('sarah.jones', '$2y$10$8K1p/a0dR1xqM8K3h9z8Xe6Q9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9', 'sarah.jones@carsales.com', 'Sarah Jones', 'sales');

-- Insert sample customers
INSERT INTO users (username, password, email, full_name, role) VALUES
('mike.wilson', '$2y$10$8K1p/a0dR1xqM8K3h9z8Xe6Q9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9', 'mike.wilson@email.com', 'Mike Wilson', 'customer'),
('emma.brown', '$2y$10$8K1p/a0dR1xqM8K3h9z8Xe6Q9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9', 'emma.brown@email.com', 'Emma Brown', 'customer'),
('david.clark', '$2y$10$8K1p/a0dR1xqM8K3h9z8Xe6Q9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9Z9', 'david.clark@email.com', 'David Clark', 'customer');

-- Insert sample sales
INSERT INTO sales (car_id, seller_id, buyer_id, sale_price, sale_date, payment_status) VALUES
(1, 2, 4, 24500.00, DATE_SUB(NOW(), INTERVAL 30 DAY), 'completed'),
(2, 2, 5, 21500.00, DATE_SUB(NOW(), INTERVAL 25 DAY), 'completed'),
(3, 3, 6, 44000.00, DATE_SUB(NOW(), INTERVAL 20 DAY), 'completed'),
(4, 2, 4, 34000.00, DATE_SUB(NOW(), INTERVAL 15 DAY), 'completed'),
(5, 3, 5, 54000.00, DATE_SUB(NOW(), INTERVAL 10 DAY), 'completed'),
(6, 2, 6, 27500.00, DATE_SUB(NOW(), INTERVAL 5 DAY), 'completed');

-- Insert sample appointments
INSERT INTO appointments (car_id, user_id, appointment_date, status, notes) VALUES
(7, 4, DATE_ADD(NOW(), INTERVAL 2 DAY), 'pending', 'Interested in test drive'),
(8, 5, DATE_ADD(NOW(), INTERVAL 3 DAY), 'pending', 'Would like to discuss financing options');

-- Insert sample reviews
INSERT INTO reviews (car_id, user_id, rating, comment) VALUES
(1, 4, 5, 'Excellent car, very satisfied with the purchase'),
(2, 5, 4, 'Great fuel economy, comfortable ride'),
(3, 6, 5, 'Amazing electric vehicle, love the autopilot feature'),
(4, 4, 5, 'Powerful engine, great handling'),
(5, 5, 4, 'Luxurious interior, smooth ride'),
(6, 6, 5, 'Perfect family car, great hybrid system'); 