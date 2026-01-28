<?php
// 回報群組頁面
$pageTitle = "回報群組 - 竹城盾";
include 'includes/navbar.php';

$groupId = isset($_GET['group_id']) ? intval($_GET['group_id']) : 0;
?>

<main class="main-content">
  <div class="container">
    
    <div class="page-header">
      <h1 class="page-title">回報可疑群組</h1>
      <p class="page-subtitle">幫助我們識別可疑投資群組，保護更多民眾</p>
    </div>

    <div class="report-section">
      <div class="report-form-box">
        <form method="POST" action="report-handler.php" class="report-form">
          <input type="hidden" name="group_id" value="<?php echo $groupId; ?>">
          
          <div class="form-group">
            <label for="group_name" class="form-label">群組名稱 *</label>
            <input type="text" id="group_name" name="group_name" class="form-input" required>
          </div>

          <div class="form-group">
            <label for="group_description" class="form-label">群組描述 *</label>
            <textarea id="group_description" name="group_description" class="form-textarea" rows="5" required></textarea>
          </div>

          <div class="form-group">
            <label for="suspicious_reasons" class="form-label">可疑原因 *</label>
            <textarea id="suspicious_reasons" name="suspicious_reasons" class="form-textarea" rows="5" required placeholder="請描述為什麼認為這個群組可疑..."></textarea>
          </div>

          <div class="form-group">
            <label for="contact_email" class="form-label">聯絡信箱（選填）</label>
            <input type="email" id="contact_email" name="contact_email" class="form-input">
            <small class="form-hint">我們不會公開您的信箱，僅用於必要時聯繫</small>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-large">送出回報</button>
            <a href="groups.php" class="btn btn-secondary">取消</a>
          </div>
        </form>
      </div>

      <div class="warning-box">
        <div class="warning-icon">⚠️</div>
        <div class="warning-content">
          <h3 class="warning-title">重要提醒</h3>
          <p class="warning-text">
            如果您已經被詐騙或懷疑被詐騙，請立即撥打 <a href="tel:165" class="warning-link">165 反詐騙專線</a> 或 <a href="tel:110" class="warning-link">110</a> 報案。
            本回報功能僅用於資訊收集，無法處理緊急案件。
          </p>
        </div>
      </div>
    </div>

  </div>
</main>

<?php include 'includes/footer.php'; ?>

