<?php
// 投資群組列表頁
$pageTitle = "投資群組列表 - 竹城盾";
include 'includes/navbar.php';

// 讀取群組資料
$groupsData = json_decode(file_get_contents(__DIR__ . '/data/groups.json'), true);
$groups = $groupsData['groups'] ?? [];

// 搜尋功能
$searchKeyword = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($searchKeyword) {
  $groups = array_filter($groups, function($group) use ($searchKeyword) {
    return stripos($group['name'], $searchKeyword) !== false || 
           stripos($group['description'], $searchKeyword) !== false;
  });
}
?>

<main class="main-content">
  <div class="container">
    
    <!-- 頁面標題 -->
    <div class="page-header">
      <h1 class="page-title">投資群組列表</h1>
      <p class="page-subtitle">查詢可疑投資群組資訊，了解風險等級</p>
    </div>

    <!-- 搜尋框 -->
    <div class="search-section">
      <form method="GET" action="groups.php" class="search-form">
        <input 
          type="text" 
          name="search" 
          class="search-input" 
          placeholder="輸入群組名稱關鍵字..." 
          value="<?php echo htmlspecialchars($searchKeyword); ?>"
        >
        <button type="submit" class="search-btn">搜尋</button>
        <?php if ($searchKeyword): ?>
          <a href="groups.php" class="search-clear">清除</a>
        <?php endif; ?>
      </form>
    </div>

    <!-- 群組列表 -->
    <div class="groups-list">
      <?php if (empty($groups)): ?>
        <div class="empty-state">
          <p>找不到符合條件的群組</p>
          <a href="groups.php" class="btn btn-primary">查看所有群組</a>
        </div>
      <?php else: ?>
        <?php foreach ($groups as $group): ?>
          <div class="group-card">
            <div class="group-header">
              <h3 class="group-name"><?php echo htmlspecialchars($group['name']); ?></h3>
              <span class="group-type-badge type-<?php echo htmlspecialchars($group['type']); ?>">
                <?php 
                  $typeNames = [
                    'stock' => '股票',
                    'crypto' => '虛擬貨幣',
                    'futures' => '期貨',
                    'unknown' => '不明'
                  ];
                  echo $typeNames[$group['type']] ?? '不明';
                ?>
              </span>
            </div>
            
            <div class="group-body">
              <p class="group-description"><?php echo htmlspecialchars($group['description']); ?></p>
              
              <div class="group-meta">
                <div class="risk-badge risk-<?php echo htmlspecialchars($group['riskLevel']); ?>">
                  <span class="risk-label">風險等級：</span>
                  <span class="risk-value">
                    <?php 
                      $riskNames = ['high' => '高', 'medium' => '中', 'low' => '低'];
                      echo $riskNames[$group['riskLevel']] ?? '不明';
                    ?>
                  </span>
                </div>
              </div>
            </div>

            <div class="group-footer">
              <a href="group-detail.php?id=<?php echo $group['id']; ?>" class="btn btn-primary">
                查看詳細資料
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</main>

<?php include 'includes/footer.php'; ?>

