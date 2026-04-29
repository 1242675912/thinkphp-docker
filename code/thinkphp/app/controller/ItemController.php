<?php
declare (strict_types = 1);

namespace app\controller;

use app\BaseController;
use app\model\Category;
use app\model\Item;
use app\model\User;
use app\model\Watchlist;
use think\facade\View;

class ItemController extends BaseController
{
    public function index()
    {
        $keyword = $this->request->param('keyword', '');
        $categoryId = (int) $this->request->param('category_id', 0);
        $sort = $this->request->param('sort', 'newest');
        $page = (int) $this->request->param('page', 1);

        $query = Item::where('status', 'active')
            ->where('end_time', '>', date('Y-m-d H:i:s'));

        if ($keyword) {
            $query->where('title', 'like', "%{$keyword}%");
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        switch ($sort) {
            case 'price_asc':
                $query->order('current_price', 'asc');
                break;
            case 'price_desc':
                $query->order('current_price', 'desc');
                break;
            case 'ending_soon':
                $query->order('end_time', 'asc');
                break;
            case 'newest':
            default:
                $query->order('create_time', 'desc');
                break;
        }

        $items = $query->paginate(12);
        $categories = Category::order('sort_order', 'asc')->select();
        $user = User::getLoginUser();

        View::assign([
            'items' => $items,
            'categories' => $categories,
            'keyword' => $keyword,
            'categoryId' => $categoryId,
            'sort' => $sort,
            'user' => $user,
        ]);

        return view();
    }

    public function detail($id)
    {
        $item = Item::with(['seller', 'category'])->find($id);
        if (!$item) {
            return redirect('/');
        }

        $item->view_count++;
        $item->save();

        $bids = $item->activeBids()->with('user')->order('amount', 'desc')->limit(20)->select();
        $user = User::getLoginUser();
        $inWatchlist = $user ? $item->isInWatchlist($user->id) : false;

        $relatedItems = Item::where('category_id', $item->category_id)
            ->where('id', '<>', $item->id)
            ->where('status', 'active')
            ->limit(4)
            ->select();

        View::assign([
            'item' => $item,
            'bids' => $bids,
            'user' => $user,
            'inWatchlist' => $inWatchlist,
            'relatedItems' => $relatedItems,
        ]);

        return view();
    }

    public function create()
    {
        $user = User::getLoginUser();
        if (!$user) {
            return redirect('/auth/login');
        }

        $categories = Category::order('sort_order', 'asc')->select();
        View::assign(['categories' => $categories, 'user' => $user]);
        return view();
    }

    public function save()
    {
        $user = User::getLoginUser();
        if (!$user) {
            return json(['code' => 1, 'msg' => '请先登录']);
        }

        $data = $this->request->param();

        $validate = new \think\Validate();
        $validate->rule([
            'title' => 'require|length:2,100',
            'category_id' => 'require|integer',
            'starting_price' => 'require|float|>=:0.01',
            'reserve_price' => 'float|>=:0',
            'increment_amount' => 'require|float|>=:0.01',
            'start_time' => 'require|date',
            'end_time' => 'require|date|after:start_time',
            'description' => 'require',
        ]);

        $validate->message([
            'title.require' => '请输入拍品标题',
            'category_id.require' => '请选择分类',
            'starting_price.require' => '请输入起拍价',
            'increment_amount.require' => '请输入加价幅度',
            'start_time.require' => '请选择开始时间',
            'end_time.require' => '请选择结束时间',
            'end_time.after' => '结束时间必须晚于开始时间',
            'description.require' => '请输入拍品描述',
        ]);

        if (!$validate->check($data)) {
            return json(['code' => 1, 'msg' => $validate->getError()]);
        }

        $item = new Item();
        $item->title = $data['title'];
        $item->description = $data['description'];
        $item->category_id = (int) $data['category_id'];
        $item->seller_id = $user->id;
        $item->starting_price = (float) $data['starting_price'];
        $item->current_price = (float) $data['starting_price'];
        $item->reserve_price = $data['reserve_price'] ? (float) $data['reserve_price'] : 0;
        $item->increment_amount = (float) $data['increment_amount'];
        $item->start_time = $data['start_time'];
        $item->end_time = $data['end_time'];
        $item->status = 'active';

        // Handle image upload
        $files = $this->request->file('images');
        $imagePaths = [];
        if ($files) {
            if (is_array($files)) {
                foreach ($files as $file) {
                    $info = $file->move('uploads/items');
                    if ($info) {
                        $imagePaths[] = '/uploads/items/' . $info->getSaveName();
                    }
                }
            }
        }
        $item->images = $imagePaths;

        $item->save();

        return json(['code' => 0, 'msg' => '发布成功', 'data' => ['id' => $item->id]]);
    }

    public function myItems()
    {
        $user = User::getLoginUser();
        if (!$user) {
            return redirect('/auth/login');
        }

        $status = $this->request->param('status', '');

        $query = Item::where('seller_id', $user->id);
        if ($status) {
            $query->where('status', $status);
        }
        $items = $query->order('create_time', 'desc')->paginate(10);

        View::assign(['items' => $items, 'user' => $user, 'status' => $status]);
        return view();
    }

    public function upload()
    {
        $user = User::getLoginUser();
        if (!$user) {
            return json(['code' => 1, 'msg' => '请先登录']);
        }

        $file = $this->request->file('file');
        if (!$file) {
            return json(['code' => 1, 'msg' => '请选择文件']);
        }

        $info = $file->validate(['ext' => 'jpg,jpeg,png,gif,webp', 'size' => 5 * 1024 * 1024])
            ->move('uploads/items');

        if ($info) {
            $path = '/uploads/items/' . $info->getSaveName();
            return json(['code' => 0, 'msg' => '上传成功', 'data' => ['url' => $path]]);
        }

        return json(['code' => 1, 'msg' => $file->getError()]);
    }
}
