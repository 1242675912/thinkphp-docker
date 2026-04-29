<template>
	<view class="cart-page">
		<!-- 空购物车 -->
		<view v-if="cartStore.items.length === 0" class="empty-cart">
			<image class="empty-icon" src="/static/empty.png" mode="aspectFit" />
			<text class="empty-text">购物车是空的</text>
			<button class="go-btn" @click="goHome">去逛逛</button>
		</view>

		<!-- 购物车列表 -->
		<view v-else class="cart-content">
			<view class="cart-list">
				<view class="cart-item" v-for="item in cartStore.items" :key="item.id">
					<view class="checkbox" :class="{ checked: item.selected }" @click="cartStore.toggleSelect(item.id)">
						<view class="check-inner" v-if="item.selected"></view>
					</view>
					<image class="item-img" :src="item.image" mode="aspectFill" />
					<view class="item-info">
						<text class="item-name text-ellipsis">{{ item.product_name || item.name }}</text>
						<text class="item-price">¥{{ parseFloat(item.price).toFixed(2) }}</text>
						<view class="quantity-control">
							<text class="qty-btn" @click="decrease(item)">-</text>
							<text class="qty-value">{{ item.quantity }}</text>
							<text class="qty-btn" @click="increase(item)">+</text>
						</view>
					</view>
					<text class="delete-btn" @click="removeItem(item)">删除</text>
				</view>
			</view>

			<!-- 底部结算栏 -->
			<view class="cart-footer safe-bottom">
				<view class="select-all" @click="toggleAll">
					<view class="checkbox" :class="{ checked: allSelected }">
						<view class="check-inner" v-if="allSelected"></view>
					</view>
					<text>全选</text>
				</view>
				<view class="footer-right">
					<view class="total">
						<text>合计: </text>
						<text class="total-price">¥{{ cartStore.totalPrice.toFixed(2) }}</text>
					</view>
					<button class="checkout-btn" @click="checkout">结算({{ cartStore.totalCount }})</button>
				</view>
			</view>
		</view>
	</view>
</template>

<script>
import { useCartStore } from '@/stores/cart'

export default {
	setup() {
		const cartStore = useCartStore()
		return { cartStore }
	},
	computed: {
		allSelected() {
			return this.cartStore.items.length > 0 && this.cartStore.items.every(i => i.selected)
		}
	},
	onShow() {
		this.checkLogin()
	},
	methods: {
		checkLogin() {
			const token = uni.getStorageSync('token')
			if (!token) {
				uni.showModal({
					title: '提示',
					content: '请先登录后再查看购物车',
					success: (res) => {
						if (res.confirm) {
							uni.navigateTo({ url: '/pages/login/index' })
						}
					}
				})
				return
			}
			this.cartStore.fetchCart()
		},
		toggleAll() {
			this.cartStore.toggleSelectAll(!this.allSelected)
		},
		async increase(item) {
			await this.cartStore.updateQuantity(item.id, item.quantity + 1)
		},
		async decrease(item) {
			if (item.quantity <= 1) return
			await this.cartStore.updateQuantity(item.id, item.quantity - 1)
		},
		async removeItem(item) {
			uni.showModal({
				title: '提示',
				content: '确定删除该商品吗？',
				success: (res) => {
					if (res.confirm) this.cartStore.removeItem(item.id)
				}
			})
		},
		checkout() {
			const selected = this.cartStore.selectedItems
			if (selected.length === 0) {
				uni.showToast({ title: '请选择商品', icon: 'none' })
				return
			}
			uni.navigateTo({ url: '/pages/order/confirm' })
		},
		goHome() { uni.switchTab({ url: '/pages/index/index' }) }
	}
}
</script>

<style lang="scss">
.cart-page {
	min-height: 100vh;
	background: $uni-bg-color-grey;

	.empty-cart {
		display: flex;
		flex-direction: column;
		align-items: center;
		padding-top: 200rpx;

		.empty-icon { width: 240rpx; height: 240rpx; opacity: 0.3; }
		.empty-text { margin-top: 20rpx; color: $uni-text-color-grey; font-size: $uni-font-size-base; }
		.go-btn {
			margin-top: 30rpx;
			padding: 16rpx 60rpx;
			color: #fff;
			background: $uni-color-primary;
			border-radius: 40rpx;
			font-size: $uni-font-size-base;
			border: none;
		}
	}

	.cart-list {
		padding: $uni-spacing-sm;
	}

	.cart-item {
		display: flex;
		align-items: center;
		background: #fff;
		padding: 20rpx;
		border-radius: $uni-border-radius-base;
		margin-bottom: 16rpx;

		.checkbox {
			width: 40rpx;
			height: 40rpx;
			border-radius: 50%;
			border: 2rpx solid #ddd;
			display: flex;
			align-items: center;
			justify-content: center;
			margin-right: 20rpx;

			&.checked {
				border-color: $uni-color-primary;
				background: $uni-color-primary;

				.check-inner {
					width: 20rpx;
					height: 20rpx;
					border: 4rpx solid #fff;
					border-top: none;
					border-left: none;
					transform: rotate(45deg);
					margin-top: -4rpx;
				}
			}
		}

		.item-img {
			width: 160rpx;
			height: 160rpx;
			border-radius: $uni-border-radius-sm;
			background: #f5f5f5;
		}

		.item-info {
			flex: 1;
			margin-left: 20rpx;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			height: 160rpx;

			.item-name { font-size: $uni-font-size-base; }
			.item-price { color: $uni-color-error; font-size: $uni-font-size-base; font-weight: 600; }

			.quantity-control {
				display: flex;
				align-items: center;
				align-self: flex-end;

				.qty-btn {
					width: 48rpx;
					height: 48rpx;
					border: 1rpx solid #ddd;
					text-align: center;
					line-height: 48rpx;
					font-size: 28rpx;
					color: $uni-text-color;
				}

				.qty-value {
					width: 64rpx;
					height: 48rpx;
					border-top: 1rpx solid #ddd;
					border-bottom: 1rpx solid #ddd;
					text-align: center;
					line-height: 48rpx;
					font-size: $uni-font-size-base;
				}
			}
		}

		.delete-btn {
			font-size: $uni-font-size-sm;
			color: $uni-text-color-grey;
			padding: 10rpx;
			margin-left: 10rpx;
		}
	}

	.cart-footer {
		position: fixed;
		bottom: 0;
		left: 0;
		right: 0;
		display: flex;
		align-items: center;
		justify-content: space-between;
		background: #fff;
		padding: 16rpx $uni-spacing-sm;
		box-shadow: 0 -2rpx 10rpx rgba(0,0,0,0.05);

		.select-all {
			display: flex;
			align-items: center;
			font-size: $uni-font-size-base;

			.checkbox { margin-right: 12rpx; }
		}

		.footer-right {
			display: flex;
			align-items: center;

			.total {
				font-size: $uni-font-size-sm;
				margin-right: 20rpx;

				.total-price {
					color: $uni-color-error;
					font-size: $uni-font-size-lg;
					font-weight: 600;
				}
			}

			.checkout-btn {
				padding: 16rpx 40rpx;
				background: $uni-color-primary;
				color: #fff;
				border-radius: 40rpx;
				font-size: $uni-font-size-base;
				border: none;
				line-height: 1.4;
			}
		}
	}
}
</style>
