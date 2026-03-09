<?php

// 1. VARIABLES & ARRAYS
// An array of "raw" user data we want to check
$usersToProcess = [
    ["name" => "Alex_99", "email" => "alex@example.com"],
    ["name" => "Jo", "email" => "invalid-email"], // Too short, bad email
    ["name" => "SuperUser!", "email" => "admin@site.org"] // Invalid character '!'
];

// 2. THE FUNCTION
// This function uses Regular Expressions to validate a user
function validateUser(array $user): array {
    $errors = [];
    
    // 3. REGULAR EXPRESSIONS (Regex)
    // Username: Letters, numbers, underscores only. Length 3-10.
    $namePattern = "/^[a-zA-Z0-9_]{3,10}$/";
    
    // Email: Standard email format check
    $emailPattern = "/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i";

    // 4. CONTROL STRUCTURES (Logic)
    if (!preg_match($namePattern, $user['name'])) {
        $errors[] = "Invalid Username: " . $user['name'];
    }

    if (!preg_match($emailPattern, $user['email'])) {
        $errors[] = "Invalid Email: " . $user['email'];
    }

    return [
        "is_valid" => empty($errors),
        "errors"   => $errors
    ];
}

// 5. THE LOOP (Running the logic)
echo "--- PHP VALIDATION REPORT ---" . PHP_EOL;

foreach ($usersToProcess as $user) {
    $result = validateUser($user);

    if ($result['is_valid']) {
        echo "✅ SUCCESS: {$user['name']} is ready to go!" . PHP_EOL;
    } else {
        echo "❌ FAILED: " . implode(", ", $result['errors']) . PHP_EOL;
    }
}