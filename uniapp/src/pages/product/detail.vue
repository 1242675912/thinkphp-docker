<template>
	<view class="product-detail">
		<scroll-view scroll-y class="detail-scroll">
			<!-- 商品图片 -->
			<swiper class="detail-swiper" indicator-dots>
				<swiper-item v-for="(img, i) in images" :key="i">
					<image class="swiper-img" :src="img" mode="aspectFill" />
				</swiper-item>
			</swiper>

			<!-- 商品信息 -->
			<view class="info-section">
				<view class="price-row">
					<text class="price">¥{{ parseFloat(product.price || 0).toFixed(2) }}</text>
					<text class="original-price" v-if="product.original_price">¥{{ parseFloat(product.original_price).toFixed(2) }}</text>
				</view>
				<text class="product-name">{{ product.name }}</text>
				<text class="product-desc" v-if="product.description">{{ product.description }}</text>
				<view class="meta-row">
					<text>已售 {{ product.sales || 0 }}</text>
					<text v-if="product.min_order_quantity">起订量: {{ product.min_order_quantity }}{{ product.unit || '件' }}</text>
				</view>
			</view>

			<!-- 商品详情 -->
			<view class="detail-section">
				<view class="section-title">商品详情</view>
				<rich-text class="detail-content" :nodes="product.content || product.detail || ''"></rich-text>
			</view>
		</scroll-view>

		<!-- 底部操作栏 -->
		<view class="action-bar safe-bottom">
			<view class="action-btn" @click="toggleFavorite">
				<text>{{ isFavorited ? '❤️' : '🤍' }}</text>
				<text>收藏</text>
			</view>
			<view class="action-btn" @click="goCart">
				<text>🛒</text>
				<text>购物车</text>
			</view>
			<button class="add-cart-btn" @click="addToCart">加入购物车</button>
			<button class="buy-btn" @click="buyNow">立即购买</button>
		</view>
	</view>
</template>

<script>
import { productApi } from '@/api/product'
import { useCartStore } from '@/stores/cart'

export default {
	setup() {
		const cartStore = useCartStore()
		return { cartStore }
	},
	data() {
		return {
			product: {},
			images: ['/static/product.png'],
			isFavorited: false,
			quantity: 1
		}
	},
	onLoad(options) {
		if (options.id) this.loadProduct(options.id)
	},
	methods: {
		async loadProduct(id) {
			try {
				const res = await productApi.detail(id)
				this.product = res.product || res
				this.images = this.product.images || [this.product.image || '/static/product.png']
			} catch (e) {
				this.product = {
					id: Number(id),
					name: 'B2B优质商品示例',
					price: '199.00',
					original_price: '299.00',
					description: '这是一款优质的B2B商品，品质保证，价格优惠。',
					sales: 258,
					min_order_quantity: 10,
					unit: '件',
					content: '<p>商品详细描述内容</p>'
				}
			}
		},
		toggleFavorite() {
			this.isFavorited = !this.isFavorited
			uni.showToast({ title: this.isFavorited ? '已收藏' : '已取消', icon: 'none' })
		},
		async addToCart() {
			const token = uni.getStorageSync('token')
			if (!token) {
				uni.showModal({
					title: '提示',
					content: '请先登录后再加入购物车',
					success: (res) => {
						if (res.confirm) uni.navigateTo({ url: '/pages/login/index' })
					}
				})
				return
			}
			await this.cartStore.addToCart({ id: this.product.id, quantity: this.quantity })
		},
		buyNow() {
			uni.navigateTo({ url: '/pages/order/confirm?product_id=' + this.product.id })
		},
		goCart() {
			uni.switchTab({ url: '/pages/cart/index' })
		}
	}
}
</script>

<style lang="scss">
.product-detail {
	height: 100vh;
	display: flex;
	flex-direction: column;
	background: #fff;

	.detail-scroll { flex: 1; }

	.detail-swiper {
		height: 600rpx;

		.swiper-img {
			width: 100%;
			height: 100%;
			background: #f5f5f5;
		}
	}

	.info-section {
		padding: $uni-spacing-sm;

		.price-row {
			display: flex;
			align-items: baseline;

			.price { color: $uni-color-error; font-size: 44rpx; font-weight: 700; }
			.original-price {
				color: $uni-text-color-grey;
				font-size: $uni-font-size-sm;
				text-decoration: line-through;
				margin-left: 16rpx;
			}
		}

		.product-name { font-size: $uni-font-size-lg; font-weight: 500; margin-top: 12rpx; display: block; }
		.product-desc { font-size: $uni-font-size-sm; color: $uni-text-color-secondary; margin-top: 8rpx; display: block; }

		.meta-row {
			display: flex;
			justify-content: space-between;
			margin-top: 20rpx;
			font-size: $uni-font-size-sm;
			color: $uni-text-color-grey;
		}
	}

	.detail-section {
		margin-top: 16rpx;
		padding: $uni-spacing-sm;

		.section-title {
			font-size: $uni-font-size-base;
			font-weight: 500;
			margin-bottom: 16rpx;
		}

		.detail-content {
			font-size: $uni-font-size-sm;
			color: $uni-text-color-secondary;
			line-height: 1.8;
		}
	}

	.action-bar {
		display: flex;
		align-items: center;
		padding: 12rpx $uni-spacing-sm;
		border-top: 1rpx solid $uni-border-color;
		background: #fff;

		.action-btn {
			display: flex;
			flex-direction: column;
			align-items: center;
			font-size: 20rpx;
			color: $uni-text-color-secondary;
			margin-right: 20rpx;

			text:first-child { font-size: 40rpx; }
		}

		.add-cart-btn {
			flex: 1;
			margin: 0 12rpx;
			background: #ffa726;
			color: #fff;
			border-radius: 40rpx;
			font-size: $uni-font-size-base;
			border: none;
			line-height: 2.2;
		}

		.buy-btn {
			flex: 1;
			background: $uni-color-primary;
			color: #fff;
			border-radius: 40rpx;
			font-size: $uni-font-size-base;
			border: none;
			line-height: 2.2;
		}
	}
}
</style>
