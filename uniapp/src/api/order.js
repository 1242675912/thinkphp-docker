import { get, post } from '@/utils/request'

export const orderApi = {
	// 创建订单
	create(data) {
		return post('/orders', data)
	},

	// 订单列表
	list(params) {
		return get('/orders', params)
	},

	// 订单详情
	detail(id) {
		return get('/orders/' + id)
	},

	// 取消订单
	cancel(id) {
		return post('/orders/' + id + '/cancel')
	},

	// 确认收货
	confirm(id) {
		return post('/orders/' + id + '/confirm')
	},

	// 获取物流信息
	logistics(id) {
		return get('/orders/' + id + '/logistics')
	}
}
