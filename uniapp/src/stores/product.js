import { defineStore } from 'pinia'
import { productApi } from '@/api/product'

export const useProductStore = defineStore('product', {
	state: () => ({
		categories: [],
		currentCategory: null,
		products: [],
		recommended: [],
		loading: false,
		page: 1,
		hasMore: true
	}),

	actions: {
		async fetchCategories() {
			const res = await productApi.categories()
			this.categories = res.categories || []
		},

		async fetchRecommended() {
			const res = await productApi.recommended()
			this.recommended = res.products || []
		},

		async fetchProducts(categoryId, reset = false) {
			if (this.loading) return
			if (reset) {
				this.page = 1
				this.hasMore = true
				this.products = []
			}
			if (!this.hasMore) return

			this.loading = true
			try {
				const params = { page: this.page, page_size: 10 }
				const api = categoryId
					? productApi.categoryProducts(categoryId, params)
					: productApi.list(params)
				const res = await api
				const list = res.products || res.data || []
				this.products.push(...list)
				this.hasMore = list.length >= 10
				this.page++
			} finally {
				this.loading = false
			}
		},

		async search(keyword) {
			this.loading = true
			try {
				const res = await productApi.search(keyword)
				return res.products || res.data || []
			} finally {
				this.loading = false
			}
		}
	}
})
