<?php
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');
require __DIR__.'/database.inc.php';
$token = $_GET['token'] ?? '';
if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) {
    http_response_code(400);
    exit('Invalid link.');
}
$digest = hash('sha256', $token);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if (!is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
        exit('Use a password of 12 to 72 bytes.');
    }
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $con->prepare('UPDATE user SET password=?, reset_digest=NULL, reset_until=NULL WHERE reset_digest=? AND reset_until>UTC_TIMESTAMP() AND status=1 AND email_verify=1');
    $stmt->bind_param('ss', $hash, $digest);
    $stmt->execute();
    exit($stmt->affected_rows === 1 ? 'Password updated. Sign in again.' : 'Invalid or expired link.');
}
?>
<!doctype html>
<html lang="en">
<meta charset="utf-8">
<title>Reset password</title>
<form method="post">
    <label>New password <input type="password" name="password" autocomplete="new-password" required minlength="12" maxlength="72"></label>
    <button>Set password</button>
</form>
</html>
