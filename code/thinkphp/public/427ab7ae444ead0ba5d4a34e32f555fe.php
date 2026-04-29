<?php /*a:3:{s:44:"/var/www/html/thinkphp/view/item/create.html";i:1777297911;s:39:"/var/www/html/thinkphp/view/header.html";i:1777297817;s:39:"/var/www/html/thinkphp/view/footer.html";i:1777297818;}*/ ?>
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

<div class="container" style="padding:30px 15px;">
    <div class="main-content" style="max-width:800px;margin:0 auto;">
        <h2 style="margin-bottom:20px;">发布拍品</h2>
        <form id="itemForm">
            <div class="form-group">
                <label>拍品标题</label>
                <input type="text" name="title" class="form-control" placeholder="输入拍品标题" required>
            </div>

            <div class="form-group">
                <label>分类</label>
                <select name="category_id" class="form-control" required>
                    <option value="">请选择分类</option>
                    <?php if(is_array($categories) || $categories instanceof \think\Collection || $categories instanceof \think\Paginator): $i = 0; $__LIST__ = $categories;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$cat): $mod = ($i % 2 );++$i;?>
                    <option value="<?php echo htmlentities((string) $cat['id']); ?>"><?php echo htmlentities((string) $cat['name']); ?></option>
                    <?php endforeach; endif; else: echo "" ;endif; ?>
                </select>
            </div>

            <div class="form-group">
                <label>拍品描述</label>
                <textarea name="description" class="form-control" rows="6" placeholder="详细描述拍品信息，包括品相、来源、附件等" required></textarea>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div class="form-group">
                    <label>起拍价 (¥)</label>
                    <input type="number" name="starting_price" class="form-control" step="0.01" min="0.01" required>
                </div>
                <div class="form-group">
                    <label>保留价 (¥) <small style="color:var(--text-light);">(可选)</small></label>
                    <input type="number" name="reserve_price" class="form-control" step="0.01" min="0" placeholder="0表示无保留价">
                </div>
                <div class="form-group">
                    <label>加价幅度 (¥)</label>
                    <input type="number" name="increment_amount" class="form-control" step="0.01" min="0.01" value="100">
                </div>
                <div class="form-group">
                    <label>开始时间</label>
                    <input type="datetime-local" name="start_time" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>结束时间</label>
                    <input type="datetime-local" name="end_time" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label>图片</label>
                <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                <div id="imagePreview" style="display:flex;gap:10px;margin-top:10px;"></div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">发布拍品</button>
        </form>
    </div>
</div>

<script>
document.getElementById('itemForm').onsubmit = function(e) {
    e.preventDefault();
    var formData = new FormData(this);
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '/api/item/save', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            try {
                var r = JSON.parse(xhr.responseText);
                if (r.code === 0) {
                    showToast('发布成功！', 'success');
                    setTimeout(function() { window.location.href = '/items/' + r.data.id; }, 1000);
                } else {
                    showToast(r.msg, 'error');
                }
            } catch(e) {
                showToast('服务器错误', 'error');
            }
        }
    };
    xhr.send(formData);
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

