<?php /*a:3:{s:44:"/var/www/html/thinkphp/view/item/detail.html";i:1777297910;s:39:"/var/www/html/thinkphp/view/header.html";i:1777297817;s:39:"/var/www/html/thinkphp/view/footer.html";i:1777297818;}*/ ?>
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
    <div class="item-detail">
        <div class="gallery">
            <div class="main-img">
                <?php if($item->firstImage() != '/static/img/no-image.png'): ?>
                <img src="<?php echo htmlentities((string) $item->firstImage()); ?>" alt="<?php echo htmlentities((string) $item['title']); ?>">
                <?php else: ?>
                <span>🏺</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="info-panel">
            <h1><?php echo htmlentities((string) $item['title']); ?></h1>
            <div class="price-display">
                <div class="label">当前出价</div>
                <div class="amount">¥<?php echo htmlentities((string) $item['current_price']); ?></div>
                <div style="font-size:13px;color:var(--text-light);margin-top:4px;">
                    起拍价 ¥<?php echo htmlentities((string) $item['starting_price']); if($item['reserve_price'] > 0): ?>
                    &nbsp;|&nbsp; 保留价 ¥<?php echo htmlentities((string) $item['reserve_price']); ?>
                    <?php endif; ?>
                    &nbsp;|&nbsp; 加价幅度 ¥<?php echo htmlentities((string) $item['increment_amount']); ?>
                </div>
            </div>

            <div class="meta-row">
                <span class="label">状态</span>
                <span><span class="badge badge-<?php echo htmlentities((string) $item['status']); ?>"><?php echo htmlentities((string) $item->statusText()); ?></span></span>
            </div>
            <div class="meta-row">
                <span class="label">剩余时间</span>
                <span style="color:var(--primary);font-weight:600;"><?php echo htmlentities((string) $item->timeRemaining()); ?></span>
            </div>
            <div class="meta-row">
                <span class="label">结束时间</span>
                <span><?php echo htmlentities((string) $item['end_time']); ?></span>
            </div>
            <div class="meta-row">
                <span class="label">发布者</span>
                <span><?php echo htmlentities((string) $item['seller']['username']); ?></span>
            </div>
            <div class="meta-row">
                <span class="label">分类</span>
                <span><?php echo htmlentities((string) $item['category']['name']); ?></span>
            </div>
            <div class="meta-row">
                <span class="label">出价次数</span>
                <span><?php echo htmlentities((string) $item['bid_count']); ?> 次</span>
            </div>
            <div class="meta-row">
                <span class="label">浏览</span>
                <span><?php echo htmlentities((string) $item['view_count']); ?> 次</span>
            </div>

            <?php if($item['status'] == 'active' && strtotime($item['end_time']) > time()): if($currentUser && $currentUser->id != $item['seller_id']): ?>
            <form id="bidForm" class="bid-form">
                <input type="hidden" name="item_id" value="<?php echo htmlentities((string) $item['id']); ?>">
                <input type="number" name="amount" id="bidAmount"
                       value="<?php echo htmlentities((string) $item['current_price'] + $item['increment_amount']); ?>"
                       step="<?php echo htmlentities((string) $item['increment_amount']); ?>"
                       min="<?php echo htmlentities((string) $item['current_price'] + $item['increment_amount']); ?>"
                       required>
                <button type="submit">出价</button>
            </form>
            <div style="display:flex;gap:10px;margin-top:10px;">
                <?php if($currentUser): ?>
                <button class="btn btn-outline btn-sm" id="watchlistBtn" data-item-id="<?php echo htmlentities((string) $item['id']); ?>" style="flex:1;">
                    <?php if($inWatchlist): ?>★ 已关注<?php else: ?>☆ 关注<?php endif; ?>
                </button>
                <?php endif; ?>
            </div>
            <?php elseif(!$currentUser): ?>
            <div class="alert alert-info" style="margin-top:15px;">
                <a href="/auth/login">登录</a> 后参与竞拍
            </div>
            <?php endif; ?>
            <?php endif; if($item['description']): ?>
            <div style="margin-top:20px;">
                <h4 style="margin-bottom:8px;">拍品描述</h4>
                <div style="font-size:14px;color:var(--text-light);line-height:1.8;white-space:pre-wrap;">
                    <?php echo htmlentities((string) $item['description']); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="section-title"><span>出价记录</span></div>
    <div class="bid-history" style="margin-bottom:30px;">
        <?php if(count($bids) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>出价者</th>
                    <th>出价金额</th>
                    <th>时间</th>
                </tr>
            </thead>
            <tbody>
                <?php if(is_array($bids) || $bids instanceof \think\Collection || $bids instanceof \think\Paginator): $i = 0; $__LIST__ = $bids;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$bid): $mod = ($i % 2 );++$i;?>
                <tr>
                    <td><?php echo htmlentities((string) $bid['user']['username']); ?></td>
                    <td style="color:var(--primary);font-weight:600;">¥<?php echo htmlentities((string) $bid['amount']); ?></td>
                    <td><?php echo htmlentities((string) $bid['create_time']); ?></td>
                </tr>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <div class="icon">📋</div>
            <h3>暂无出价记录</h3>
            <p>快来成为第一个出价者</p>
        </div>
        <?php endif; ?>
    </div>

    <?php if(count($relatedItems) > 0): ?>
    <div class="section-title"><span>相关推荐</span></div>
    <div class="item-grid">
        <?php if(is_array($relatedItems) || $relatedItems instanceof \think\Collection || $relatedItems instanceof \think\Paginator): $i = 0; $__LIST__ = $relatedItems;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$ri): $mod = ($i % 2 );++$i;?>
        <a href="/items/<?php echo htmlentities((string) $ri['id']); ?>" class="item-card">
            <div class="img-wrap">
                <?php if($ri->firstImage() != '/static/img/no-image.png'): ?>
                <img src="<?php echo htmlentities((string) $ri->firstImage()); ?>" alt="<?php echo htmlentities((string) $ri['title']); ?>">
                <?php else: ?>
                <div class="placeholder">🏺</div>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="card-title"><?php echo htmlentities((string) $ri['title']); ?></div>
                <div class="card-price">¥<?php echo htmlentities((string) $ri['current_price']); ?></div>
                <div class="card-meta"><span><?php echo htmlentities((string) $ri->timeRemaining()); ?></span></div>
            </div>
        </a>
        <?php endforeach; endif; else: echo "" ;endif; ?>
    </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('bidForm') && document.getElementById('bidForm').onsubmit = function(e) {
    e.preventDefault();
    var data = {
        item_id: this.item_id.value,
        amount: this.amount.value
    };
    ajax('/api/bid/place', data, function(r) {
        if (r.code === 0) {
            showToast('出价成功！', 'success');
            setTimeout(function() { location.reload(); }, 1000);
        } else {
            showToast(r.msg, 'error');
        }
    });
};

document.getElementById('watchlistBtn') && document.getElementById('watchlistBtn').onclick = function() {
    ajax('/api/user/watchlist/toggle', {item_id: this.dataset.itemId}, function(r) {
        if (r.code === 0) {
            if (r.data.watchlisted) {
                document.getElementById('watchlistBtn').textContent = '★ 已关注';
            } else {
                document.getElementById('watchlistBtn').textContent = '☆ 关注';
            }
            showToast(r.msg, 'success');
        } else {
            showToast(r.msg, 'error');
        }
    });
};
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

