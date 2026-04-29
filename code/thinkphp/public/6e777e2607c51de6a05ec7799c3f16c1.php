<?php /*a:3:{s:44:"/var/www/html/thinkphp/view/admin/items.html";i:1777298040;s:39:"/var/www/html/thinkphp/view/header.html";i:1777297817;s:39:"/var/www/html/thinkphp/view/footer.html";i:1777297818;}*/ ?>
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
            <a href="/admin">控制面板</a>
            <a href="/admin/users">用户管理</a>
            <a href="/admin/items" class="active">拍品管理</a>
            <a href="/admin/orders">订单管理</a>
            <a href="/admin/categories">分类管理</a>
        </div>
        <div class="main-content">
            <h2 style="margin-bottom:20px;">拍品管理</h2>
            <form action="/admin/items" method="get" style="margin-bottom:15px;">
                <div style="display:flex;gap:10px;">
                    <input type="text" name="keyword" class="form-control" value="<?php echo htmlentities((string) $keyword); ?>" placeholder="搜索拍品标题" style="max-width:300px;">
                    <select name="status" class="form-control" style="max-width:150px;">
                        <option value="">全部状态</option>
                        <option value="pending" <?php if($status == 'pending'): ?>selected<?php endif; ?>>待审核</option>
                        <option value="active" <?php if($status == 'active'): ?>selected<?php endif; ?>>竞拍中</option>
                        <option value="sold" <?php if($status == 'sold'): ?>selected<?php endif; ?>>已成交</option>
                        <option value="ended" <?php if($status == 'ended'): ?>selected<?php endif; ?>>已结束</option>
                        <option value="cancelled" <?php if($status == 'cancelled'): ?>selected<?php endif; ?>>已取消</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">搜索</button>
                </div>
            </form>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>标题</th><th>卖家</th><th>分类</th><th>当前价</th><th>出价</th><th>状态</th><th>结束时间</th><th>操作</th></tr>
                    </thead>
                    <tbody>
                        <?php if(is_array($items) || $items instanceof \think\Collection || $items instanceof \think\Paginator): $i = 0; $__LIST__ = $items;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$item): $mod = ($i % 2 );++$i;?>
                        <tr>
                            <td><?php echo htmlentities((string) $item['id']); ?></td>
                            <td><a href="/items/<?php echo htmlentities((string) $item['id']); ?>"><?php echo htmlentities((string) $item['title']); ?></a></td>
                            <td><?php echo htmlentities((string) $item['seller']['username']); ?></td>
                            <td><?php echo htmlentities((string) $item['category']['name']); ?></td>
                            <td>¥<?php echo htmlentities((string) $item['current_price']); ?></td>
                            <td><?php echo htmlentities((string) $item['bid_count']); ?></td>
                            <td><span class="badge badge-<?php echo htmlentities((string) $item['status']); ?>"><?php echo htmlentities((string) $item->statusText()); ?></span></td>
                            <td><small><?php echo htmlentities((string) $item['end_time']); ?></small></td>
                            <td>
                                <select onchange="updateItemStatus(<?php echo htmlentities((string) $item['id']); ?>, this.value)" style="padding:4px;font-size:12px;">
                                    <option value="">操作</option>
                                    <option value="active">设为竞拍中</option>
                                    <option value="ended">结束竞拍</option>
                                    <option value="cancelled">取消</option>
                                </select>
                            </td>
                        </tr>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination"><?php echo $items; ?></div>
        </div>
    </div>
</div>
<script>
function updateItemStatus(id, status) {
    if (!status) return;
    ajax('/api/admin/item/update-status', {id: id, status: status}, function(r) {
        if (r.code === 0) { showToast('操作成功', 'success'); location.reload(); }
        else { showToast(r.msg, 'error'); }
    });
}
</script>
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

