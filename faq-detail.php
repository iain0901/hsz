<?php
// FAQ 詳細頁
$pageTitle = "FAQ 詳細 - 竹城盾";
include 'includes/navbar.php';

// 讀取FAQ資料
$faqData = json_decode(file_get_contents(__DIR__ . '/data/faq.json'), true);
$faqs = $faqData['faqs'] ?? [];

// 取得FAQ ID
$faqId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$faq = null;

foreach ($faqs as $f) {
  if ($f['id'] == $faqId) {
    $faq = $f;
    break;
  }
}

if (!$faq) {
  header('Location: faq.php');
  exit;
}

// 相關問題（同分類的其他問題）
$relatedFaqs = array_filter($faqs, function($f) use ($faq) {
  return $f['category'] === $faq['category'] && $f['id'] != $faq['id'];
});
$relatedFaqs = array_slice($relatedFaqs, 0, 5);
?>

<main class="main-content">
  <div class="container">
    
    <!-- 返回按鈕 -->
    <div class="back-link">
      <a href="faq.php" class="btn btn-secondary">← 返回 FAQ 列表</a>
    </div>

    <!-- FAQ 標題 -->
    <div class="detail-header">
      <div class="faq-category-badge"><?php echo htmlspecialchars($faq['categoryName']); ?></div>
      <h1 class="detail-title"><?php echo htmlspecialchars($faq['question']); ?></h1>
    </div>

    <!-- 重點警語區塊 -->
    <?php if (!empty($faq['warning'])): ?>
      <div class="alert-box alert-danger">
        <div class="alert-icon">⚠️</div>
        <div class="alert-content">
          <h3 class="alert-title">重要警語</h3>
          <p class="alert-text"><?php echo nl2br(htmlspecialchars($faq['warning'])); ?></p>
        </div>
      </div>
    <?php endif; ?>

    <!-- 詳細解說 -->
    <div class="detail-section">
      <h2 class="section-title">詳細說明</h2>
      <div class="section-content">
        <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
      </div>
    </div>

    <!-- 具體建議 -->
    <?php if (!empty($faq['suggestions'])): ?>
      <div class="detail-section">
        <h2 class="section-title">具體建議</h2>
        <ul class="suggestions-list">
          <?php foreach ($faq['suggestions'] as $suggestion): ?>
            <li class="suggestion-item">
              <span class="suggestion-icon">✓</span>
              <span class="suggestion-text"><?php echo htmlspecialchars($suggestion); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- 行動按鈕 -->
    <div class="action-buttons">
      <a href="tel:165" class="btn btn-danger btn-large">
        📞 撥打 165 反詐騙專線
      </a>
    </div>

    <!-- 相關問題 -->
    <?php if (!empty($relatedFaqs)): ?>
      <div class="related-section">
        <h2 class="section-title">相關問題</h2>
        <div class="related-list">
          <?php foreach ($relatedFaqs as $related): ?>
            <div class="related-item">
              <a href="faq-detail.php?id=<?php echo $related['id']; ?>" class="related-link">
                <?php echo htmlspecialchars($related['question']); ?>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</main>

<?php include 'includes/footer.php'; ?>

