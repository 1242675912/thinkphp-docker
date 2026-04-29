<?php /*a:3:{s:44:"/var/www/html/thinkphp/view/admin/users.html";i:1777298040;s:39:"/var/www/html/thinkphp/view/header.html";i:1777297817;s:39:"/var/www/html/thinkphp/view/footer.html";i:1777297818;}*/ ?>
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
            <a href="/admin/users" class="active">用户管理</a>
            <a href="/admin/items">拍品管理</a>
            <a href="/admin/orders">订单管理</a>
            <a href="/admin/categories">分类管理</a>
        </div>
        <div class="main-content">
            <h2 style="margin-bottom:20px;">用户管理</h2>
            <form action="/admin/users" method="get" style="margin-bottom:15px;">
                <div style="display:flex;gap:10px;">
                    <input type="text" name="keyword" class="form-control" value="<?php echo htmlentities((string) $keyword); ?>" placeholder="搜索用户名或邮箱" style="max-width:300px;">
                    <button type="submit" class="btn btn-primary btn-sm">搜索</button>
                </div>
            </form>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>用户名</th><th>邮箱</th><th>手机</th><th>余额</th><th>角色</th><th>状态</th><th>注册时间</th><th>操作</th></tr>
                    </thead>
                    <tbody>
                        <?php if(is_array($users) || $users instanceof \think\Collection || $users instanceof \think\Paginator): $i = 0; $__LIST__ = $users;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$u): $mod = ($i % 2 );++$i;?>
                        <tr>
                            <td><?php echo htmlentities((string) $u['id']); ?></td>
                            <td><?php echo htmlentities((string) $u['username']); ?></td>
                            <td><?php echo htmlentities((string) $u['email']); ?></td>
                            <td><?php echo htmlentities((string) $u['phone']); ?></td>
                            <td>¥<?php echo htmlentities((string) $u['balance']); ?></td>
                            <td><?php if($u['role'] == 'admin'): ?><span class="badge badge-sold">管理员</span><?php else: ?>用户<?php endif; ?></td>
                            <td><?php if($u['status']): ?><span class="badge badge-active">正常</span><?php else: ?><span class="badge badge-cancelled">禁用</span><?php endif; ?></td>
                            <td><small><?php echo htmlentities((string) $u['create_time']); ?></small></td>
                            <td>
                                <?php if($u['role'] != 'admin'): ?>
                                <a href="javascript:;" class="btn btn-sm <?php if($u['status']): ?>btn-secondary<?php else: ?>btn-success<?php endif; ?>" onclick="toggleUser(<?php echo htmlentities((string) $u['id']); ?>)"><?php if($u['status']): ?>禁用<?php else: ?>启用<?php endif; ?></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="pagination"><?php echo $users; ?></div>
        </div>
    </div>
</div>
<script>
function toggleUser(id) {
    ajax('/api/admin/user/toggle-status', {id: id}, function(r) {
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

