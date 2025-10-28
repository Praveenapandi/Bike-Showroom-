<?php
// Include database connection
include 'Connectiondb.php';

// Set headers for JSON response
header('Content-Type: application/json');

try {
    // Query to fetch parts data
    $sql = "SELECT part_no, description, category, mrp FROM spare_parts ORDER BY part_no";
    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $parts = array();
    
    // Fetch all parts data
    while ($row = $result->fetch_assoc()) {
        $parts[] = $row;
    }

    // Return JSON response
    echo json_encode($parts);
    
} catch (Exception $e) {
    // Return error response
    http_response_code(500);
    echo json_encode(array("error" => $e->getMessage()));
}

// Close connection
$conn->close();
?>