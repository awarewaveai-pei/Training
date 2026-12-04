# 會員功能設定

PHP 需啟用 pdo_sqlite、curl，並設定可正常寄信的 PHP mail() 傳輸服務。
在 Apache/PHP 執行環境設定下列環境變數後重啟服務（程式不會自動讀取 .env）：

- WEBSITE_URL：網站完整網址，不含結尾斜線，例如 http://localhost/Liu/PHP/website。正式環境請使用 HTTPS。
- GOOGLE_CLIENT_ID：Google OAuth 網頁應用程式用戶端 ID。
- GOOGLE_CLIENT_SECRET：對應密鑰，請僅存於伺服器環境。
- MAIL_FROM：已獲寄信服務允許的寄件信箱。

在 Google Cloud Console 建立 OAuth「網頁應用程式」，設定同意畫面，將 WEBSITE_URL 加上 /google_callback.php 填入授權重新導向 URI，必須與實際網址完全一致。測試模式請加入測試使用者。
參考：https://developers.google.com/identity/openid-connect/openid-connect

既有會員不會僅憑相同信箱自動連結 Google；請使用原密碼或忘記密碼登入。Google 首次登入會建立會員並記錄同意。一般註冊亦須勾選同意，記錄政策版本與時間。

忘記密碼每個信箱每 60 秒可申請一次。連結有效 30 分鐘、僅可使用一次，再次申請會取代舊連結。資料庫只保存憑證雜湊。寄信成功僅代表交付郵件傳輸服務，仍需實測收件匣及垃圾郵件。

上線前請補上隱私權頁的實際營運者聯絡管道，確認保存期限與實際使用的配送及寄信服務，並限制外部存取 PHP/website-data（含 SQLite 資料庫）。

驗收：註冊未勾選應拒絕；勾選後可註冊；申請重設後用收到的信件設定新密碼，舊密碼與已使用連結應失效；Google 取消授權或錯誤 state 不可登入；完成 Google 授權可進入會員中心。
