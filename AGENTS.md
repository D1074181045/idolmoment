# AGENTS.md

這裡只寫「讀 code 也不會知道」的事：坑、禁令、慣例，以及為什麼。

**維護規則**：讀 code 或 README 就知道的不要寫。功能清單、技術棧、API 與 config 欄位清單都不寫；待做事項寫在 pulse。踩到新坑就加一條，坑消失就刪掉。

## 會造成損害的事

- **新的 Feature 測試不要直接用 `RefreshDatabase`。** `phpunit.xml` 沒有指定測試資料庫，會清空 `.env` 連到的那一個。要一起 `use Tests\UsesMemoryDatabase`。
- **不要刪除或改名 `administrator` 帳號。** 管理後台只認這個名稱，名稱一空出來，任何人都能註冊並進入後台。
- **合併到 `master` 等於發佈，但不會 migrate。** `:latest` 會直接更新，資料表卻要手動更新。有新的 migration 時，要寫進 PR 說明。
- **改密碼不會讓已登入的裝置登出。** `AuthenticateSession` 沒有啟用，JWT 也能長期續期。帳號被盜時，只換密碼不夠。

## 不能外洩的資料

- **`name` 是登入帳號，不是顯示名稱。** 傳到前端前一定要經過 `UserNameCrypto`，顯示一律用 `nickname`。
- **`UserNameEncrypt()` 和 `UsersNameEncrypt()` 會直接改寫 model 的主鍵。** 呼叫後不要再 `save()`，也不要再拿來查關聯。
- **攻擊者必須匿名。** 寄刀片和抹黑的通知不能帶攻擊者的任何資訊，否則炎上搜查線就不用推理了。聲援和斗內才顯示暱稱。
- **結案前不能讓人推得真兇。** `CaseFile` 的 `$hidden` 擋不住 `CaseController::case_info()` 手動組出的資料，加欄位時要自己確認。假線索也一樣，只有破案才公布，指認錯誤時不能透露。
- **暱稱的字元限制也是 XSS 防線。** 操作結果用 `v-html` 顯示，裡面直接串了暱稱。要放寬限制，得先改掉 `v-html`。管理後台修改暱稱時沒有這層檢查。

## 漏做不會有警告

- **新增活動或操作**，同一個代號要出現在這些地方：
  - `config/cooldown.php`：漏了就沒有冷卻，可以一直連按。
  - `resources/js/scenes.js`：漏了就沒有動畫，不會報錯。被別人操作的版本要另加 `received-` 前綴。
  - `SceneIcon.vue`：漏了按鈕就沒有圖示。
  - 攻擊類操作還要加進 `HomeController::operating()` 的 `$is_attack`，漏了就不會立案；也要加進 `casebook.vue` 的 `attack_names` 和 `crime_names`，漏了會顯示 `undefined`。
- **新增線索種類**時，`ClueGenerator` 的 `type` 要對應到 `casebook.vue` 的 `stats`，否則案件簿不會標示那一欄。
- **新增角色**時，兩份 CSV 都要加，圖片要另外上傳到 ImageKit（網址在 `store.js`），都不會檢查。`Csv::getcsv()` 只用逗號切割、不認引號，介紹裡有半形逗號就會被截斷。已上線的資料庫不會跟著 CSV 更新。
- **修改暱稱、簽名檔或貼貼的字元規則**時，前端 `regex.js` 和後端的驗證要一起改。貼貼存的是對方的暱稱，所以規則必須和暱稱相容。
- **聊天室固定顯示的寬度 1100px** 寫在 `app/home.js`、`_layout.scss` 和 `casebook.vue` 三個地方。漏改一處，聊天室會消失或排錯位置。
- **新增顏色變數**時，`_theme.scss` 的 `:root`（亮色）和 `.dark` 都要給值。漏了 `.dark` 會沿用亮色，深色模式可能看不清楚。
- **Echo 的事件名稱要以 `.` 開頭**（`.listen('.danger-event')`），因為後端用了 `broadcastAs()`。少了點就收不到，也不會報錯。
- **本機預設沒有即時功能。** `.env.example` 的 `BROADCAST_CONNECTION=log` 只會把事件寫進 log，畫面不會有任何錯誤。
- **個人頻道的名稱包含 `logged_at`。** 送通知時要用 `name|logged_at` 加密，只用 `name` 對方收不到。重新登入後頻道就換了，所以只有最後登入的裝置收得到。
- **`home/app.blade.php` 的內容同時是 Vue 的根模板。** 元件標籤要用 `<chat-room>` 這種寫法；寫成 `<ChatRoom>` 會被瀏覽器轉成小寫，正式版不會報錯，只是不顯示。

## 為什麼這樣寫

- **能力是在 `unset($activity)` 時存檔的。** `Activity`、`Cooperation`、`Operating` 在 `__destruct()` 修正數值並 `save()`。因此：
  - 額外的能力變動、解鎖判斷（要比對存檔前後的差異）放在 `unset()` 之前。
  - 廣播放在 `unset()` 之後。對方收到通知會立刻重新載入，太早送會拿到舊數字。
  - 不要把物件另外存到別的變數或屬性。只要還有人引用，`unset()` 就不會存檔。
  - 中途拋出例外，改到一半的數值一樣會存進去。會失敗的檢查要在動到能力前做完。
- **名聲不能是 0。** `defame()` 用 `switch ($reputation) { case $reputation >= 50000: ...}`，名聲為 0 時 `0 == false`，會誤中第一個分支。自己改名聲時，要比照 `patch_save_data()` 把 0 改成 1。
- **`game_info.updated_at` 代表「最近有動作」。** 嫌疑人從最近更新的 50 人挑選，批次更新 `game_info` 時不要動到它。Eloquent 的 `query()->update()` 會自動更新這個欄位，要改用 `DB::table()`。
- **線索以案發當下的能力判定，案件簿顯示的是目前能力。** 兩邊對不起來是正常的，不要「修正」成即時計算。
- **貼貼作證由系統隨機排除，不讓玩家選人。** 能選就等於能直接試出真兇。
- **只有登入失效才回 401。** 前端收到 401 會直接登出。一般失敗回 400 加 `message`，前端會自動顯示。回 200 加 `status: 0` 則不會顯示任何錯誤。
- **`reload()` 是全站共用的 5 秒節流**，不是重新整理。其他頁面也呼叫的話，會互相搶掉對方的更新。

## 建置與測試

- **SQLite 會忽略 `lockForUpdate()`**，所以測試通過不代表同時送出也沒問題。
- **repo 裡的 `public/js` 和 `public/css` 是舊產物。** Docker 建置時會重新產生。不要拿來判斷現況；本機沒先打包，看到的就是舊畫面。
- **SCSS 不要用混合單位的 `min()` 和 `max()`。** 舊版 Sass 會自己計算而打包失敗，改用 `clamp()` 或 media query。
- **`sw.js` 看起來沒人用，但不能單獨刪。** `webpack.mix.js` 會打包它，`Dockerfile` 會檢查產物，要一起改。

## 內容與美術

- **不要再用成人相關的名稱。** 「毒舌直播」原本叫「成人直播」，為避免爭議而改名。
- **動畫與圖示用原創的「小星」「小月」**，不要畫成現有的 Hololive 角色。這是非營利的二創，角色圖只用在角色本身。
- **`css/app.css` 是管理後台和玩家頁面共用的。** 玩家介面的樣式改 `resources/sass/stage/`，才不會影響後台。
