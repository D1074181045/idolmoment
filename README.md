<p align="center">
  <a href="https://idolmoment.sakural.me/" target="_blank">
    <img src="https://ik.imagekit.io/7bjbvrubevy/logo.svg" width="400" alt="Idol Moment logo">
  </a>
</p>

<p align="center">
  <a href="https://github.com/D1074181045/idolmoment/actions/workflows/ci.yaml"><img src="https://github.com/D1074181045/idolmoment/actions/workflows/ci.yaml/badge.svg" alt="CI / CD"></a>
  <a href="https://github.com/D1074181045/idolmoment/actions/workflows/security.yml"><img src="https://github.com/D1074181045/idolmoment/actions/workflows/security.yml/badge.svg" alt="Security Scan (Trivy)"></a>
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Vue-2.6-4FC08D?logo=vue.js&logoColor=white" alt="Vue 2.6">
  <img src="https://img.shields.io/badge/License-MIT-blue.svg" alt="MIT License">
</p>

# Idol Moment（偶像時刻）

以 **Laravel 13 + Vue 2 SPA + Laravel Reverb** 打造的網頁遊戲與即時互動社群專案。

## 功能概覽

- **會員系統**：註冊、登入、登出、信箱驗證、忘記／重設密碼（JWT Auth 驗證）
- **遊戲互動**：角色解鎖與持有、活動、合作、營業、轉生、個人簽名與貼貼設定
- **即時通訊**：整合 **Laravel Reverb** + `laravel-echo` / `pusher-js` 的即時聊天室、解鎖通知與事件廣播（搭配 Redis Queue）
- **管理後台（`/management`）**：會員、遊戲角色、遊戲資訊與聊天訊息管理
- **其他**：`sitemap.xml`、繁體中文語系（`zh_TW`）、圖形驗證碼（`mews/captcha`）
- **炎上搜查線**：被寄刀片或抹黑時自動立案，從線索推理真兇並開記者會指認；攻擊者可以嫁禍，貼貼可以作證（數值見 `config/investigation.php`）

## 技術架構與版本

| 元件 | 版本 / 說明 |
| --- | --- |
| PHP / 後端 | PHP `8.3`、`laravel/framework ^13.0`、`tymon/jwt-auth ^2.3` |
| WebSocket | `laravel/reverb ^1.15`（Pusher 相容協定，不需 Pusher 帳號或 API Key） |
| 前端 | Vue `2.6`、Vue Router `3.5`、Vuex `3.6`、Bootstrap `4.5`、Laravel Mix `5.0.9` |
| 前端建置環境 | Node.js `8.17.0`（Multi-stage Docker build，不會帶入執行期映像） |
| 資料庫 / 快取 | MySQL、Redis (`redis:alpine`)、`predis/predis ^3.8.2` |
| Web 伺服器 | Apache (`php:8.3-apache`)，以非 `root` 使用者 `www-data`（UID/GID `33`）監聽容器內 `8080` port |

## Docker Compose 快速啟動（推薦）

### 1) 建立外部網路與複製環境檔

`docker-compose.yml` 使用外部橋接網路 `my_network`，首次啟動前請先建立：

```bash
git clone https://github.com/D1074181045/idolmoment.git
cd idolmoment
docker network create my_network
cp .env.example .env
```

### 2) 編輯 `.env`

請至少填入以下必要欄位：

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://app.example.com
APP_KEY=base64:...
JWT_SECRET=...

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=idolmoment
DB_USERNAME=root
DB_PASSWORD=your_strong_password
MYSQL_ROOT_PASSWORD=your_strong_password

CACHE_DRIVER=file
QUEUE_CONNECTION=redis
SESSION_DRIVER=file
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

BROADCAST_CONNECTION=reverb
REVERB_APP_ID=123456
REVERB_APP_KEY=your_random_key
REVERB_APP_SECRET=your_random_secret
REVERB_HOST=ws.example.com
REVERB_PORT=443
REVERB_SCHEME=https
REVERB_SERVER_HOST=0.0.0.0
REVERB_SERVER_PORT=8080
REVERB_INTERNAL_HOST=reverb
REVERB_INTERNAL_PORT=8080
REVERB_INTERNAL_SCHEME=http
REVERB_ALLOWED_ORIGINS=app.example.com
```

> 建議預先產生並固定 `APP_KEY` 與 `JWT_SECRET`；若留空，`entrypoint.sh` 僅會在單次啟動時於記憶體產生臨時值，重啟容器後既有加密資料與 Token 會失效。

### 3) 啟動服務並執行遷移

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --seed
```

> `APP_ENV=production` 時只會匯入角色資料。其他環境還會建立測試帳號 `test1`～`test100`（密碼皆為 `password`），請勿對外開放。

### 4) 取得管理員密碼

管理員帳號 `administrator` 會在 `migrate` 時自動建立。執行以下指令產生隨機密碼，只會顯示一次；忘記密碼時再執行一次即可重設：

```bash
docker compose exec app php artisan admin:password
```

登入後，從帳號選單的「管理員頁面」進入後台，不必先創建偶像。

啟動後可於瀏覽器開啟：`http://localhost:10800`（主機 `10800` → 容器內 `8080`）。

### 服務與共用映像

`app`、`worker` 與 `reverb` 共用同一份映像（預設 `ghcr.io/d1074181045/idolmoment:latest`，可透過 `APP_IMAGE` 覆寫）：

| 服務 | 容器名稱 | 指令 / 用途 | 對外埠 |
| --- | --- | --- | --- |
| `app` | `idolmoment-app` | `apache2-foreground`（Web / API） | `10800:8080` |
| `worker` | `idolmoment-worker` | `php artisan queue:work redis` | 無 |
| `reverb` | `idolmoment-reverb` | `php artisan reverb:start`（WebSocket `8080`） | 無（由反向代理轉發） |
| `db` | `idolmoment-db` | `mysql` | 無 |
| `redis` | `idolmoment-redis` | `redis:alpine` | 無 |

持久化 Volume：`mysql-data`（MySQL）、`redis-data`（Redis）、`storage`（Laravel `storage/`）。

> **非 `root` 升級提醒**：若從舊版 `root` 容器升級並沿用既有 `storage` volume，啟動前請先修正擁有者（UID/GID `33` 為 `www-data`），避免寫入 log / cache 時出現 `Permission denied`：
> ```bash
> docker run --rm -v <your_storage_volume>:/storage alpine chown -R 33:33 /storage
> ```
> 另外，舊版 `docker-compose.yml` 曾使用 `mysql_data` / `app_storage` 名稱，沿用既有資料卷時請留意名稱差異。

## Laravel Reverb 設定注意事項

- **`REVERB_HOST` vs `REVERB_INTERNAL_HOST`**：
  - `REVERB_HOST` / `REVERB_PORT` / `REVERB_SCHEME`：提供給**瀏覽器**連線用（經 `config/broadcasting.php` 的 `client` 區段輸出到前端，不含 `app_id` 與 `secret`）。
  - `REVERB_INTERNAL_HOST` / `REVERB_INTERNAL_PORT` / `REVERB_INTERNAL_SCHEME`：供**後端容器**在 Docker 內網呼叫 `reverb:8080` 推送事件使用。
- **`REVERB_ALLOWED_ORIGINS`**：
  - 只填**前端網站的純 hostname**（不含 `https://`、路徑或 port），多筆以逗號分隔，支援萬用字元（例如 `*.example.com`），測試環境可暫填 `*`。
  - 請勿寫成 `REVERB_ALLOWED_ORIGINS=`（留空字串會解析為空陣列 `[]`，導致全部來源收到 `4009 Origin not allowed`）。
- **套用 `.env` 變更**：修改 `.env` 後請使用 `docker compose up -d reverb`（`docker compose restart` 不會重新載入 `env_file`）。
- **反向代理**：請將 WebSocket 路徑（`/app`）轉發至 `reverb:8080`，並保留 `Upgrade`、`Connection` 與 `Origin` header。

## 常用 Docker 指令

```bash
# 拉取最新 GHCR 多架構映像並更新應用服務
docker compose pull app worker reverb
docker compose up -d --no-build app worker reverb

# 更新後套用新的資料表異動（沒有異動時不會有影響）
docker compose exec app php artisan migrate

# 檢視特定服務日誌
docker compose logs -f app reverb worker

# 停止服務
docker compose down

# 停止並移除 volumes（會清空資料庫與儲存空間）
docker compose down -v
```

## 本地開發（不使用 Docker）

```bash
composer install
npm install

cp .env.example .env
# 編輯 .env 設定本機資料庫、Redis 與 Reverb
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
```

分別啟動以下程序：

```bash
php artisan serve
php artisan reverb:start
php artisan queue:work redis
npm run dev
```

預設開啟 `http://127.0.0.1:8000`。

### 前端建置說明

```bash
npm run dev   # 開發模式
npm run prod  # 正式模式（terser 啟用 drop_console: true，會移除 console.log）
```

- 由於專案相依 `laravel-mix@5` 與舊版建置工具鏈，本地建置建議使用 **Node.js `8.17.0`**（與 `Dockerfile` `frontend-deps` 階段一致）。
- `Dockerfile` 會在建置階段自動檢查 `UnhandledPromiseRejectionWarning`、`public/mix-manifest.json`（含 `/js/vendor.js`、`/js/sw.js`）與 `__REVERB_CONFIG__`，確保產物正確輸出至 `public/`。

## CI/CD 與資安掃描

### `.github/workflows/ci.yaml`（CI / CD）

- **`verify`**：PHP `8.3` 語法檢查、`composer validate`、`php artisan route:list`、PHPUnit `Unit` 測試、`docker compose config -q`，並以 `node:8.17.0` 容器執行 `npm run prod`。
- **`build-and-push` + `merge-manifest`**（`master` push）：以原生 runner 平行建置 `linux/amd64`（`ubuntu-latest`）與 `linux/arm64`（`ubuntu-24.04-arm`），合併為 multi-arch manifest 後推送至 GHCR（`:latest` 與 `:sha-<7碼>`）。

### `.github/workflows/security.yml`（Security Scan / Trivy）

- 所有 action 皆固定完整 commit SHA（`actions/checkout@v7.0.1`、`aquasecurity/trivy-action@v0.36.0`、`github/codeql-action/upload-sarif@v4.39.7`，搭配 Trivy `v0.77.0`），採非阻斷式（`exit-code: "0"`）回報至 GitHub **Security → Code scanning**。
- **`scan-fs`**：於 `push`（`master`）、`pull_request`、每週排程與手動觸發時掃描 `vuln,misconfig,secret`（`CRITICAL,HIGH,MEDIUM`）。
- **`scan-image`**：於每週一 08:00 台北時間（`0 0 * * 1` UTC）與 `workflow_dispatch` 掃描 GHCR 的 `linux/amd64` 與 `linux/arm64` 映像（`os,library`、`CRITICAL,HIGH`，各自獨立 SARIF `category`）。

## 授權條款

本專案採用 [MIT License](https://opensource.org/licenses/MIT)。