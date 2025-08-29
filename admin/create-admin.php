<?php
// === Database Connection Settings ===
$host = "localhost";        // Change if needed
$dbname = "giveaways-titan";  // Change to your database name
$username = "root";    // Your MySQL username
$password = "";    // Your MySQL password

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // === Admin Credentials ===
    $email = "abdosmt585@gmail.com";
    $plainPassword = "@aqwzsxedc$147258369/Admin,#GiveawaysTitan.com";

    // Hash password securely with Argon2id
    $hashedPassword = password_hash($plainPassword, PASSWORD_ARGON2ID);

    // Insert admin into database
    $stmt = $pdo->prepare("INSERT INTO admin (email, password) VALUES (:email, :password)");
    $stmt->execute([
        ':email' => $email,
        ':password' => $hashedPassword
    ]);

    echo "✅ Admin account created successfully!";
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage();
}
