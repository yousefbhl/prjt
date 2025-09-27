<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

try {
    // Get featured cars (cars with status 'available' and some basic criteria)
    $sql = "SELECT id, make, model, year, price, mileage, transmission, fuel_type, 
            CASE 
                WHEN image_url IS NOT NULL AND image_url != '' THEN image_url
                ELSE CONCAT('https://via.placeholder.com/400x250/1e3a8a/ffffff?text=', REPLACE(CONCAT(make, ' ', model), ' ', '+'))
            END as image_url
            FROM cars 
            WHERE status = 'available' 
            ORDER BY created_at DESC 
            LIMIT 6";
    
    $stmt = $pdo->query($sql);
    $cars = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'cars' => $cars
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error loading featured cars',
        'error' => $e->getMessage()
    ]);
}
?>
