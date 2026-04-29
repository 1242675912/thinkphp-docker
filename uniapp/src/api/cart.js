import { get, post, put } from '@/utils/request'

export const cartApi = {
	// 购物车列表
	list() {
		return get('/cart')
	},

	// 添加商品
	add(data) {
		return post('/cart', data)
	},

	// 更新数量
	update(id, quantity) {
		return put('/cart/' + id, { quantity })
	},

	// 删除商品
	remove(id) {
		return post('/cart/remove', { id })
	},

	// 清空购物车
	clear() {
		return post('/cart/clear')
	},

	// 结算（获取选中商品信息）
	checkout(ids) {
		return post('/cart/checkout', { ids })
	}
}
