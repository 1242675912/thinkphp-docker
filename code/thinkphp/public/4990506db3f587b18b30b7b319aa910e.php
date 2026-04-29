<?php /*a:3:{s:38:"/var/www/html/thinkphp/view/index.html";i:1777301148;s:39:"/var/www/html/thinkphp/view/header.html";i:1777297817;s:39:"/var/www/html/thinkphp/view/footer.html";i:1777297818;}*/ ?>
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


<div class="hero">
    <div class="container">
        <h1>发现珍品, 竞拍心仪好物</h1>
        <p>在线拍卖平台，汇聚艺术品、收藏品、奢侈品等各类珍品</p>
        <form action="/items" method="get" class="search-box">
            <input type="text" name="keyword" placeholder="搜索拍品...">
            <button type="submit">搜索</button>
        </form>
    </div>
</div>

<div class="categories-bar">
    <div class="container">
        <a href="/items" class="active">全部分类</a>
        <?php if(is_array($categories) || $categories instanceof \think\Collection || $categories instanceof \think\Paginator): $i = 0; $__LIST__ = $categories;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$cat): $mod = ($i % 2 );++$i;?>
        <a href="/items?category_id=<?php echo htmlentities((string) $cat['id']); ?>"><?php echo htmlentities((string) $cat['name']); ?></a>
        <?php endforeach; endif; else: echo "" ;endif; ?>
    </div>
</div>

<div class="container">
    <div class="section-title">
        <span>即将结束</span>
        <a href="/items?sort=ending_soon" class="more">查看更多 &raquo;</a>
    </div>
    <div class="item-grid">
        <?php if(is_array($activeItems) || $activeItems instanceof \think\Collection || $activeItems instanceof \think\Paginator): $i = 0; $__LIST__ = $activeItems;if( count($__LIST__)==0 ) : echo "暂时没有拍卖品" ;else: foreach($__LIST__ as $key=>$item): $mod = ($i % 2 );++$i;?>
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
        <?php endforeach; endif; else: echo "暂时没有拍卖品" ;endif; ?>
    </div>

    <div class="section-title">
        <span>热门拍品</span>
        <a href="/items" class="more">查看更多 &raquo;</a>
    </div>
    <div class="item-grid">
        <?php if(is_array($hotItems) || $hotItems instanceof \think\Collection || $hotItems instanceof \think\Paginator): $i = 0; $__LIST__ = $hotItems;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$item): $mod = ($i % 2 );++$i;?>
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
                    <span><?php echo htmlentities((string) $item['view_count']); ?> 次浏览</span>
                </div>
            </div>
        </a>
        <?php endforeach; endif; else: echo "" ;endif; ?>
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

