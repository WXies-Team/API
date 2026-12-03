# AGENTS.md — WXies API

公开接口站（`api.horatio.cn`）：纯 PHP 8.5，无框架、无 Composer、无构建。三个端点——QQ 头像、QQ 群头像、Bing 壁纸——302 跳转或返回 JSON；`index.php` 是落地页。推送 `main` 直接 rsync 到生产，没有测试门禁；只改 `*.md` / `.github/**` 不触发部署，需要 `手动重投递最近一次 delivery`。接口文档在 Doc 仓（`/www/project/Doc/tool/*.md`，部署为 `doc.horatio.cn`）。

## 命令

| 用途 | 命令 |
| --- | --- |
| 语法检查（每次改动必做） | `php -l <changed file>` |
| 本地预览 | 仓库根执行 `php -S 127.0.0.1:8080`（端点独立可用，`.cache/` 按需创建） |
| 部署 | 推送 `main` → `GitHub Webhook (/hooks/API)` |

除 `php -l` 外没有 lint 或测试。`deploy.yml` 用 `rsync -a --delete`：仓库里没有的服务器文件会被删掉，只保留被排除的面板与运行路径（`.user.ini`、`.htaccess`、`.well-known`、`.cache`、`.git*`、`node_modules`），`AGENTS.md` 与 `.github` 也排除。

## 领域规则

- 新端点顺序：`require_once __DIR__ . '/../common.php';` → 校验参数 → 缓存上游 → 包装响应或跳转；`common.php` 不放业务逻辑。
- 参数只经 `get_param()` / `get_bool_param()` 读取，响应只经 `api_json_response()` / `api_error()` / `api_redirect()`（302 带缓存头）。
- 上游走 `http_get_json()`（3s 超时，校验 SSL），缓存走 `cache_get()` / `cache_set()`（`.cache/`，md5 命名的 json，2h TTL）。
- 输出写在 `require_once common.php` 之后，否则 `OPTIONS` 204 预检失效。

## 按需阅读

| 任务 | 读什么 |
| --- | --- |
| 公共函数、CORS、缓存 | `common.php` |
| 参数校验与尺寸白名单 | `avatar/qq.php`、`avatar/qqg.php`、`tool/bing.php` |
| 接口文档 | `/www/project/Doc/tool/*.md` |
| 部署行为与排除 | `GitHub Webhook (/hooks/API)`；语义 `~/.config/opencode/docs/deploy.md` |
| 全局规则 | `~/.config/opencode/AGENTS.md` |

## 边界

### 始终

- 每个改动文件推送前跑 `php -l`。
- 端点行为、参数或响应变更与 `/www/project/Doc/tool/*.md` 同批更新。

### 先问

- 改 CORS 策略（`Access-Control-Allow-Origin: *` 是刻意设置）。
- 删旧尺寸码别名（`1/2/3` 仍在服务现有调用方）。
- 加 Composer 或依赖、加构建步骤（本仓刻意零依赖）。

### 禁止

- 提交 `.cache/`、`.htaccess`、`.user.ini`、`tool/.env`、`vendor/`（都在 gitignore 里）。
- 把上游原始错误、堆栈或 `phpinfo()` 回给客户端。
- 直接读 `$_GET`，或把原始参数插进上游 URL——先按 `avatar/*.php`、`tool/bing.php` 的白名单或尺寸映射过滤，否则是 SSRF 与路径注入。
- 在仓库里放端点以外的东西（除 `index.php` 落地页外不加 HTML）。

## 完成标准

- 每个改动文件 `php -l` 无输出。
- 端点行为、参数或响应变更带上对应的 `/www/project/Doc/tool/*.md` 页面。
- 客户端拿不到上游原始错误、堆栈或 `phpinfo()`。

## 部署（webhook）
推送 `main` 由仓库 Webhook 通知生产服务器 `https://webhook.horatio.cn/hooks/API`，服务器端 `Deploy-API` 拉取当前 main 并按 `Exclude-API` 同步到 webroot。不再使用 self-hosted Actions 或 SSH Secrets；手动重部署可在 GitHub Webhook 的 Recent Deliveries 中 redeliver 最近一次 push，或推一个空提交。
