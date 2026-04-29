import { defineStore } from 'pinia'
import { cartApi } from '@/api/cart'

export const useCartStore = defineStore('cart', {
	state: () => ({
		items: [],
		loading: false
	}),

	getters: {
		totalCount: (state) => state.items.reduce((sum, item) => sum + item.quantity, 0),
		totalPrice: (state) => state.items.reduce((sum, item) => sum + item.price * item.quantity, 0),
		selectedItems: (state) => state.items.filter(item => item.selected)
	},

	actions: {
		async fetchCart() {
			this.loading = true
			try {
				const res = await cartApi.list()
				this.items = res.items || []
			} finally {
				this.loading = false
			}
		},

		async addToCart(product) {
			await cartApi.add({
				product_id: product.id,
				quantity: product.quantity || 1,
				sku_id: product.sku_id
			})
			await this.fetchCart()
			uni.showToast({ title: '已加入购物车', icon: 'success' })
		},

		async updateQuantity(id, quantity) {
			await cartApi.update(id, quantity)
			const item = this.items.find(i => i.id === id)
			if (item) item.quantity = quantity
		},

		async removeItem(id) {
			await cartApi.remove(id)
			this.items = this.items.filter(i => i.id !== id)
		},

		toggleSelect(id) {
			const item = this.items.find(i => i.id === id)
			if (item) item.selected = !item.selected
		},

		toggleSelectAll(selected) {
			this.items.forEach(item => { item.selected = selected })
		}
	}
})
