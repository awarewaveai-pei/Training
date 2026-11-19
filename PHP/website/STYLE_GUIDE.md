# 樣式管理

## 標題層級優先

先依內容選擇 HTML 標籤，再由 style.css 的統一文字規則控制大小，不在區塊 class 裡重新設定標題字級。

| 標籤 | 用途 | 預設字級 |
| --- | --- | --- |
| h1 | 頁面主標題，每頁一個 | 2.75rem，約 44px |
| h2 | 主要區塊標題 | 2rem，約 32px |
| h3 | 區塊內子標題、商品名稱 | 1.5rem，約 24px |
| h4 | h3 下的子標題 | 1.25rem，約 20px |
| h5 | h4 下的子標題 | 1.125rem，約 18px |
| h6 | h5 下的子標題 | 1rem，約 16px |
| p | 一般段落 | 1rem，約 16px |
| span | 需要局部標記時才使用 | 繼承所在文字 |

預設 px 換算以瀏覽器 16px 基準計算，使用者放大字型時仍會跟著放大。
小字、英文標籤、Logo 與數量徽章的例外集中在「統一文字規則」，不要另外散落在各區塊。

## 調整入口

- 字級：style.css 最上方的 --font-h1 至 --font-h6、--font-p。
- 行高、字重：--line-*、--weight-*。
- 間距：--space-*；版面中的 margin、padding、gap 使用這組間距。
- 左右留白：--page-gutter，手機版在 760px 以下統一縮小。
- 表單及閱讀區寬度：--form-width、--reading-width。
- 按鈕及輸入框：--control-height、--control-height-small。
- 邊框、圓角及焦點：--border-width、--radius-*、--focus-*。
- 動畫速度：--duration-*、--ease；系統設定減少動態效果時停用動畫。
- 主題：在 includes/header.php 的 $siteTheme 選 nature、lavender、sand、rose、ocean。
- 配色、字型及主內容寬度：各主題內的色盤、--serif、--sans、--content-width、--page-width、--wide-width。

響應式斷點為 440px、760px、900px，需直接在 @media 維護，CSS 自訂變數不能直接代入媒體查詢條件。
