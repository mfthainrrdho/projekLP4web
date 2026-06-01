<?php
$db = new SQLite3('database/database.sqlite');

// Update role
$db->exec("UPDATE users SET role = 'admin' WHERE email = 'mftuuhh@gmail.com'");

// Tampilkan hasil
$result = $db->query("SELECT id, name, email, role FROM users WHERE email = 'mftuuhh@gmail.com'");
while ($row = $result->fetchArray()) {
    echo "ID: " . $row['id'] . "\n";
    echo "Name: " . $row['name'] . "\n";
    echo "Email: " . $row['email'] . "\n";
    echo "Role: " . $row['role'] . "\n";
}

echo "\n✅ Role berhasil diubah menjadi admin!\n";
?>