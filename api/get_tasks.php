<?php

// Setup database and set content type to JSON
require_once(__DIR__ . "/../init.php");
header("Content-Type: application/json");

// Ensure authenticated
if (!is_authenticated()) {
    echo json_encode([
        "ok" => false,
        "error" => ["message" => "User must be logged in."],
    ]);
    return;
}

// Ensure GET method
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    echo json_encode([
        "ok" => false,
        "error" => ["message" => "GET request is required."],
    ]);
    return;
}

// Get all tasks
try {
    $select_all_tasks_query = "SELECT 
                                T1.id AS id,
                                T1.username AS username,
                                T1.name AS name,
                                T1.progress AS progress,
                                T1.todo_date AS todo_date,
                                T1.description AS description,
                                T2.name AS dependent_name
                            FROM 
                                Task AS T1 
                                LEFT JOIN Task AS T2
                                ON T1.dependent_on_id = T2.id
                            WHERE 
                                T1.username = :username
                            ORDER BY 
                                CASE 
                                    WHEN T1.progress = 'Completed' THEN 1
                                    ELSE 0
                                END, T1.todo_date";

    $stmt = $pdo->prepare($select_all_tasks_query);
    $stmt->bindParam(":username", $_SESSION["username"], PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    echo json_encode([
        "ok" => false,
        "result" => [],
        "error" => [
            "scope" => "An error occurred while trying to retrieve tasks.",
            "message" => "Unable to load tasks. Please try again later."
        ],
    ]);
    return;
}

// Return retrieved tasks
echo json_encode([
    "ok" => true,
    "result" => $result,
    "error" => "",
]);
