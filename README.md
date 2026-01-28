# 竹城盾 - 投資詐騙資訊查詢平台

## 專案說明

本平台提供給一般民眾的「投資詐騙資訊查詢平台」，強調安全、警示、簡單易用。

**重要特性：**
- 不需要登入、不需要註冊
- 一般民眾一進網站即可使用
- 提供投資群組查詢功能
- 提供 FAQ / 反詐騙教學

## 檔案結構

```
public/
├── index.php              # 首頁
├── groups.php            # 投資群組列表頁
├── group-detail.php      # 群組詳細頁
├── faq.php               # FAQ 列表頁
├── faq-detail.php        # FAQ 詳細頁
├── contact.php           # 聯絡我們
├── report.php            # 回報群組
├── report-handler.php    # 處理回報表單
├── includes/
│   ├── navbar.php       # 導覽列（共用）
│   └── footer.php       # 頁尾（共用）
├── assets/
│   ├── css/
│   │   └── styles.css   # 主要樣式檔
│   └── js/
│       └── main.js      # 主要 JavaScript
└── data/
    ├── groups.json      # 群組資料
    └── faq.json        # FAQ 資料
```

## 顏色規範

- **主色（警示紅）**：`#D32F2F`
- **次色**：`#C62828`
- **安全色**：`#4CAF50`
- **淡背景色（警示背景）**：`#FFF4F4`

## 功能說明

### A. 首頁（index.php）
- 顯示兩個大卡片式按鈕：投資群組列表、FAQ/反詐騙知識庫
- 頂部導覽列：Logo + 平台名稱、FAQ、聯絡我們
- 頁面下方法律聲明

### B. 投資群組列表頁（groups.php）
- 搜尋框：可輸入群組名稱關鍵字
- 群組列表卡片：群組名稱、類型標籤、風險警示等級、查看詳細資料按鈕

### C. 群組詳細頁（group-detail.php）
- 群組名稱、描述
- 風險等級（紅色/黃色/綠色）
- 常見話術列表
- AI 分析報告
- 165 反詐騙電話按鈕
- 回報此群組按鈕

### D. FAQ 列表頁（faq.php）
- FAQ 搜尋欄位
- FAQ 分類按鈕
- 熱門問題區
- FAQ 列表

### E. FAQ 詳細頁（faq-detail.php）
- 問題標題
- 重點警語區塊
- 詳細解說
- 具體建議
- 相關問題列表

## 資料格式

### groups.json
```json
{
  "groups": [
    {
      "id": 1,
      "name": "群組名稱",
      "type": "stock|crypto|futures|unknown",
      "riskLevel": "high|medium|low",
      "description": "群組描述",
      "commonPhrases": ["話術1", "話術2"],
      "aiAnalysis": "AI 分析報告"
    }
  ]
}
```

### faq.json
```json
{
  "categories": [
    {
      "id": "category_id",
      "name": "分類名稱"
    }
  ],
  "faqs": [
    {
      "id": 1,
      "category": "category_id",
      "categoryName": "分類名稱",
      "question": "問題",
      "summary": "摘要",
      "answer": "詳細答案",
      "warning": "警語（選填）",
      "suggestions": ["建議1", "建議2"]
    }
  ]
}
```

## 使用方式

1. 將所有檔案上傳到 Web 伺服器
2. 確保 PHP 版本 >= 7.0
3. 確保 `data/` 目錄可讀取
4. 訪問 `index.php` 即可使用

## 注意事項

- 本平台僅提供公開資訊彙整與反詐騙教育，不提供投資建議
- 所有資訊僅供參考，使用者應自行判斷風險
- 若懷疑遇到詐騙，請立即撥打 165 反詐騙專線

## 授權

本專案僅供教育與示範用途。

