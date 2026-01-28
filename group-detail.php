<?php
// 群組詳細頁
$pageTitle = "群組詳細資料 - 竹城盾";
include 'includes/navbar.php';

// 讀取群組資料
$groupsData = json_decode(file_get_contents(__DIR__ . '/data/groups.json'), true);
$groups = $groupsData['groups'] ?? [];

// 取得群組ID
$groupId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$group = null;

foreach ($groups as $g) {
  if ($g['id'] == $groupId) {
    $group = $g;
    break;
  }
}

if (!$group) {
  header('Location: groups.php');
  exit;
}

// 風險等級顏色和文字
$riskConfig = [
  'high' => ['color' => '#D32F2F', 'text' => '高', 'bg' => '#FFEBEE'],
  'medium' => ['color' => '#F57C00', 'text' => '中', 'bg' => '#FFF3E0'],
  'low' => ['color' => '#4CAF50', 'text' => '低', 'bg' => '#E8F5E9']
];
$risk = $riskConfig[$group['riskLevel'] ?? 'high'];

// 群組類型名稱
$typeNames = [
  'stock' => '股票',
  'crypto' => '虛擬貨幣',
  'futures' => '期貨',
  'unknown' => '不明'
];
?>

<main class="main-content">
  <div class="container">
    
    <!-- 返回按鈕 -->
    <div class="back-link">
      <a href="groups.php" class="btn btn-secondary">← 返回群組列表</a>
    </div>

    <!-- 群組標題 -->
    <div class="detail-header">
      <h1 class="detail-title"><?php echo htmlspecialchars($group['name']); ?></h1>
      <div class="detail-badges">
        <span class="group-type-badge type-<?php echo htmlspecialchars($group['type']); ?>">
          <?php echo $typeNames[$group['type']] ?? '不明'; ?>
        </span>
        <span class="risk-badge-large risk-<?php echo htmlspecialchars($group['riskLevel']); ?>" 
              style="background-color: <?php echo $risk['bg']; ?>; color: <?php echo $risk['color']; ?>;">
          風險等級：<?php echo $risk['text']; ?>
        </span>
      </div>
    </div>

    <!-- 群組描述 -->
    <div class="detail-section">
      <h2 class="section-title">群組描述</h2>
      <p class="section-content"><?php echo nl2br(htmlspecialchars($group['description'])); ?></p>
    </div>

    <!-- 常見話術 -->
    <div class="detail-section">
      <h2 class="section-title">常見話術</h2>
      <div class="phrases-list">
        <?php foreach ($group['commonPhrases'] as $phrase): ?>
          <div class="phrase-item">
            <span class="phrase-icon">💬</span>
            <span class="phrase-text"><?php echo htmlspecialchars($phrase); ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- AI 分析報告 -->
    <div class="detail-section ai-analysis-section">
      <h2 class="section-title">AI 分析報告</h2>
      <div class="ai-analysis-box">
        <div class="ai-analysis-content">
          <?php echo nl2br(htmlspecialchars($group['aiAnalysis'])); ?>
        </div>
      </div>
    </div>

    <!-- 行動按鈕 -->
    <div class="action-buttons">
      <a href="tel:165" class="btn btn-danger btn-large">
        📞 撥打 165 反詐騙專線
      </a>
      <a href="report.php?group_id=<?php echo $groupId; ?>" class="btn btn-warning btn-large">
        📝 回報此群組
      </a>
    </div>

    <!-- 相關提醒 -->
    <div class="warning-box detail-warning">
      <div class="warning-icon">⚠️</div>
      <div class="warning-content">
        <h3 class="warning-title">重要提醒</h3>
        <ul class="warning-list">
          <li>任何保證獲利的投資都是詐騙</li>
          <li>不要提供個人帳號密碼或轉帳</li>
          <li>遇到可疑情況請立即撥打 165</li>
          <li>不要點擊不明連結或下載不明檔案</li>
        </ul>
      </div>
    </div>

  </div>
</main>

<?php include 'includes/footer.php'; ?>

