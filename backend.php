<?php
// search_flights.php
// This file handles flight search requests

// Enable CORS for development
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// For preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

// Get JSON data from request
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Validate input data
if (!$data || !isset($data['origin']) || !isset($data['destination']) || !isset($data['departureDate'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input data']);
    exit();
}

// Database connection
// In a real app, you would use your actual database credentials
$host = 'localhost';
$dbname = 'airline_booking';
$username = 'username';
$password = 'password';

try {
    // In a real app, this would connect to your actual database
    // $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // For demo purposes, we'll generate mock flight data
    $flights = generateFlights($data);
    
    // Return flights as JSON
    echo json_encode($flights);
    
} catch (PDOException $e) {
    // In case of database error, generate mock data
    $flights = generateFlights($data);
    echo json_encode($flights);
}

// Function to generate mock flight data
function generateFlights($searchData) {
    $airlines = ['SkyWave', 'AeroBlue', 'Global Air', 'StarJet', 'Express Airways'];
    $flights = [];
    
    // Generate 3-8 random flights
    $numFlights = rand(3, 8);
    
    for ($i = 0; $i < $numFlights; $i++) {
        // Random departure time (between 6am and 10pm)
        $depHour = rand(6, 22);
        $depMinute = rand(0, 3) * 15;
        
        // Random flight duration (1-5 hours)
        $durationHours = rand(1, 5);
        $durationMinutes = rand(0, 59);
        
        // Calculate arrival time
        $arrHour = $depHour + $durationHours;
        $arrMinute = $depMinute + $durationMinutes;
        
        if ($arrMinute >= 60) {
            $arrHour += 1;
            $arrMinute -= 60;
        }
        
        if ($arrHour >= 24) {
            $arrHour -= 24;
        }
        
        // Format times
        $departureTime = sprintf("%02d:%02d", $depHour, $depMinute);
        $arrivalTime = sprintf("%02d:%02d", $arrHour, $arrMinute);
        
        // Random price based on class
        $basePrice = 0;
        switch($searchData['class']) {
            case 'economy':
                $basePrice = rand(150, 350);
                break;
            case 'business':
                $basePrice = rand(500, 800);
                break;
            case 'first':
                $basePrice = rand(900, 1400);
                break;
            default:
                $basePrice = rand(200, 400);
        }
        
        // Price varies by airline
        $airline = $airlines[array_rand($airlines)];
        $price = $basePrice + ($airline === 'StarJet' ? 50 : 0);
        
        // Create flight object
        $flights[] = [
            'id' => 'FL' . (1000 + $i),
            'airline' => $airline,
            'flightNumber' => substr($airline, 0, 2) . rand(100, 999),
            'origin' => $searchData['origin'],
            'destination' => $searchData['destination'],
            'departureTime' => $departureTime,
            'arrivalTime' => $arrivalTime,
            'duration' => $durationHours + $durationMinutes,];
            ?>