import { get, post } from '@/utils/request'

export const productApi = {
	// 商品列表
	list(params) {
		return get('/products', params)
	},

	// 商品详情
	detail(id) {
		return get('/products/' + id)
	},

	// 商品分类
	categories() {
		return get('/categories')
	},

	// 分类下的商品
	categoryProducts(categoryId, params) {
		return get('/categories/' + categoryId + '/products', params)
	},

	// 搜索商品
	search(keyword, params) {
		return get('/products/search', { keyword, ...params })
	},

	// 获取推荐商品
	recommended() {
		return get('/products/recommended')
	}
}
