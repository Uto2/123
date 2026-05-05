<?php
// ============================================================
//  NinjaVan PH — Password Seeder (NEW SCHEMA)
//  HOW TO USE:
//    1. Import the new SQL schema into phpMyAdmin first
//    2. Visit: http://localhost/ninjavan/seed.php
//    3. DELETE this file after running it
// ============================================================
require_once "config/db.php";

$password = "ninja123";
$hash     = password_hash($password, PASSWORD_DEFAULT);
$updated  = 0;

// USER_ACCOUNT table — all users (shippers + riders)
foreach(['USR00001','USR00002','USR00003','USR00004'] as $id){
    $s = $conn->prepare("UPDATE USER_ACCOUNT SET Usr_Pass=? WHERE Usr_ID=?");
    $s->bind_param("ss", $hash, $id);
    if($s->execute()) $updated++;
}

// ADMIN_ACCOUNT table
$s = $conn->prepare("UPDATE ADMIN_ACCOUNT SET Adm_Pass=? WHERE Adm_ID='ADM00001'");
$s->bind_param("s", $hash);
if($s->execute()) $updated++;
?>
<!DOCTYPE html><html><head><title>Seeder</title>
<style>body{font-family:sans-serif;max-width:640px;margin:60px auto;padding:0 20px}.box{background:#f9f9f9;border:1px solid #e5e7eb;border-radius:12px;padding:32px}h2{color:#e8002d}table{width:100%;border-collapse:collapse;margin-top:20px}th,td{text-align:left;padding:10px 12px;border-bottom:1px solid #e5e7eb;font-size:14px}th{background:#fafafa;font-weight:700}.tag{border-radius:50px;padding:2px 10px;font-size:12px;font-weight:700;color:#fff}.warn{background:#fff3cd;border:1px solid #ffc107;border-radius:8px;padding:14px;margin-top:20px;font-size:13px;color:#856404}</style>
</head><body><div class="box">
<h2>✅ Seeder Done — <?= $updated ?> accounts updated</h2>
<table><thead><tr><th>Email</th><th>Role</th><th>Password</th></tr></thead><tbody>
<tr><td>admin@ninjavan.ph</td><td><span class="tag" style="background:#0d0d0d">Admin</span></td><td>ninja123</td></tr>
<tr><td>staff@ninjavan.ph</td><td><span class="tag" style="background:#e8002d">Staff</span></td><td>ninja123</td></tr>
<tr><td>juan@email.com</td><td><span class="tag" style="background:#2563eb">Shipper</span></td><td>ninja123</td></tr>
<tr><td>maria@email.com</td><td><span class="tag" style="background:#2563eb">Shipper</span></td><td>ninja123</td></tr>
<tr><td>ryo@ninjavan.ph</td><td><span class="tag" style="background:#16a34a">Rider</span></td><td>ninja123</td></tr>
<tr><td>carlo@ninjavan.ph</td><td><span class="tag" style="background:#16a34a">Rider</span></td><td>ninja123</td></tr>
</tbody></table>
<div class="warn">⚠️ <strong>Delete seed.php after running!</strong></div>
<p style="margin-top:20px"><a href="/ninjavan/auth/login.php" style="background:#e8002d;color:#fff;padding:10px 24px;border-radius:50px;text-decoration:none;font-weight:700">Go to Login →</a></p>
</div></body></html>