# 订位宝 (DingWeiBao) — Project Context for Claude Code

## Project
WeChat mini program for restaurant reservation management.
Live SaaS currently serving 4 restaurants.
Production URL: **booking.superayi.com**

## Roles and workflow

**Tony** owns the project end-to-end. No traditional tech background; learning to code. Makes all product and business decisions.

**Cowork-Claude** (Claude Desktop) acts as product manager: plans work, creates Linear tickets, aligns decisions with Tony, interprets engineering output. Does not write code.

**Claude Code** (this instance, running on Julio) is the developer. Executes tickets, writes and tests code, updates Linear.

**Current goal: functional parity with production 订位宝.** Replicate Pengyu's app feature-for-feature — same working behavior, not the same code. Bugs found during rebuild get fixed as we go (Pengyu's product works but has bugs). New features (marketing SMS campaigns, etc.) are separate projects, started only after parity is achieved.

**Never edit the live server** (`booking.superayi.com`). All work happens on Julio. Live cutover is planned for a later milestone.

### How Tony works with Claude Code
- **Explain the plan BEFORE making changes** — wait for go-ahead.
- **After each major step, verify it worked** before moving to the next.
- **Teach as you go.** Tony is learning. When you do something non-obvious, explain *why* in plain language.
- **When something breaks, paste the error clearly and propose a fix** — don't silently retry.
- **Never mock or skip.** If a test needs real MySQL, use real MySQL.

## Linear conventions

Linear (team **TON**, workspace TonyHQ) is the source of truth for goals, milestones, and ticket state. Live board: https://linear.app/tonyhq/team/TON

**Assignee convention:**
- **Unassigned issue** = Claude Code's work. Pick it up, execute, close.
- **Assigned to Tony** = human-only work (WeChat mini program registration, WeChat Pay merchant setup, SMS provider credentials, password vault actions). Do not execute; leave for Tony.

**Posting protocol (required):** After any meaningful work on a ticket, Claude Code must:
1. Update the issue status (In Progress → In Review / Done).
2. Post a comment with: what was done, any findings or surprises, blockers, and — if work is incomplete — what remains.

This comment is the async handoff channel to the PM. Terse is fine; silent is not.

**Session handoff context belongs in Linear, not in session prompts.** When a session ends mid-flight (compaction, restart, context switch), the next session's starting brief is whichever Linear ticket is in progress — do NOT stash "helpful context for the new session" as a paste-block Tony has to carry forward by hand. If there is state the next session needs (a decision, a blocker, a partial fix, a repro note, a commit SHA), post it as a comment on the relevant ticket before the session ends. Linear is the source of truth; session summaries are disposable. Tony should be able to start a fresh session with nothing but "pick up TON-xx" and have Claude Code reconstruct context from the ticket thread.

**Creating issues mid-session is encouraged.** If a bug, smell, or follow-up surfaces while working a ticket:
- If trivial and in-scope: create a new issue, work it, close it in the same session. Leaves a trail for the PM without slowing delivery.
- If out of scope: create a new issue, leave it unassigned, and move on. PM will triage.

Do not bury discoveries in commit messages — they go in Linear.

## Architecture
- **Frontend:** uni-app / Vue 2 (source in `booking(1).zip` → unzips to `booking-master/`)
- **Backend:** FastAdmin (PHP, based on ThinkPHP 5) — mostly CRUD auto-generated
- **Database:** MySQL 5.6, database name `dz_yifengshuyuan`, 32 tables with `dz_` prefix
- **Live server:** 阿里云 (Alibaba Cloud) at booking.superayi.com
- **Dev machine:** Julio (ms-s1) — this machine

## Project layout

**Provenance.** Two files from Pengyu are the authoritative input:
- `booking(1).zip` — frontend source (uni-app / Vue 2), unzips to `booking-master/`
- `dz_yifengshuyuan_20240219_153217(1).sql.gz` — MySQL dump

Everything else in the project folder is derived (Docker config, `fastadmin/` source, `booking-master/` after unzip, etc.).

**MySQL data volume lives outside the project dir** at `/data/dingweibao-mysql/` (moved in TON-44; root partition was tight, /data has 1.6 TB). Bind-mounted into the `dwb-mysql` container at `/var/lib/mysql`. Do not re-migrate or recreate.

### Table naming surprises
Bookings live in `dz_book` (not `dz_book_order`) and customers in `dz_book_customer` (not `dz_customer`). Run `SHOW TABLES` for the full list — 32 tables total, all `dz_`-prefixed.

## FastAdmin frontend libs (`public/assets/libs/`) rebuild recipe

**Symptom:** admin UI loads login page fine but dashboard 404s every JS/CSS
library (jquery, bootstrap, font-awesome, toastr, layer, bootstrap-table,
daterangepicker, datetimepicker, bootstrap-select, bootstrap-slider,
nice-validator, selectpage). RequireJS reports "Load timeout for
modules: bootstrap" in cascade.

**Cause:** `booking(1).zip` shipped the FastAdmin source tree *without*
`public/assets/libs/` AND without the npm/grunt build-pipeline files.
Upstream FastAdmin produces `libs/` at build time by running Grunt, which
copies selected files from `node_modules/` per the `"dists"` config in
`package.json`. Our zipper stripped both the vendored libs and the
tooling that would rebuild them.

### Rebuild (~19s cold, ~7s warm — no Dockerfile or compose changes)

1. Pull 4 build files from upstream `fastadminnet/fastadmin@1.x-dev`
   (TON-46 pinned commit `31088b07580fb9e3b0a7a8f3f8d9efa60cf87b92`;
   newer commits on the same branch are fine — libs are stable at 1.x):

   ```
   export HTTP_PROXY=http://127.0.0.1:7890 HTTPS_PROXY=http://127.0.0.1:7890
   BASE="https://raw.githubusercontent.com/fastadminnet/fastadmin/1.x-dev"
   cd /home/txian226/projects/dingweibao/fastadmin
   for f in package.json package-lock.json Gruntfile.js .npmrc; do
     curl -sSLf "$BASE/$f" -o "$f"
   done
   ```

2. Run a disposable Node container against the bind-mount:

   ```
   docker run --rm \
     --user "$(id -u):$(id -g)" \
     -e HOME=/tmp \
     -e HTTP_PROXY=http://172.17.0.1:7890 \
     -e HTTPS_PROXY=http://172.17.0.1:7890 \
     -v /home/txian226/projects/dingweibao/fastadmin:/work \
     -w /work \
     node:18-alpine \
     sh -c "npm install && npm run build"
   ```

   `172.17.0.1` is docker0's bridge gateway (= Julio, as seen from inside
   the container). The upstream `.npmrc` already points npm at Tencent's
   mirror, so the proxy is mostly there for the initial image pull.

3. Bind-mount makes `libs/` live inside `dwb-fastadmin` immediately —
   no restart. Verify with:

   ```
   docker exec dwb-fastadmin ls public/assets/libs/jquery/dist/jquery.min.js
   ```

### Expected result
~576 files / ~10 MB across 25 top-level lib directories (jquery,
bootstrap, font-awesome, bootstrap-table, fastadmin-layer, jstree,
moment, toastr, …). Login page still works because it uses a minimal
asset subset that's already in the committed `public/assets/js` + `css`
trees; the rebuild is only needed for the full admin UI.

## FastAdmin CRUD quirks (from TON-46)

Running `php think crud -t dz_xxx --menu=1` inside `dwb-fastadmin` is
the normal path. Three non-obvious behaviors to remember:

**Quirk 1 — Multi-underscore tables produce NESTED controllers, not
flat classes.**
- `dz_seat_lock` → `application/admin/controller/seat/Lock.php`
  (namespace `app\admin\controller\seat`, class `Lock`).
  NOT `SeatLock.php` / `app\admin\controller\SeatLock`.
- Same for `dz_book_customer` → `book/Customer.php`.
- URL access uses **dot notation**: `admin.php/seat.lock/index`,
  `admin.php/book.customer/index`. Do **not** use `seat/lock` — that
  parses as controller=`seat`, action=`lock` and hits the wrong
  controller.

**Quirk 2 — `--menu=1` silently skips `dz_auth_rule` insertion for
nested controllers.** No error, no warning — generator exits 0 with
`Build Successed`. Single-word tables get their rules written fine;
multi-underscore tables get zero rules. Workaround: hand-insert rule
rows using dot-notation names matching the URL:

```
Parent:   name='seat.lock',          pid=0,      ismenu=1
Children: name='seat.lock/index',    pid=<par>,  ismenu=0
          name='seat.lock/add', edit, del, multi, destroy, restore,
                recyclebin, dragsort (same schema as rows 101–109 for
                `seat`, which is the canonical reference).
```

See TON-46 for the exact INSERTs used for `seat.lock` (ids 171–180)
and `book.customer` (ids 181–190).

**Quirk 3 — Model timestamp handling is schema-aware (not a bug, but
looks like one).** The CRUD generator inspects the table schema and:
- Emits `$autoWriteTimestamp = 'integer'` (+ matching `$createTime` /
  `$updateTime` / `$deleteTime` field names) when the table has
  `createtime` / `updatetime` / `deletetime` columns.
- Emits `$autoWriteTimestamp = false` (and `$createTime = false`,
  `$updateTime = false`, `$deleteTime = false`) when the table lacks
  them.

As a result, **`Store.php` and `seat/Lock.php` look inconsistent** —
Store has `'integer'`, Lock has `false`. Resist the urge to
"normalize" them; the divergence is correct and matches each table's
actual columns. Changing Lock to `'integer'` would break saves
(ThinkPHP would try to write nonexistent `createtime`/`updatetime`
columns on every insert).

## Julio-specific rules (CRITICAL)
- **Proxy required for external downloads:** `http://127.0.0.1:7890`
  (npm, curl, docker pulls — set `HTTP_PROXY` / `HTTPS_PROXY`)
- **HuggingFace is blocked** — use ModelScope mirrors instead
- **Ports already in use — do NOT bind to these:**
  - 9000 — portainer
  - 3000 — open-webui
  - 18789 — openclaw-gateway
  - 11434 — ollama
  - 7890 — mihomo proxy
- **Dev ports actually in use for this project:**
  - **8081** — FastAdmin admin panel (host port 8080 is taken by a systemd `node server.js`, pid 2536489; we mapped to 8081 instead — admin URL is `http://localhost:8081/admin.php`)
  - **3307** — MySQL (avoids clash with any default 3306)
- **Docker Compose:** use `docker compose` (v2, plugin form — `docker-compose-v2` package). The older `docker-compose` v1 binary is incompatible with this Docker version (`KeyError: 'ContainerConfig'` on rebuild).
- **NEVER edit the live server (booking.superayi.com) directly.**
  Test everything on Julio first.

## Key database field
`dz_book_customer.lately_time` — Unix timestamp, stores customer's most
recent booking time. Frontend sends `lately_num` as days (e.g. `"0,30"`),
backend needs to convert that into a timestamp range query on `lately_time`.

## Ticket state

**Ticket state lives in Linear.** Do not rely on this file for status — fetch live from the Linear MCP or https://linear.app/tonyhq/team/TON. Current project: 订位宝 Rebuild (https://linear.app/tonyhq/project/订位宝-rebuild-8026cae20490).

## Workflow

**Standard loop:** Tony + Cowork-Claude plan → Cowork-Claude creates Linear issue → Claude Code executes + tests locally + posts update on the issue → Cowork-Claude reviews comment with Tony → decide next step → repeat.

Live server deployment is a separate milestone (v0.3) — not part of the normal loop.
