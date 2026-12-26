<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../database.inc.php';

$role = $argv[1] ?? '';
$login = $argv[2] ?? '';
if (!in_array($role, ['admin', 'customer'], true) ||
    !preg_match('/^[a-zA-Z0-9_]{3,24}$/D', $login)) {
    fwrite(STDERR, "Usage: php tools/create-account.php admin|customer LOGIN\n");
    exit(1);
}
$email = $login . '@example.invalid';
$isAdmin = $role === 'admin';
$identity = $isAdmin ? $login : $email;
$check = $con->prepare($isAdmin ?
    'SELECT id FROM admin WHERE username=?' :
    'SELECT id FROM user WHERE email=?');
$check->bind_param('s', $identity);
$check->execute();
if ($check->get_result()->num_rows) {
    fwrite(STDERR, "Account already exists. No changes made.\n");
    exit(1);
}
// Generate a unique local password. No secret is passed in shell arguments.
$password = bin2hex(random_bytes(16));
if ($isAdmin) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $con->prepare('INSERT INTO admin(name,username,password,email) VALUES(?,?,?,?)');
    $stmt->bind_param('ssss', $login, $login, $hash, $email);
} else {
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $referral = bin2hex(random_bytes(8));
    $stmt = $con->prepare("INSERT INTO user(name,email,mobile,password,status,email_verify,rand_str,referral_code,from_referral_code,added_on) VALUES(?,?,'',?,1,1,'',?,'',NOW())");
    $stmt->bind_param('ssss', $login, $email, $hash, $referral);
}
$stmt->execute();
echo "Local login: $identity\nGenerated password: $password\n";
