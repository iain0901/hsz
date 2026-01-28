<?php
// FAQ 列表頁
$pageTitle = "FAQ / 反詐騙知識庫 - 竹城盾";
include 'includes/navbar.php';

// 讀取FAQ資料
$faqData = json_decode(file_get_contents(__DIR__ . '/data/faq.json'), true);
$faqs = $faqData['faqs'] ?? [];
$categories = $faqData['categories'] ?? [];

// 搜尋功能
$searchKeyword = isset($_GET['search']) ? trim($_GET['search']) : '';
$selectedCategory = isset($_GET['category']) ? trim($_GET['category']) : '';

if ($searchKeyword) {
  $faqs = array_filter($faqs, function($faq) use ($searchKeyword) {
    return stripos($faq['question'], $searchKeyword) !== false || 
           stripos($faq['summary'], $searchKeyword) !== false;
  });
}

if ($selectedCategory) {
  $faqs = array_filter($faqs, function($faq) use ($selectedCategory) {
    return $faq['category'] === $selectedCategory;
  });
}

// 熱門問題（取前5個）
$popularFaqs = array_slice($faqs, 0, 5);
?>

<main class="main-content">
  <div class="container">
    
    <!-- 頁面標題 -->
    <div class="page-header">
      <h1 class="page-title">FAQ / 反詐騙知識庫</h1>
      <p class="page-subtitle">學習防詐技巧，了解常見詐騙手法</p>
    </div>

    <!-- 搜尋框 -->
    <div class="search-section">
      <form method="GET" action="faq.php" class="search-form">
        <input 
          type="text" 
          name="search" 
          class="search-input" 
          placeholder="搜尋問題..." 
          value="<?php echo htmlspecialchars($searchKeyword); ?>"
        >
        <button type="submit" class="search-btn">搜尋</button>
        <?php if ($searchKeyword || $selectedCategory): ?>
          <a href="faq.php" class="search-clear">清除</a>
        <?php endif; ?>
      </form>
    </div>

    <!-- 分類按鈕 -->
    <div class="category-buttons">
      <a href="faq.php" class="category-btn <?php echo !$selectedCategory ? 'active' : ''; ?>">
        全部
      </a>
      <?php foreach ($categories as $cat): ?>
        <a href="faq.php?category=<?php echo urlencode($cat['id']); ?>" 
           class="category-btn <?php echo $selectedCategory === $cat['id'] ? 'active' : ''; ?>">
          <?php echo htmlspecialchars($cat['name']); ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- 熱門問題 -->
    <?php if (empty($searchKeyword) && empty($selectedCategory) && !empty($popularFaqs)): ?>
      <div class="popular-section">
        <h2 class="section-title">🔥 熱門問題</h2>
        <div class="faq-list">
          <?php foreach ($popularFaqs as $faq): ?>
            <div class="faq-card">
              <h3 class="faq-question">
                <a href="faq-detail.php?id=<?php echo $faq['id']; ?>">
                  <?php echo htmlspecialchars($faq['question']); ?>
                </a>
              </h3>
              <p class="faq-summary"><?php echo htmlspecialchars($faq['summary']); ?></p>
              <div class="faq-meta">
                <span class="faq-category"><?php echo htmlspecialchars($faq['categoryName']); ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- FAQ 列表 -->
    <div class="faq-section">
      <h2 class="section-title">
        <?php echo $searchKeyword ? '搜尋結果' : ($selectedCategory ? '分類問題' : '所有問題'); ?>
      </h2>
      <div class="faq-list">
        <?php if (empty($faqs)): ?>
          <div class="empty-state">
            <p>找不到符合條件的問題</p>
            <a href="faq.php" class="btn btn-primary">查看所有問題</a>
          </div>
        <?php else: ?>
          <?php foreach ($faqs as $faq): ?>
            <div class="faq-card">
              <h3 class="faq-question">
                <a href="faq-detail.php?id=<?php echo $faq['id']; ?>">
                  <?php echo htmlspecialchars($faq['question']); ?>
                </a>
              </h3>
              <p class="faq-summary"><?php echo htmlspecialchars($faq['summary']); ?></p>
              <div class="faq-meta">
                <span class="faq-category"><?php echo htmlspecialchars($faq['categoryName']); ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </div>
</main>

<?php include 'includes/footer.php'; ?>

