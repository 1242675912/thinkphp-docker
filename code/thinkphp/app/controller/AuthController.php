<?php
declare (strict_types = 1);

namespace app\controller;

use app\BaseController;
use app\model\User;
use think\facade\Session;
use think\facade\View;

class AuthController extends BaseController
{
    public function login()
    {
        if (User::isLoggedIn()) {
            return redirect('/');
        }
        return view();
    }

    public function doLogin()
    {
        $username = $this->request->param('username', '');
        $password = $this->request->param('password', '');

        if (!$username || !$password) {
            return json(['code' => 1, 'msg' => '请输入用户名和密码']);
        }

        $user = User::login($username, $password);
        if ($user) {
            return json(['code' => 0, 'msg' => '登录成功']);
        }
        return json(['code' => 1, 'msg' => '用户名或密码错误']);
    }

    public function register()
    {
        if (User::isLoggedIn()) {
            return redirect('/');
        }
        return view();
    }

    public function doRegister()
    {
        $data = $this->request->param();

        $validate = new \think\Validate();
        $validate->rule([
            'username' => 'require|length:3,20|alphaNum',
            'email' => 'require|email',
            'password' => 'require|length:6,30',
            'confirm_password' => 'require|confirm:password',
        ]);

        if (!$validate->check($data)) {
            return json(['code' => 1, 'msg' => $validate->getError()]);
        }

        if (User::where('username', $data['username'])->find()) {
            return json(['code' => 1, 'msg' => '用户名已存在']);
        }

        if (User::where('email', $data['email'])->find()) {
            return json(['code' => 1, 'msg' => '邮箱已被注册']);
        }

        $user = new User();
        $user->username = $data['username'];
        $user->email = $data['email'];
        $user->password = password_hash($data['password'], PASSWORD_DEFAULT);
        $user->save();

        Session::set('user_id', $user->id);

        return json(['code' => 0, 'msg' => '注册成功']);
    }

    public function logout()
    {
        Session::delete('user_id');
        return redirect('/');
    }
}
