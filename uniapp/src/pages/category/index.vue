<template>
	<view class="category-page">
		<!-- 搜索条 -->
		<view class="search-bar" @click="goSearch">
			<text class="search-icon">🔍</text>
			<text class="search-placeholder">搜索商品</text>
		</view>

		<view class="category-content">
			<!-- 左侧分类列表 -->
			<scroll-view class="left-menu" scroll-y>
				<view
					v-for="cat in categories"
					:key="cat.id"
					class="menu-item"
					:class="{ active: currentCat?.id === cat.id }"
					@click="selectCategory(cat)"
				>
					<text>{{ cat.name }}</text>
				</view>
			</scroll-view>

			<!-- 右侧商品列表 -->
			<scroll-view class="right-content" scroll-y @scrolltolower="loadMore">
				<view v-if="products.length === 0 && !loading" class="empty-hint">
					<text>该分类暂无商品</text>
				</view>
				<view v-for="item in products" :key="item.id" class="product-item" @click="goDetail(item)">
					<image class="product-img" :src="item.image" mode="aspectFill" />
					<view class="product-info">
						<text class="product-name text-ellipsis">{{ item.name }}</text>
						<text class="product-price">¥{{ parseFloat(item.price).toFixed(2) }}</text>
						<text class="product-sales">已售 {{ item.sales || 0 }}</text>
					</view>
				</view>
				<uni-load-more v-if="loading" status="loading" />
				<view v-if="!hasMore && products.length > 0" class="no-more">没有更多了</view>
			</scroll-view>
		</view>
	</view>
</template>

<script>
import { productApi } from '@/api/product'

export default {
	data() {
		return {
			categories: [],
			currentCat: null,
			products: [],
			page: 1,
			loading: false,
			hasMore: true
		}
	},
	onLoad() {
		this.loadCategories()
	},
	methods: {
		async loadCategories() {
			try {
				const res = await productApi.categories()
				this.categories = res.categories || []
			} catch (e) {
				this.categories = [
					{ id: 1, name: '电子元件' },
					{ id: 2, name: '五金工具' },
					{ id: 3, name: '包装材料' },
					{ id: 4, name: '办公用品' },
					{ id: 5, name: '化工原料' },
					{ id: 6, name: '纺织面料' }
				]
			}
			if (this.categories.length > 0) {
				this.selectCategory(this.categories[0])
			}
		},

		selectCategory(cat) {
			this.currentCat = cat
			this.products = []
			this.page = 1
			this.hasMore = true
			this.loadProducts()
		},

		async loadProducts() {
			if (this.loading || !this.hasMore) return
			this.loading = true
			try {
				const params = { page: this.page, page_size: 10 }
				const res = await productApi.categoryProducts(this.currentCat.id, params)
				const list = res.products || res.data || []
				this.products.push(...list)
				this.hasMore = list.length >= 10
				this.page++
			} catch (e) {
				// 模拟数据
				if (this.page === 1) {
					this.products = Array.from({ length: 6 }, (_, i) => ({
						id: i + this.currentCat.id * 100,
						name: this.currentCat.name + ' - 商品' + (i + 1),
						image: '/static/product.png',
						price: (Math.random() * 500 + 20).toFixed(2),
						sales: Math.floor(Math.random() * 500)
					}))
				}
				this.hasMore = false
			} finally {
				this.loading = false
			}
		},

		loadMore() {
			this.loadProducts()
		},

		goDetail(product) {
			uni.navigateTo({ url: '/pages/product/detail?id=' + product.id })
		},

		goSearch() {
			uni.navigateTo({ url: '/pages/search/index' })
		}
	}
}
</script>

<style lang="scss">
.category-page {
	height: 100vh;
	display: flex;
	flex-direction: column;
	background: #fff;

	.search-bar {
		display: flex;
		align-items: center;
		margin: 20rpx $uni-spacing-sm;
		padding: 16rpx $uni-spacing-sm;
		background: $uni-bg-color-grey;
		border-radius: 40rpx;

		.search-icon { font-size: 28rpx; margin-right: 12rpx; }
		.search-placeholder { font-size: $uni-font-size-base; color: $uni-text-color-grey; }
	}

	.category-content {
		flex: 1;
		display: flex;
		overflow: hidden;
	}

	.left-menu {
		width: 180rpx;
		background: $uni-bg-color-grey;

		.menu-item {
			padding: 30rpx 20rpx;
			font-size: $uni-font-size-base;
			color: $uni-text-color;
			text-align: center;
			position: relative;

			&.active {
				background: #fff;
				color: $uni-color-primary;
				font-weight: 500;

				&::before {
					content: '';
					position: absolute;
					left: 0;
					top: 50%;
					transform: translateY(-50%);
					width: 6rpx;
					height: 36rpx;
					background: $uni-color-primary;
					border-radius: 0 4rpx 4rpx 0;
				}
			}
		}
	}

	.right-content {
		flex: 1;
		padding: $uni-spacing-sm;

		.product-item {
			display: flex;
			margin-bottom: 24rpx;

			.product-img {
				width: 180rpx;
				height: 180rpx;
				border-radius: $uni-border-radius-sm;
				background: #f5f5f5;
				flex-shrink: 0;
			}

			.product-info {
				margin-left: 20rpx;
				flex: 1;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				padding: 8rpx 0;

				.product-name { font-size: $uni-font-size-base; }
				.product-price { color: $uni-color-error; font-size: $uni-font-size-base; font-weight: 600; }
				.product-sales { font-size: $uni-font-size-sm; color: $uni-text-color-grey; }
			}
		}

		.empty-hint {
			text-align: center;
			padding: 100rpx 0;
			color: $uni-text-color-grey;
			font-size: $uni-font-size-base;
		}

		.no-more {
			text-align: center;
			padding: 20rpx;
			color: $uni-text-color-grey;
			font-size: $uni-font-size-sm;
		}
	}
}
</style>
