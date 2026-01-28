<?php
// 處理回報表單（簡易版本，僅示範）
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $groupName = isset($_POST['group_name']) ? trim($_POST['group_name']) : '';
  $groupDescription = isset($_POST['group_description']) ? trim($_POST['group_description']) : '';
  $suspiciousReasons = isset($_POST['suspicious_reasons']) ? trim($_POST['suspicious_reasons']) : '';
  $contactEmail = isset($_POST['contact_email']) ? trim($_POST['contact_email']) : '';
  $groupId = isset($_POST['group_id']) ? intval($_POST['group_id']) : 0;

  // 這裡可以將資料存入資料庫或發送郵件
  // 目前僅做簡單的示範處理

  $message = "感謝您的回報！我們已收到您提供的資訊。\n\n";
  $message .= "群組名稱：" . htmlspecialchars($groupName) . "\n";
  $message .= "回報時間：" . date('Y-m-d H:i:s') . "\n\n";
  $message .= "我們會盡快處理您的回報。";
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>回報成功 - 竹城盾</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <?php include 'includes/navbar.php'; ?>
  
  <main class="main-content">
    <div class="container">
      <div class="page-header">
        <h1 class="page-title">回報成功</h1>
      </div>

      <div class="success-message">
        <div class="success-icon">✓</div>
        <p class="success-text"><?php echo nl2br(htmlspecialchars($message)); ?></p>
        <div class="success-actions">
          <a href="groups.php" class="btn btn-primary">返回群組列表</a>
          <a href="index.php" class="btn btn-secondary">返回首頁</a>
        </div>
      </div>
    </div>
  </main>

  <?php include 'includes/footer.php'; ?>
</body>
</html>

