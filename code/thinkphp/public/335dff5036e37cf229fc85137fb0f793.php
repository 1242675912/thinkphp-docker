<?php /*a:3:{s:48:"/var/www/html/thinkphp/view/admin/dashboard.html";i:1777298039;s:39:"/var/www/html/thinkphp/view/header.html";i:1777297817;s:39:"/var/www/html/thinkphp/view/footer.html";i:1777297818;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>拍卖商城</title>
    <link rel="stylesheet" href="/static/css/auction.css">
</head>
<body>
<div class="header">
    <div class="container header-inner">
        <a href="/" class="logo">拍<span>卖</span>商城</a>
        <div class="nav">
            <a href="/">首页</a>
            <a href="/items">全部拍品</a>
            <?php if($currentUser): ?>
            <a href="/item/create">发布拍品</a>
            <?php endif; ?>
        </div>
        <div class="header-right">
            <?php if($currentUser): ?>
            <a href="/user/notifications" class="notif-badge">
                消息
                <span class="badge" id="notifCount"><?php if($currentUser->unreadNotificationCount() > 0): ?><?php echo htmlentities((string) $currentUser->unreadNotificationCount()); ?><?php endif; ?></span>
            </a>
            <div class="user-dropdown">
                <a href="javascript:;"><?php echo htmlentities((string) $currentUser['username']); ?> <span style="font-size:10px;">&#9660;</span></a>
                <div class="user-dropdown-menu">
                    <a href="/user/profile">个人中心</a>
                    <a href="/user/bids">我的出价</a>
                    <a href="/user/watchlist">我的关注</a>
                    <a href="/user/orders">我的订单</a>
                    <a href="/item/my">我的拍品</a>
                    <?php if($currentUser->role == 'admin'): ?>
                    <a href="/admin" style="color:var(--primary);">管理后台</a>
                    <?php endif; ?>
                    <a href="/auth/logout">退出登录</a>
                </div>
            </div>
            <?php else: ?>
            <a href="/auth/login">登录</a>
            <a href="/auth/register" class="btn btn-primary btn-sm">注册</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<div id="toast" class="toast"></div>

<div class="container">
    <div class="page-layout">
        <div class="sidebar">
            <div class="sidebar-title">管理后台</div>
            <a href="/admin" class="active">控制面板</a>
            <a href="/admin/users">用户管理</a>
            <a href="/admin/items">拍品管理</a>
            <a href="/admin/orders">订单管理</a>
            <a href="/admin/categories">分类管理</a>
        </div>
        <div class="main-content">
            <h2 style="margin-bottom:20px;">控制面板</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="number"><?php echo htmlentities((string) $stats['users']); ?></div>
                    <div class="label">注册用户</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo htmlentities((string) $stats['activeItems']); ?></div>
                    <div class="label">竞拍中</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo htmlentities((string) $stats['items']); ?></div>
                    <div class="label">总拍品</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo htmlentities((string) $stats['orders']); ?></div>
                    <div class="label">总订单</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo htmlentities((string) $stats['pendingOrders']); ?></div>
                    <div class="label">待付款</div>
                </div>
                <div class="stat-card">
                    <div class="number">¥<?php echo htmlentities((string) $stats['totalRevenue']); ?></div>
                    <div class="label">总收入</div>
                </div>
            </div>

            <div class="section-title" style="font-size:16px;margin-top:10px;">最新拍品</div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>标题</th><th>卖家</th><th>价格</th><th>状态</th><th>时间</th></tr>
                    </thead>
                    <tbody>
                        <?php if(is_array($recentItems) || $recentItems instanceof \think\Collection || $recentItems instanceof \think\Paginator): $i = 0; $__LIST__ = $recentItems;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$item): $mod = ($i % 2 );++$i;?>
                        <tr>
                            <td><?php echo htmlentities((string) $item['id']); ?></td>
                            <td><a href="/items/<?php echo htmlentities((string) $item['id']); ?>"><?php echo htmlentities((string) $item['title']); ?></a></td>
                            <td><?php echo htmlentities((string) $item['seller']['username']); ?></td>
                            <td>¥<?php echo htmlentities((string) $item['current_price']); ?></td>
                            <td><span class="badge badge-<?php echo htmlentities((string) $item['status']); ?>"><?php echo htmlentities((string) $item->statusText()); ?></span></td>
                            <td><small><?php echo htmlentities((string) $item['create_time']); ?></small></td>
                        </tr>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="section-title" style="font-size:16px;margin-top:20px;">最新订单</div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>订单号</th><th>拍品</th><th>买家</th><th>金额</th><th>状态</th><th>时间</th></tr>
                    </thead>
                    <tbody>
                        <?php if(is_array($recentOrders) || $recentOrders instanceof \think\Collection || $recentOrders instanceof \think\Paginator): $i = 0; $__LIST__ = $recentOrders;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$order): $mod = ($i % 2 );++$i;?>
                        <tr>
                            <td><small><?php echo htmlentities((string) $order['order_no']); ?></small></td>
                            <td><?php echo htmlentities((string) $order['item']['title']); ?></td>
                            <td><?php echo htmlentities((string) $order['buyer']['username']); ?></td>
                            <td>¥<?php echo htmlentities((string) $order['amount']); ?></td>
                            <td><span class="badge badge-<?php echo htmlentities((string) $order['status']); ?>"><?php echo htmlentities((string) $order->statusText()); ?></span></td>
                            <td><small><?php echo htmlentities((string) $order['create_time']); ?></small></td>
                        </tr>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="footer">
    <div class="container">
        <p>&copy; 2026 拍卖商城 - ThinkPHP Auction System</p>
    </div>
</div>
<script>
function showToast(msg, type) {
    var t = document.getElementById('toast');
    t.textContent = msg;
    t.className = 'toast toast-' + type + ' show';
    setTimeout(function() { t.classList.remove('show'); }, 3000);
}

function ajax(url, data, cb) {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    cb(JSON.parse(xhr.responseText));
                } catch(e) {
                    cb({code: 1, msg: '服务器错误'});
                }
            } else {
                cb({code: 1, msg: '网络错误'});
            }
        }
    };
    var params = [];
    for (var k in data) {
        if (data.hasOwnProperty(k)) {
            params.push(encodeURIComponent(k) + '=' + encodeURIComponent(data[k]));
        }
    }
    xhr.send(params.join('&'));
}

// Update notification count
function updateNotifCount() {
    var badge = document.getElementById('notifCount');
    if (!badge) return;
    var xhr = new XMLHttpRequest();
    xhr.open('GET', '/api/user/unread-count', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                var r = JSON.parse(xhr.responseText);
                if (r.code === 0 && r.count > 0) {
                    badge.textContent = r.count;
                } else {
                    badge.textContent = '';
                }
            } catch(e) {}
        }
    };
    xhr.send();
}
setInterval(updateNotifCount, 30000);
</script>
</body>
</html>

