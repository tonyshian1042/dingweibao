<?php

namespace app\api\controller;

use app\admin\model\Book;
use app\admin\model\Seat;
use app\admin\model\Seatcate;
use app\admin\model\Staff;
use app\admin\model\Store;
use app\common\controller\Api;
use app\common\library\Token;
use think\Db;

/**
 * 首页接口 — TON-47 v1: auth/store/config; TON-48 v2: bookings + seats
 */
class Index extends Api
{
    // All methods bypass FastAdmin's built-in dz_user auth — staff auth is done
    // per-method via Token::get() because dz_staff is a separate user table.
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];

    protected function _initialize()
    {
        // CORS for the H5 dev client (uni-app `npm run dev:h5`).
        // Echo the request Origin so credentials/cookies stay legal — '*' is
        // rejected by browsers when withCredentials is set.
        $origin = $this->request->server('HTTP_ORIGIN', '*');
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, token, X-Requested-With');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Max-Age: 86400');

        if ($this->request->isOptions()) {
            // Short-circuit preflight before parent::_initialize() runs token checks.
            header('HTTP/1.1 204 No Content');
            exit;
        }

        parent::_initialize();
    }

    public function index()
    {
        $this->success('请求成功');
    }

    /**
     * Token gate used by every protected endpoint.
     * Returns the Staff row; halts the request with $this->error(...) on any failure.
     */
    protected function requireStaff()
    {
        $token = $this->request->server('HTTP_TOKEN', $this->request->request('token'));
        if (!$token) {
            $this->error('未登录', null, 401);
        }
        $tokenInfo = Token::get($token);
        if (!$tokenInfo) {
            $this->error('登录已过期', null, 3);
        }
        $staff = Staff::get($tokenInfo['user_id']);
        if (!$staff) {
            $this->error('账号不存在');
        }
        return $staff;
    }

    /**
     * 登录 — POST {mobile, code}
     * Dev mode: any non-empty code is accepted (real SMS verification later).
     */
    public function login()
    {
        $mobile = $this->request->post('mobile');
        $code   = $this->request->post('code');

        if (!$mobile || !preg_match('/^1[3-9]\d{9}$/', $mobile)) {
            $this->error('请输入正确的手机号');
        }
        if ($code === '' || $code === null) {
            $this->error('请输入验证码');
        }

        $staff = Staff::where('mobile', $mobile)->where('status', '1')->find();
        if (!$staff) {
            $this->error('该手机号未开通账号');
        }

        $token = md5(uniqid('', true) . mt_rand());
        Token::set($token, $staff['id'], 7 * 86400);

        // rulelist is stored in dz_admin as a comma-separated string (FastAdmin
        // convention). Frontend's permission check (src/utils/index.js:67)
        // expects an array of ints — normalize here, not at every call site.
        // TON-52.
        $rulelist = array_values(array_filter(array_map(
            'intval',
            explode(',', (string)$staff['rulelist'])
        )));

        $this->success('登录成功', [
            'token' => $token,
            'staff' => [
                'id'       => (int)$staff['id'],
                'mobile'   => $staff['mobile'],
                'store_id' => (int)$staff['store_id'],
                'rulelist' => $rulelist,
            ],
        ]);
    }

    /**
     * 获取微信 openid — POST {code}
     * Stubbed: returns placeholder until WeChat credentials are wired up.
     */
    public function get_openid()
    {
        $this->success('ok', [
            'openid' => 'stub_' . md5(uniqid('', true)),
        ]);
    }

    /**
     * 获取门店信息 — token in header, store_id from staff
     */
    public function get_store_info()
    {
        $staff = $this->requireStaff();
        $store = Store::get($staff['store_id']);
        if (!$store) {
            $this->error('门店不存在');
        }
        $data = $store->toArray();
        // dz_store.rulelist is MySQL SET type, stored as CSV — normalize to
        // an int array so src/main.js:22 can write a real array into
        // localStorage.permission (TON-52; src/utils/index.js:67 uses
        // Array.isArray()). Same contract shape as login.rulelist.
        $data['rulelist'] = array_values(array_filter(array_map(
            'intval',
            explode(',', (string)($data['rulelist'] ?? ''))
        )));
        $this->success('ok', $data);
    }

    /**
     * 获取系统配置 — no auth, returns dz_config as flat key→value map
     */
    public function get_config()
    {
        $rows = Db::name('config')->field('name,value')->select();
        $map = [];
        foreach ($rows as $row) {
            $map[$row['name']] = $row['value'];
        }
        $this->success('ok', $map);
    }

    /**
     * 发送短信验证码 — POST {mobile_no}
     * Stubbed: validates phone format only; real SMS provider wired later.
     */
    public function get_send()
    {
        $mobile = $this->request->post('mobile_no');
        if (!$mobile || !preg_match('/^1[3-9]\d{9}$/', $mobile)) {
            $this->error('请输入正确的手机号');
        }
        $this->success('验证码已发送（开发模式：任意非空验证码均可登录）');
    }

    // ===== TON-48: seats =====

    /**
     * 获取座位列表 — all seats for staff's store
     */
    public function get_seat_list()
    {
        $staff = $this->requireStaff();
        $list = Seat::where('store_id', $staff['store_id'])->order('id asc')->select();
        $this->success('ok', ['list' => collection($list)->toArray()]);
    }

    /**
     * 新增座位 — POST {seatcate_id, name, type, member_num, remark?}
     */
    public function seat_add()
    {
        $staff = $this->requireStaff();
        $data = [
            'store_id'    => $staff['store_id'],
            'seatcate_id' => (int)$this->request->post('seatcate_id'),
            'name'        => trim((string)$this->request->post('name')),
            'type'        => (string)$this->request->post('type'),
            'member_num'  => (string)$this->request->post('member_num'),
            'remark'      => (string)$this->request->post('remark', ''),
            'is_lock'     => '0',
        ];
        if (!$data['seatcate_id'] || !$data['name']) {
            $this->error('请填写座位分类和名称');
        }
        $seat = Seat::create($data);
        $this->success('新增成功', ['id' => (int)$seat->id]);
    }

    /**
     * 修改座位 — POST {id, name, seatcate_id, type, member_num, remark?}
     */
    public function seat_update()
    {
        $staff = $this->requireStaff();
        $id = (int)$this->request->post('id');
        $seat = Seat::where('id', $id)->where('store_id', $staff['store_id'])->find();
        if (!$seat) {
            $this->error('座位不存在');
        }
        $seat->save([
            'seatcate_id' => (int)$this->request->post('seatcate_id'),
            'name'        => trim((string)$this->request->post('name')),
            'type'        => (string)$this->request->post('type'),
            'member_num'  => (string)$this->request->post('member_num'),
            'remark'      => (string)$this->request->post('remark', ''),
        ]);
        $this->success('修改成功');
    }

    /**
     * 删除座位 — POST {ids: "1,2,3"}
     */
    public function seat_delete()
    {
        $staff = $this->requireStaff();
        $ids = array_filter(array_map('intval', explode(',', (string)$this->request->post('ids'))));
        if (!$ids) {
            $this->error('请选择要删除的座位');
        }
        Seat::destroy(function ($q) use ($ids, $staff) {
            $q->where('id', 'in', $ids)->where('store_id', $staff['store_id']);
        });
        $this->success('删除成功');
    }

    // ===== TON-48: seat categories =====

    /**
     * 座位分类 + 该分类下的座位 (nested) — no params; scoped to staff's store
     */
    public function seatcate_all_list()
    {
        $staff = $this->requireStaff();
        $cats = Seatcate::where('store_id', $staff['store_id'])->order('id asc')->select();
        $catIds = [];
        $out = [];
        foreach ($cats as $c) {
            $catIds[] = (int)$c['id'];
            $out[(int)$c['id']] = ['id' => (int)$c['id'], 'name' => $c['name'], 'seat_list' => []];
        }
        if ($catIds) {
            $seats = Seat::where('store_id', $staff['store_id'])
                ->where('seatcate_id', 'in', $catIds)
                ->order('id asc')
                ->select();
            foreach ($seats as $s) {
                $cid = (int)$s['seatcate_id'];
                if (isset($out[$cid])) {
                    $out[$cid]['seat_list'][] = $s->toArray();
                }
            }
        }
        $this->success('ok', ['list' => array_values($out)]);
    }

    /**
     * 新增座位分类 — POST {name}
     */
    public function seatcate_add()
    {
        $staff = $this->requireStaff();
        $name = trim((string)$this->request->post('name'));
        if (!$name) {
            $this->error('请填写分类名称');
        }
        $cat = Seatcate::create(['store_id' => $staff['store_id'], 'name' => $name]);
        $this->success('新增成功', ['id' => (int)$cat->id]);
    }

    /**
     * 删除座位分类 — POST {seatcate_id}
     * Refuses delete if the category still has seats under it.
     */
    public function seatcate_del()
    {
        $staff = $this->requireStaff();
        $id = (int)$this->request->post('seatcate_id');
        $cat = Seatcate::where('id', $id)->where('store_id', $staff['store_id'])->find();
        if (!$cat) {
            $this->error('分类不存在');
        }
        $hasSeats = Seat::where('store_id', $staff['store_id'])
            ->where('seatcate_id', $id)
            ->count();
        if ($hasSeats > 0) {
            $this->error('该分类下还有座位，请先删除座位');
        }
        $cat->delete();
        $this->success('删除成功');
    }

    // ===== TON-48: seat lock =====

    /**
     * 锁定/解锁座位 — POST {id (seat_id), date "YYYY-MM-DD", type 1|2, is_lock bool}
     * Lock = INSERT row into dz_seat_lock; unlock = DELETE matching row.
     * dz_seat_lock has no soft-delete column, so unlock is a hard delete.
     */
    public function seat_lock()
    {
        $staff   = $this->requireStaff();
        $seatId  = (int)$this->request->post('id');
        $date    = trim((string)$this->request->post('date'));
        $type    = (string)$this->request->post('type');
        $isLock  = $this->request->post('is_lock');
        // Accept "true"/"false"/"1"/"0"/bool — frontend sends bool true/false
        $lock = filter_var($isLock, FILTER_VALIDATE_BOOLEAN);

        if (!$seatId || !$date || !in_array($type, ['1', '2'], true)) {
            $this->error('参数不完整');
        }
        // Confirm the seat belongs to this store before touching locks for it
        $seat = Seat::where('id', $seatId)->where('store_id', $staff['store_id'])->find();
        if (!$seat) {
            $this->error('座位不存在');
        }

        $where = [
            'store_id' => $staff['store_id'],
            'seat_id'  => $seatId,
            'type'     => $type,
            'locktime' => $date,
        ];
        if ($lock) {
            $exists = Db::name('seat_lock')->where($where)->find();
            if (!$exists) {
                Db::name('seat_lock')->insert($where);
            }
            $this->success('已锁定');
        } else {
            Db::name('seat_lock')->where($where)->delete();
            $this->success('已解锁');
        }
    }

    // ===== TON-48: bookings =====

    /**
     * 当日座位+预约列表 — POST {date "YYYY-MM-DD", type 1|2, page?, size?}
     * Returns the seat grid for the store on a given date+meal-period, with the
     * matching booking (if any) and lock status merged into each seat.
     */
    public function get_book_list()
    {
        $staff = $this->requireStaff();
        $date  = trim((string)$this->request->post('date'));
        $type  = (string)$this->request->post('type');
        $page  = max(1, (int)$this->request->post('page', 1));
        $size  = max(1, (int)$this->request->post('size', 100));

        if (!$date || !in_array($type, ['1', '2'], true)) {
            $this->error('请选择日期和午晚市');
        }
        $dayStart = strtotime($date . ' 00:00:00');
        $dayEnd   = strtotime($date . ' 23:59:59');
        if (!$dayStart) {
            $this->error('日期格式错误');
        }

        $storeId = $staff['store_id'];

        $total = Seat::where('store_id', $storeId)->count();
        $seats = Seat::where('store_id', $storeId)
            ->order('id asc')
            ->page($page, $size)
            ->select();

        $seatIds = array_map(function ($s) { return (int)$s['id']; }, $seats);

        $bookingsBySeat = [];
        if ($seatIds) {
            $bookings = Book::where('store_id', $storeId)
                ->where('type', $type)
                ->where('seat_id', 'in', $seatIds)
                ->where('book_time', 'between', [$dayStart, $dayEnd])
                ->select();
            foreach ($bookings as $b) {
                $bookingsBySeat[(int)$b['seat_id']] = $b;
            }
        }

        $lockedSeatIds = [];
        if ($seatIds) {
            $locks = Db::name('seat_lock')
                ->where('store_id', $storeId)
                ->where('type', $type)
                ->where('locktime', $date)
                ->where('seat_id', 'in', $seatIds)
                ->column('seat_id');
            $lockedSeatIds = array_flip(array_map('intval', $locks));
        }

        $list = [];
        foreach ($seats as $s) {
            $sid     = (int)$s['id'];
            $book    = $bookingsBySeat[$sid] ?? null;
            // Return int 0/1, not string "0"/"1". JS treats the string "0" as
            // truthy, which made every seat render as 已锁定 in List.vue. TON-53.
            $isLock  = (isset($lockedSeatIds[$sid]) || $s['is_lock'] === '1') ? 1 : 0;
            $list[] = [
                'id'          => $sid,
                'seat_type'   => $s['type'],
                'seat_name'   => $s['name'],
                'member_num'  => $s['member_num'],
                'is_lock'     => $isLock,
                'is_book'     => $book ? 1 : 0,
                'book_id'     => $book ? (int)$book['id'] : null,
                'book_time'   => $book ? date('Y-m-d H:i', $book['book_time']) : null,
                'book_member' => $book ? (int)$book['book_member'] : null,
                'book_name'   => $book ? $book['name'] : null,
                'sex'         => $book ? $book['sex'] : null,
                'mobile'      => $book ? $book['mobile'] : null,
                'remark'      => $book ? $book['remark'] : null,
                'is_message'  => $book ? $book['is_message'] : '0',
            ];
        }

        $this->success('ok', ['list' => $list, 'total' => $total]);
    }

    /**
     * 新增预约 — POST {seat_id, type, name, sex, book_member, book_time "YYYY-MM-DD HH:MM", mobile?, remark?}
     */
    public function book_add()
    {
        $staff = $this->requireStaff();
        $seatId = (int)$this->request->post('seat_id');
        $type   = (string)$this->request->post('type');
        $name   = trim((string)$this->request->post('name'));
        $bookTime = trim((string)$this->request->post('book_time'));

        if (!$seatId || !in_array($type, ['1', '2'], true) || !$name || !$bookTime) {
            $this->error('请填写必填项');
        }
        $seat = Seat::where('id', $seatId)->where('store_id', $staff['store_id'])->find();
        if (!$seat) {
            $this->error('座位不存在');
        }

        $book = Book::create([
            'store_id'    => $staff['store_id'],
            'seat_id'     => $seatId,
            'type'        => $type,
            'name'        => $name,
            'sex'         => (string)$this->request->post('sex', '0'),
            'book_member' => (int)$this->request->post('book_member', 0),
            'book_time'   => $bookTime,
            'mobile'      => (string)$this->request->post('mobile', ''),
            'remark'      => (string)$this->request->post('remark', ''),
            'is_message'  => '0',
            'is_lock'     => '0',
        ]);
        $this->success('预约成功', ['id' => (int)$book->id]);
    }

    /**
     * 修改预约 — POST {book_id, seat_id, name, sex, book_member, book_time, mobile?, remark?}
     */
    public function book_update()
    {
        $staff = $this->requireStaff();
        $bookId = (int)$this->request->post('book_id');
        $book = Book::where('id', $bookId)->where('store_id', $staff['store_id'])->find();
        if (!$book) {
            $this->error('预约不存在');
        }
        $update = [];
        $seatId = (int)$this->request->post('seat_id');
        if ($seatId) {
            $seat = Seat::where('id', $seatId)->where('store_id', $staff['store_id'])->find();
            if (!$seat) {
                $this->error('座位不存在');
            }
            $update['seat_id'] = $seatId;
        }
        foreach (['name', 'sex', 'mobile', 'remark'] as $f) {
            if ($this->request->has($f, 'post')) {
                $update[$f] = (string)$this->request->post($f);
            }
        }
        if ($this->request->has('book_member', 'post')) {
            $update['book_member'] = (int)$this->request->post('book_member');
        }
        if ($this->request->has('book_time', 'post')) {
            $update['book_time'] = trim((string)$this->request->post('book_time'));
        }
        $book->save($update);
        $this->success('修改成功');
    }

    /**
     * 取消/删除预约 — POST {id}
     * Soft delete (deletetime).
     */
    public function book_delete()
    {
        $staff = $this->requireStaff();
        $id = (int)$this->request->post('id');
        $book = Book::where('id', $id)->where('store_id', $staff['store_id'])->find();
        if (!$book) {
            $this->error('预约不存在');
        }
        $book->delete();
        $this->success('已取消');
    }

    /**
     * 预约历史 — POST {page?, size?, start_time? "YYYY-MM-DD", end_time? "YYYY-MM-DD"}
     * Paginated, scoped to store, joined with seat for seat_name + seat_type.
     */
    public function get_book_log()
    {
        $staff = $this->requireStaff();
        $page  = max(1, (int)$this->request->post('page', 1));
        $size  = max(1, (int)$this->request->post('size', 20));
        $start = trim((string)$this->request->post('start_time'));
        $end   = trim((string)$this->request->post('end_time'));

        // TON-58: build two independent query builders via a closure.
        // Avoids two ThinkPHP 5 footguns that cause
        // "No data supplied for parameters in prepared statement":
        //   (A) where('col', null) binds NULL as "= ?"
        //   (B) (clone $q)->count() + $q->select() share a bind array
        //       the first query consumes
        $apply = function ($q) use ($staff, $start, $end) {
            $q->alias('b')
              ->join('dz_seat s', 's.id = b.seat_id', 'LEFT')
              ->where('b.store_id', $staff['store_id'])
              ->where('b.deletetime', 'exp', Db::raw('IS NULL'));
            if ($start) {
                $q->where('b.book_time', '>=', strtotime($start . ' 00:00:00'));
            }
            if ($end) {
                $q->where('b.book_time', '<=', strtotime($end . ' 23:59:59'));
            }
            return $q;
        };

        $total = $apply(Db::name('book'))->count();
        $rows  = $apply(Db::name('book'))
            ->field('b.id, b.seat_id, b.type, b.name as book_name, b.sex, b.book_member, b.book_time, b.mobile, b.remark, b.is_message, s.name as seat_name, s.type as seat_type')
            ->order('b.book_time desc')
            ->page($page, $size)
            ->select();

        $list = [];
        foreach ($rows as $r) {
            $r['book_time'] = $r['book_time'] ? date('Y-m-d H:i', $r['book_time']) : null;
            $list[] = $r;
        }

        $this->success('ok', ['list' => $list, 'total' => $total]);
    }

    /**
     * TON-59/TON-55: 短信模板列表 — no params.
     * dz_message_temp schema: id, type enum('1','2'), name, content, createtime, deletetime.
     * No store_id column — templates are global, not store-scoped.
     * Auth still required so an unauthenticated client cannot probe templates.
     */
    public function store_message_list()
    {
        $this->requireStaff();
        $list = Db::name('message_temp')
            ->where('deletetime', 'exp', Db::raw('IS NULL'))
            ->field('id, type, name, content, createtime')
            ->order('id desc')
            ->select();
        $this->success('ok', ['list' => $list]);
    }

    /**
     * 补发预约确认短信 — POST {id}
     * STUB: confirms the booking exists and returns success without sending anything.
     * Real SMS provider will be wired in a later ticket.
     */
    public function send_book_message()
    {
        $staff = $this->requireStaff();
        $id = (int)$this->request->post('id');
        $book = Book::where('id', $id)->where('store_id', $staff['store_id'])->find();
        if (!$book) {
            $this->error('预约不存在');
        }
        $this->success('短信已补发（开发模式：未真实发送）');
    }

    // ===== TON-54: customers =====

    /**
     * 客户列表 — POST {page?, size?, sex?, type?, seatcate_id?, num?, avg?, lately_num?}
     *
     * Filters map to dz_book_customer columns:
     *   sex          → sex          (enum '0'|'1')
     *   type         → type         (enum '1'=午市 | '2'=晚市)
     *   seatcate_id  → seatcate_id  (single id, stored as varchar)
     *   num          → num          "min,max" (累计预约次数)
     *   avg          → avg          "min,max" (平均预约人数)
     *   lately_num   → lately_time  "fromDays,toDays" — relative to now(), see below
     *
     * lately_num is a day range like "0,30" meaning "booked within the last 0–30 days".
     * Backend converts to a unix-timestamp BETWEEN on lately_time (CLAUDE.md TON-43
     * note — this endpoint subsumes that placeholder per TON-54).
     */
    public function get_customer_list()
    {
        $staff   = $this->requireStaff();
        $storeId = $staff['store_id'];

        $page = max(1, (int)$this->request->post('page', 1));
        $size = max(1, (int)$this->request->post('size', 20));

        $sex         = trim((string)$this->request->post('sex', ''));
        $type        = trim((string)$this->request->post('type', ''));
        $seatcateId  = trim((string)$this->request->post('seatcate_id', ''));
        $num         = trim((string)$this->request->post('num', ''));
        $avg         = trim((string)$this->request->post('avg', ''));
        $latelyNum   = trim((string)$this->request->post('lately_num', ''));

        $parseRange = function ($raw) {
            $parts = explode(',', $raw);
            $min = isset($parts[0]) ? (int)$parts[0] : 0;
            $max = isset($parts[1]) ? (int)$parts[1] : 0;
            return [$min, $max];
        };

        // Apply all scoping + filter clauses to a fresh query builder.
        // We deliberately build two independent queries (one for count, one
        // for select) instead of `clone`: ThinkPHP 5.0's PDO bind array is
        // shared state on the builder, and cloning+reusing it has been
        // known to consume the binds and trigger "No data supplied for
        // parameters in prepared statement" at runtime.
        $applyFilters = function ($query) use (
            $storeId, $sex, $type, $seatcateId, $num, $avg, $latelyNum, $parseRange
        ) {
            $query->where('store_id', $storeId)
                  ->where('deletetime', 'exp', Db::raw('IS NULL'));
            if ($sex !== '')        { $query->where('sex', $sex); }
            if ($type !== '')       { $query->where('type', $type); }
            if ($seatcateId !== '') { $query->where('seatcate_id', $seatcateId); }
            if ($num !== '') {
                [$nMin, $nMax] = $parseRange($num);
                if ($nMin > 0 || $nMax > 0) {
                    if ($nMax <= 0) { $nMax = PHP_INT_MAX; }
                    if ($nMin < 0) { $nMin = 0; }
                    $query->where('num', 'between', [$nMin, $nMax]);
                }
            }
            if ($avg !== '') {
                [$aMin, $aMax] = $parseRange($avg);
                if ($aMin > 0 || $aMax > 0) {
                    if ($aMax <= 0) { $aMax = PHP_INT_MAX; }
                    if ($aMin < 0) { $aMin = 0; }
                    $query->where('avg', 'between', [$aMin, $aMax]);
                }
            }
            if ($latelyNum !== '') {
                [$fromDays, $toDays] = $parseRange($latelyNum);
                if ($fromDays > 0 || $toDays > 0) {
                    $now = time();
                    $fromTs = $now - ($toDays * 86400);
                    $toTs   = $now - ($fromDays * 86400);
                    if ($fromTs > $toTs) { [$fromTs, $toTs] = [$toTs, $fromTs]; }
                    $query->where('lately_time', 'between', [$fromTs, $toTs]);
                }
            }
            return $query;
        };

        $total = $applyFilters(Db::name('book_customer'))->count();
        $rows  = $applyFilters(Db::name('book_customer'))
            ->order('lately_time desc')
            ->page($page, $size)
            ->select();

        // Batch-resolve seatcate_id → name so each row can carry seatcate_text.
        $catIds = [];
        foreach ($rows as $r) {
            if (!empty($r['seatcate_id'])) {
                $catIds[] = (int)$r['seatcate_id'];
            }
        }
        $catMap = [];
        if ($catIds) {
            $catMap = Db::name('seatcate')
                ->where('id', 'in', array_values(array_unique($catIds)))
                ->column('name', 'id');
        }

        $typeMap = ['1' => '午市', '2' => '晚市'];

        $list = [];
        foreach ($rows as $r) {
            $catId = (int)($r['seatcate_id'] ?? 0);
            $list[] = [
                'id'             => (int)$r['id'],
                'name'           => $r['name'],
                'sex'            => $r['sex'],
                'mobile'         => $r['mobile'],
                'num'            => (int)$r['num'],
                'avg'            => (int)$r['avg'],
                'type'           => $r['type'],
                'seatcate_id'    => $r['seatcate_id'],
                'seatcate_text'  => $catMap[$catId] ?? '',
                'times_text'     => $typeMap[$r['type']] ?? '',
                'lately_time'    => $r['lately_time'] ? date('Y-m-d H:i', $r['lately_time']) : '',
            ];
        }

        $this->success('ok', ['list' => $list, 'total' => $total]);
    }
}
