<?php
// 聯絡我們頁面
$pageTitle = "聯絡我們 - 竹城盾";
include 'includes/navbar.php';
?>

<main class="main-content">
  <div class="container">
    
    <div class="page-header">
      <h1 class="page-title">聯絡我們</h1>
      <p class="page-subtitle">如有任何問題或建議，歡迎與我們聯繫</p>
    </div>

    <div class="contact-section">
      <div class="contact-info">
        <h2 class="section-title">聯絡方式</h2>
        
        <div class="contact-item">
          <h3 class="contact-label">📧 電子郵件</h3>
          <p class="contact-value">
            <a href="mailto:contact@zhuchengdun.gov.tw">contact@zhuchengdun.gov.tw</a>
          </p>
        </div>

        <div class="contact-item">
          <h3 class="contact-label">📞 緊急聯絡</h3>
          <p class="contact-value">
            若懷疑遇到詐騙，請立即撥打<br>
            <a href="tel:165" class="btn btn-danger" style="margin-top: 1rem;">165 反詐騙專線</a>
          </p>
        </div>

        <div class="contact-item">
          <h3 class="contact-label">⏰ 服務時間</h3>
          <p class="contact-value">週一至週五 09:00 - 18:00</p>
        </div>
      </div>

      <div class="warning-box">
        <div class="warning-icon">⚠️</div>
        <div class="warning-content">
          <h3 class="warning-title">重要提醒</h3>
          <p class="warning-text">
            本平台僅提供公開資訊彙整與反詐騙教育，不提供投資建議。
            若您懷疑遇到詐騙，請立即撥打 <a href="tel:165" class="warning-link">165 反詐騙專線</a>。
          </p>
        </div>
      </div>
    </div>

  </div>
</main>

<?php include 'includes/footer.php'; ?>

