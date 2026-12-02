# AGENTS.md — WXies API

公开接口站（`api.horatio.cn`）：纯 PHP 8.5，无框架、无 Composer、无构建。三个端点——QQ 头像、QQ 群头像、Bing 壁纸——302 跳转或返回 JSON；`index.php` 是落地页。推送 `main` 直接 rsync 到生产，没有测试门禁；只改 `*.md` / `.github/**` 不触发部署，需 `workflow_dispatch`。

## 命令

| 用途 | 命令 |
| --- | --- |
| 语法检查（每次改动必做） | `php -l <changed file>` |
| 本地预览 | 仓库根执行 `php -S 127.0.0.1:8080`（端点独立可用，`.cache/` 按需创建） |
| 部署 | 推送 `main` → `.github/workflows/deploy.yml` |

除 `php -l` 外没有 lint 或测试。`deploy.yml` 用 `rsync -a --delete`：仓库里没有的服务器文件会被删掉，只保留被排除的面板与运行路径。

## 领域规则

- 新端点顺序：`require_once __DIR__ . '/../common.php';` → 校验参数 → 缓存上游 → 包装响应或跳转；`common.php` 不放业务逻辑。
- 参数只经 `get_param()` / `get_bool_param()`，响应只经 `api_json_response()` / `api_error()` / `api_redirect()`；输出必须写在 `require_once common.php` 之后，否则 `OPTIONS` 204 预检失效。
- 上游走 `http_get_json()`（3s 超时、校验 SSL），缓存走 `cache_get()` / `cache_set()`（`.cache/`，md5 命名 json，2h TTL）。
- `Access-Control-Allow-Origin: *` 是刻意设置；尺寸码别名 `1/2/3` 仍在服务现有调用方。

## 边界

### 始终

- 每个改动文件推送前跑 `php -l`。
- 端点行为、参数或响应变更与 Doc 仓的 `tool/*.md` 同批更新。

### 先问

- 改 CORS 策略、删旧尺寸码别名、加 Composer 或构建步骤（本仓刻意零依赖）。

### 禁止

- 提交 `.cache/`、`.htaccess`、`.user.ini`、`tool/.env`、`vendor/`。
- 把上游原始错误、堆栈或 `phpinfo()` 回给客户端。
- 直接读 `$_GET` 或把原始参数插进上游 URL——先按 `avatar/*.php`、`tool/bing.php` 的白名单过滤，否则是 SSRF 与路径注入。
- 在仓库里放端点以外的 HTML（除 `index.php` 落地页）。

## 完成标准

- 每个改动文件 `php -l` 无输出。
- 端点变更带上对应 Doc 页面。
- 客户端拿不到上游原始错误、堆栈或 `phpinfo()`。
