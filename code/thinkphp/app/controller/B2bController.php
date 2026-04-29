<?php
declare (strict_types = 1);

namespace app\controller;

use app\BaseController;
use app\model\Category;
use app\model\Item;
use app\model\User;
use app\model\Order;
use app\model\Address;

class B2bController extends BaseController
{
    public function products()
    {
        $page = intval($this->request->get('page', 1));
        $pageSize = intval($this->request->get('page_size', 10));
        $items = Item::where('status', 'active')->order('id', 'desc')->page($page, $pageSize)->select();
        $products = $items->map(function ($item) { return $this->formatProduct($item); });
        return json(['products' => $products]);
    }

    public function productDetail($id)
    {
        $item = Item::with(['category', 'seller'])->find($id);
        if (!$item) return json(['error' => '商品不存在'], 404);
        return json(['product' => $this->formatProduct($item, true)]);
    }

    public function recommended()
    {
        $items = Item::where('status', 'active')->order('view_count', 'desc')->limit(6)->select();
        return json(['products' => $items->map(function ($item) { return $this->formatProduct($item); })]);
    }

    public function search()
    {
        $keyword = $this->request->get('keyword', '');
        $page = intval($this->request->get('page', 1));
        $pageSize = intval($this->request->get('page_size', 10));
        $query = Item::where('status', 'active');
        if ($keyword) $query->where('title', 'like', "%{$keyword}%");
        return json(['products' => $query->order('id', 'desc')->page($page, $pageSize)->select()->map(function ($item) { return $this->formatProduct($item); })]);
    }

    public function categories()
    {
        $categories = Category::order('sort_order', 'asc')->select()->toArray();
        $icons = ['/static/cat1.png', '/static/cat2.png', '/static/cat3.png', '/static/cat4.png'];
        foreach ($categories as $i => &$cat) $cat['icon'] = $icons[$i % count($icons)];
        return json(['categories' => $categories]);
    }

    public function categoryProducts($categoryId)
    {
        $page = intval($this->request->get('page', 1));
        $pageSize = intval($this->request->get('page_size', 10));
        return json(['products' => Item::where('category_id', $categoryId)->where('status', 'active')->order('id', 'desc')->page($page, $pageSize)->select()->map(function ($item) { return $this->formatProduct($item); })]);
    }

    public function login()
    {
        $username = $this->request->post('username', '');
        $password = $this->request->post('password', '');
        if (!$username || !$password) return json(['message' => '用户名和密码不能为空'], 400);
        $user = User::login($username, $password);
        if (!$user) return json(['message' => '用户名或密码错误'], 401);
        $token = md5($user->id . $user->password . time() . uniqid());
        self::saveToken($token, $user->id);
        return json(['token' => $token, 'user' => $this->formatUser($user)]);
    }

    public function register()
    {
        $data = $this->request->post();
        if (User::where('username', $data['username'] ?? '')->find()) return json(['message' => '用户名已存在'], 400);
        if (empty($data['password']) || strlen($data['password']) < 6) return json(['message' => '密码至少6位'], 400);
        $user = User::create(['username' => $data['username'], 'password' => password_hash($data['password'], PASSWORD_DEFAULT), 'email' => $data['email'] ?? '', 'role' => 'user', 'status' => 1]);
        return json(['message' => '注册成功', 'user' => $this->formatUser($user)]);
    }

    public function userProfile()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        return json($this->formatUser($user));
    }

    public function updateProfile()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $data = $this->request->put();
        foreach (['nickname', 'email', 'phone', 'avatar'] as $field) {
            if (isset($data[$field])) $user->$field = $data[$field];
        }
        $user->save();
        return json(['message' => '更新成功', 'user' => $this->formatUser($user)]);
    }

    public function addresses()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        return json(['addresses' => Address::where('user_id', $user->id)->select()]);
    }

    public function addAddress()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $data = $this->request->post();
        $data['user_id'] = $user->id;
        return json(['message' => '添加成功', 'address' => Address::create($data)]);
    }

    public function favorites()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $page = intval($this->request->get('page', 1));
        $pageSize = intval($this->request->get('page_size', 10));
        return json(['products' => $user->watchlist()->page($page, $pageSize)->select()->map(function ($item) { return $this->formatProduct($item); })]);
    }

    public function addFavorite()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $productId = $this->request->post('product_id');
        if (!$productId) return json(['message' => '参数错误'], 400);
        $exists = \app\model\Watchlist::where('user_id', $user->id)->where('item_id', $productId)->find();
        if (!$exists) \app\model\Watchlist::create(['user_id' => $user->id, 'item_id' => $productId]);
        return json(['message' => '收藏成功']);
    }

    public function removeFavorite()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $productId = $this->request->post('product_id');
        \app\model\Watchlist::where('user_id', $user->id)->where('item_id', $productId)->delete();
        return json(['message' => '已取消收藏']);
    }

    public function cartList()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $items = [];
        foreach (self::getUserCart($user->id) as $ci) {
            $p = Item::find($ci['product_id']);
            if ($p) $items[] = ['id' => $ci['product_id'], 'product_id' => $p->id, 'product_name' => $p->title, 'image' => $p->firstImage(), 'price' => $p->starting_price, 'quantity' => $ci['quantity'], 'selected' => true];
        }
        return json(['items' => $items]);
    }

    public function cartAdd()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $productId = $this->request->post('product_id');
        $quantity = intval($this->request->post('quantity', 1));
        $cart = self::getUserCart($user->id);
        $found = false;
        foreach ($cart as &$item) { if ($item['product_id'] == $productId) { $item['quantity'] += $quantity; $found = true; break; } }
        if (!$found) $cart[] = ['product_id' => $productId, 'quantity' => $quantity];
        self::saveUserCart($user->id, $cart);
        return json(['message' => '已加入购物车']);
    }

    public function cartUpdate($id)
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $quantity = intval($this->request->put('quantity', 1));
        $cart = self::getUserCart($user->id);
        foreach ($cart as &$item) { if ($item['product_id'] == $id) { $item['quantity'] = max(1, $quantity); break; } }
        self::saveUserCart($user->id, $cart);
        return json(['message' => '更新成功']);
    }

    public function cartRemove()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $id = $this->request->post('id');
        $cart = array_filter(self::getUserCart($user->id), function ($item) use ($id) { return $item['product_id'] != $id; });
        self::saveUserCart($user->id, array_values($cart));
        return json(['message' => '已删除']);
    }

    public function cartClear()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        self::saveUserCart($user->id, []);
        return json(['message' => '已清空']);
    }

    public function cartCheckout()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        return json(['message' => '结算成功', 'order_id' => 0]);
    }

    public function createOrder()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $data = $this->request->post();
        $order = Order::create(['order_no' => Order::generateOrderNo(), 'buyer_id' => $user->id, 'total_amount' => $data['total_amount'] ?? 0, 'status' => 'pending_payment']);
        return json(['message' => '创建成功', 'order' => $order]);
    }

    public function orderList()
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $page = intval($this->request->get('page', 1));
        $status = $this->request->get('status');
        $query = Order::where('buyer_id', $user->id);
        if ($status && $status !== '0') {
            $sm = [1 => 'pending_payment', 2 => 'paid', 3 => 'shipped', 4 => 'completed'];
            $sk = $sm[(int)$status] ?? null;
            if ($sk) $query->where('status', $sk);
        }
        $orders = $query->order('id', 'desc')->page($page, 10)->select()->toArray();
        $sm = ['pending_payment' => 1, 'paid' => 2, 'shipped' => 3, 'delivered' => 3, 'completed' => 4, 'cancelled' => -1];
        foreach ($orders as &$order) $order['status'] = $sm[$order['status']] ?? 0;
        return json(['orders' => $orders]);
    }

    public function orderDetail($id)
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $order = Order::with(['address', 'item'])->find($id);
        if (!$order) return json(['error' => '订单不存在'], 404);
        $sm = ['pending_payment' => 1, 'paid' => 2, 'shipped' => 3, 'delivered' => 3, 'completed' => 4, 'cancelled' => -1];
        $orderArr = $order->toArray();
        $orderArr['status'] = $sm[$order['status']] ?? 0;
        $orderArr['items'] = [];
        if ($order->item) $orderArr['items'][] = ['id' => $order->item->id, 'product_name' => $order->item->title, 'image' => $order->item->firstImage(), 'price' => $order->item->starting_price, 'quantity' => 1];
        return json(['order' => $orderArr]);
    }

    public function cancelOrder($id)
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $order = Order::find($id);
        if ($order && $order->buyer_id == $user->id) { $order->status = 'cancelled'; $order->save(); }
        return json(['message' => '已取消']);
    }

    public function confirmOrder($id)
    {
        $user = $this->getB2bUser();
        if (!$user) return json(['message' => '未登录'], 401);
        $order = Order::find($id);
        if ($order && $order->buyer_id == $user->id) { $order->status = 'completed'; $order->save(); }
        return json(['message' => '已确认收货']);
    }

    public function orderLogistics($id)
    {
        return json(['message' => '暂无物流信息']);
    }

    public function payOrder()
    {
        return json(['message' => '支付功能开发中']);
    }

    private function formatProduct($item, bool $detail = false): array
    {
        $data = [
            'id' => $item->id, 'name' => $item->title, 'description' => $item->description,
            'image' => $item->firstImage(), 'images' => $item->imageList() ?: [$item->firstImage()],
            'price' => $item->starting_price, 'original_price' => $item->reserve_price ?: $item->starting_price,
            'sales' => $item->view_count % 1000, 'category_id' => $item->category_id,
            'min_order_quantity' => 1, 'unit' => '件', 'created_at' => $item->created_at,
        ];
        if ($detail) {
            $data['content'] = $item->description;
            $data['detail'] = $item->description;
            $data['category'] = $item->category ? $item->category->name : '';
            $data['seller'] = $item->seller ? $item->seller->username : '';
        }
        return $data;
    }

    private function formatUser($user): array
    {
        return [
            'id' => $user->id, 'username' => $user->username, 'nickname' => $user->nickname ?: $user->username,
            'email' => $user->email, 'phone' => $user->phone, 'avatar' => $user->avatar ?: '/static/avatar.png',
            'role' => $user->role, 'level_name' => $user->role === 'admin' ? '企业会员' : '普通会员',
        ];
    }

    private static function tokenDir(): string
    {
        $dir = app()->getRuntimePath() . 'b2b';
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        return $dir;
    }

    private static function loadTokens(): array
    {
        $file = self::tokenDir() . '/tokens.php';
        if (!file_exists($file)) return [];
        return json_decode(substr(file_get_contents($file), 15), true) ?: [];
    }

    private static function saveTokens(array $tokens): void
    {
        file_put_contents(self::tokenDir() . '/tokens.php', '<?php exit();?>' . json_encode($tokens));
    }

    public static function saveToken(string $token, int $userId): void
    {
        $tokens = self::loadTokens();
        $tokens[$token] = $userId;
        if (count($tokens) > 100) $tokens = array_slice($tokens, -100, null, true);
        self::saveTokens($tokens);
    }

    private function getB2bUser(): ?User
    {
        $auth = $this->request->header('Authorization');
        if ($auth && preg_match('/^Bearer\s+(.+)$/i', $auth, $m)) {
            $tokens = self::loadTokens();
            if (isset($tokens[$m[1]])) return User::find($tokens[$m[1]]);
        }
        $userId = session('b2b_user_id') ?: session('user_id');
        return $userId ? User::find($userId) : null;
    }

    private static function getUserCart(int $userId): array
    {
        $file = self::tokenDir() . '/cart_' . $userId . '.php';
        if (!file_exists($file)) return [];
        return json_decode(substr(file_get_contents($file), 15), true) ?: [];
    }

    private static function saveUserCart(int $userId, array $cart): void
    {
        file_put_contents(self::tokenDir() . '/cart_' . $userId . '.php', '<?php exit();?>' . json_encode(array_values($cart)));
    }
}
