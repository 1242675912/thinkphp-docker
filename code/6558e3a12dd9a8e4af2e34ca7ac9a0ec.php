<?php /*a:3:{s:43:"/var/www/html/thinkphp/view/item/index.html";i:1777297909;s:39:"/var/www/html/thinkphp/view/header.html";i:1777297817;s:39:"/var/www/html/thinkphp/view/footer.html";i:1777297818;}*/ ?>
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


<div class="categories-bar">
    <div class="container">
        <a href="/items" class="<?php if($categoryId == 0): ?>active<?php endif; ?>">全部分类</a>
        <?php if(is_array($categories) || $categories instanceof \think\Collection || $categories instanceof \think\Paginator): $i = 0; $__LIST__ = $categories;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$cat): $mod = ($i % 2 );++$i;?>
        <a href="/items?category_id=<?php echo htmlentities((string) $cat['id']); ?>&keyword=<?php echo htmlentities((string) $keyword); ?>&sort=<?php echo htmlentities((string) $sort); ?>" class="<?php if($categoryId == $cat['id']): ?>active<?php endif; ?>"><?php echo htmlentities((string) $cat['name']); ?></a>
        <?php endforeach; endif; else: echo "" ;endif; ?>
    </div>
</div>

<div class="container">
    <div class="filter-bar">
        <form action="/items" method="get" style="display:flex;gap:10px;flex:1;">
            <input type="text" name="keyword" value="<?php echo htmlentities((string) $keyword); ?>" placeholder="搜索拍品..." style="flex:1;">
            <input type="hidden" name="category_id" value="<?php echo htmlentities((string) $categoryId); ?>">
            <select name="sort" onchange="this.form.submit()">
                <option value="newest" <?php if($sort == 'newest'): ?>selected<?php endif; ?>>最新发布</option>
                <option value="ending_soon" <?php if($sort == 'ending_soon'): ?>selected<?php endif; ?>>即将结束</option>
                <option value="price_asc" <?php if($sort == 'price_asc'): ?>selected<?php endif; ?>>价格从低到高</option>
                <option value="price_desc" <?php if($sort == 'price_desc'): ?>selected<?php endif; ?>>价格从高到低</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">搜索</button>
        </form>
    </div>

    <div class="item-grid">
        <?php if(is_array($items) || $items instanceof \think\Collection || $items instanceof \think\Paginator): $i = 0; $__LIST__ = $items;if( count($__LIST__)==0 ) : echo "<div class="empty-state"><div class="icon">🔍</div><h3>没有找到拍品</h3><p>换个关键词试试</p></div>" ;else: foreach($__LIST__ as $key=>$item): $mod = ($i % 2 );++$i;?>
        <a href="/items/<?php echo htmlentities((string) $item['id']); ?>" class="item-card">
            <div class="img-wrap">
                <?php if($item->firstImage() != '/static/img/no-image.png'): ?>
                <img src="<?php echo htmlentities((string) $item->firstImage()); ?>" alt="<?php echo htmlentities((string) $item['title']); ?>">
                <?php else: ?>
                <div class="placeholder">🏺</div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="card-title"><?php echo htmlentities((string) $item['title']); ?></div>
                <div class="card-price">¥<?php echo htmlentities((string) $item['current_price']); ?> <small>起拍价 ¥<?php echo htmlentities((string) $item['starting_price']); ?></small></div>
                <div class="card-meta">
                    <span><?php echo htmlentities((string) $item->timeRemaining()); ?></span>
                    <span><?php echo htmlentities((string) $item['bid_count']); ?> 次出价</span>
                </div>
            </div>
        </a>
        <?php endforeach; endif; else: echo "<div class="empty-state"><div class="icon">🔍</div><h3>没有找到拍品</h3><p>换个关键词试试</p></div>" ;endif; ?>
    </div>

    <div class="pagination">
        <?php echo $items; ?>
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

