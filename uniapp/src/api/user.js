import { get, post, put } from '@/utils/request'

export const userApi = {
	// 登录
	login(data) {
		return post('/auth/login', data)
	},

	// 注册
	register(data) {
		return post('/auth/register', data)
	},

	// 获取用户信息
	profile() {
		return get('/user/profile')
	},

	// 更新用户信息
	updateProfile(data) {
		return put('/user/profile', data)
	},

	// 地址列表
	addresses() {
		return get('/user/addresses')
	},

	// 新增地址
	addAddress(data) {
		return post('/user/addresses', data)
	},

	// 收藏列表
	favorites(params) {
		return get('/user/favorites', params)
	},

	// 添加收藏
	addFavorite(productId) {
		return post('/user/favorites', { product_id: productId })
	},

	// 取消收藏
	removeFavorite(productId) {
		return post('/user/favorites/remove', { product_id: productId })
	}
}
