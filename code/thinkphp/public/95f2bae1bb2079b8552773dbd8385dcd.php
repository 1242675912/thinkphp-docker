<?php /*a:3:{s:49:"/var/www/html/thinkphp/view/admin/categories.html";i:1777298041;s:39:"/var/www/html/thinkphp/view/header.html";i:1777297817;s:39:"/var/www/html/thinkphp/view/footer.html";i:1777297818;}*/ ?>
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
            <a href="/admin/items">拍品管理</a>
            <a href="/admin/orders">订单管理</a>
            <a href="/admin/categories" class="active">分类管理</a>
        </div>
        <div class="main-content">
            <h2 style="margin-bottom:20px;">分类管理</h2>

            <form id="categoryForm" style="display:flex;gap:10px;margin-bottom:20px;">
                <input type="hidden" name="id" id="catId">
                <input type="text" name="name" id="catName" class="form-control" placeholder="分类名称" required style="max-width:200px;">
                <input type="text" name="sort_order" id="catOrder" class="form-control" placeholder="排序" value="0" style="max-width:80px;">
                <input type="text" name="description" id="catDesc" class="form-control" placeholder="描述" style="max-width:300px;">
                <button type="submit" class="btn btn-primary btn-sm">保存</button>
                <button type="button" class="btn btn-secondary btn-sm" id="cancelEdit" style="display:none;">取消</button>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>名称</th><th>描述</th><th>排序</th><th>操作</th></tr>
                    </thead>
                    <tbody>
                        <?php if(is_array($categories) || $categories instanceof \think\Collection || $categories instanceof \think\Paginator): $i = 0; $__LIST__ = $categories;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$cat): $mod = ($i % 2 );++$i;?>
                        <tr>
                            <td><?php echo htmlentities((string) $cat['id']); ?></td>
                            <td><?php echo htmlentities((string) $cat['name']); ?></td>
                            <td><?php echo htmlentities((string) $cat['description']); ?></td>
                            <td><?php echo htmlentities((string) $cat['sort_order']); ?></td>
                            <td>
                                <a href="javascript:;" class="btn btn-sm btn-outline" onclick="editCat(<?php echo htmlentities((string) $cat['id']); ?>,'<?php echo htmlentities((string) $cat['name']); ?>','<?php echo htmlentities((string) $cat['sort_order']); ?>','<?php echo htmlentities((string) $cat['description']); ?>')">编辑</a>
                                <a href="javascript:;" class="btn btn-sm btn-secondary" onclick="deleteCat(<?php echo htmlentities((string) $cat['id']); ?>)">删除</a>
                            </td>
                        </tr>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('categoryForm').onsubmit = function(e) {
    e.preventDefault();
    var data = {
        id: this.id.value,
        name: this.name.value,
        sort_order: this.sort_order.value,
        description: this.description.value
    };
    ajax('/api/admin/category/save', data, function(r) {
        if (r.code === 0) { showToast('保存成功', 'success'); location.reload(); }
        else { showToast(r.msg, 'error'); }
    });
};

function editCat(id, name, order, desc) {
    document.getElementById('catId').value = id;
    document.getElementById('catName').value = name;
    document.getElementById('catOrder').value = order;
    document.getElementById('catDesc').value = desc;
    document.getElementById('cancelEdit').style.display = 'inline-block';
}

document.getElementById('cancelEdit').onclick = function() {
    document.getElementById('categoryForm').reset();
    document.getElementById('catId').value = '';
    this.style.display = 'none';
};

function deleteCat(id) {
    if (!confirm('确定要删除此分类？')) return;
    ajax('/api/admin/category/delete', {id: id}, function(r) {
        if (r.code === 0) { showToast('删除成功', 'success'); location.reload(); }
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

