<?php
declare (strict_types = 1);

namespace app\controller;

use app\BaseController;
use app\model\Address;
use app\model\User;

class AddressController extends BaseController
{
    protected function initialize()
    {
        parent::initialize();
        $user = User::getLoginUser();
        if (!$user) {
            redirect('/auth/login')->send();
            exit;
        }
    }

    public function index()
    {
        $user = User::getLoginUser();
        $addresses = Address::where('user_id', $user->id)->order('is_default', 'desc')->select();
        return json(['code' => 0, 'data' => $addresses]);
    }

    public function save()
    {
        $user = User::getLoginUser();
        $data = $this->request->param();

        $validate = new \think\Validate();
        $validate->rule([
            'receiver_name' => 'require',
            'receiver_phone' => 'require',
            'detail_address' => 'require',
        ]);

        if (!$validate->check($data)) {
            return json(['code' => 1, 'msg' => $validate->getError()]);
        }

        if (!empty($data['is_default'])) {
            Address::where('user_id', $user->id)->update(['is_default' => 0]);
        }

        if (!empty($data['id'])) {
            $address = Address::where('id', $data['id'])->where('user_id', $user->id)->find();
            if ($address) {
                $address->save($data);
                return json(['code' => 0, 'msg' => '更新成功']);
            }
        }

        $data['user_id'] = $user->id;
        $address = Address::create($data);
        return json(['code' => 0, 'msg' => '添加成功', 'data' => $address]);
    }

    public function delete()
    {
        $user = User::getLoginUser();
        $id = (int) $this->request->param('id');
        Address::where('id', $id)->where('user_id', $user->id)->delete();
        return json(['code' => 0, 'msg' => '删除成功']);
    }
}
