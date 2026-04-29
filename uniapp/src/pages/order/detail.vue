<template>
	<view class="order-detail">
		<view v-if="order.id" class="detail-content">
			<!-- 状态 -->
			<view class="status-bar" :style="{ background: statusBgColor(order.status) }">
				<text class="status-icon">{{ statusIcon(order.status) }}</text>
				<view class="status-info">
					<text class="status-text">{{ statusText(order.status) }}</text>
					<text class="status-desc">{{ statusDesc(order.status) }}</text>
				</view>
			</view>

			<!-- 地址 -->
			<view class="address-section" v-if="order.address">
				<text class="address-icon">📍</text>
				<view class="address-info">
					<text class="address-user">{{ order.address.name }} {{ order.address.phone }}</text>
					<text class="address-detail">{{ order.address.province }}{{ order.address.city }}{{ order.address.district }}{{ order.address.detail }}</text>
				</view>
			</view>

			<!-- 商品列表 -->
			<view class="goods-section">
				<view class="goods-item" v-for="item in (order.items || [])" :key="item.id">
					<image class="goods-img" :src="item.image" mode="aspectFill" />
					<view class="goods-info">
						<text class="goods-name">{{ item.product_name || item.name }}</text>
						<text class="goods-price">¥{{ parseFloat(item.price).toFixed(2) }} x {{ item.quantity }}</text>
					</view>
				</view>
			</view>

			<!-- 订单信息 -->
			<view class="info-section">
				<view class="info-row"><text class="label">订单编号</text><text class="value">{{ order.order_no }}</text></view>
				<view class="info-row"><text class="label">下单时间</text><text class="value">{{ order.created_at }}</text></view>
				<view class="info-row"><text class="label">订单金额</text><text class="value price">¥{{ parseFloat(order.total_amount || order.amount).toFixed(2) }}</text></view>
				<view class="info-row" v-if="order.pay_time"><text class="label">付款时间</text><text class="value">{{ order.pay_time }}</text></view>
			</view>
		</view>

		<!-- 底部按钮 -->
		<view class="action-bar safe-bottom" v-if="order.id">
			<button v-if="order.status === 0 || order.status === 1" class="cancel-btn" @click="cancelOrder">取消订单</button>
			<button v-if="order.status === 0 || order.status === 1" class="pay-btn" @click="payOrder">立即付款</button>
			<button v-if="order.status === 3" class="confirm-btn" @click="confirmOrder">确认收货</button>
		</view>
	</view>
</template>

<script>
import { orderApi } from '@/api/order'

export default {
	data() {
		return {
			order: {}
		}
	},
	onLoad(options) {
		if (options.id) this.loadOrder(options.id)
	},
	methods: {
		async loadOrder(id) {
			try {
				const res = await orderApi.detail(id)
				this.order = res.order || res
			} catch (e) {
				// demo 数据
				this.order = {
					id: Number(id),
					order_no: 'ORD' + Date.now(),
					status: 1,
					total_amount: '199.00',
					created_at: '2026-04-28 12:00:00',
					items: [{ id: 1, name: 'B2B优质商品', image: '/static/product.png', price: '199.00', quantity: 1 }],
					address: { name: '张三', phone: '138****8888', province: '广东省', city: '深圳市', district: '南山区', detail: '科技园A栋101' }
				}
			}
		},
		cancelOrder() {
			uni.showModal({
				title: '提示', content: '确定取消订单吗？',
				success: async (res) => {
					if (res.confirm) {
						await orderApi.cancel(this.order.id)
						uni.showToast({ title: '已取消' })
						this.loadOrder(this.order.id)
					}
				}
			})
		},
		payOrder() { uni.showToast({ title: '支付功能开发中', icon: 'none' }) },
		confirmOrder() {
			uni.showModal({
				title: '提示', content: '确认收货吗？',
				success: async (res) => {
					if (res.confirm) {
						await orderApi.confirm(this.order.id)
						uni.showToast({ title: '已确认收货' })
						this.loadOrder(this.order.id)
					}
				}
			})
		},
		statusText(s) {
			const map = { 0: '待付款', 1: '待付款', 2: '待发货', 3: '待收货', 4: '已完成' }
			return map[s] || (s === -1 ? '已取消' : '未知')
		},
		statusIcon(s) {
			const map = { 0: '⏳', 1: '⏳', 2: '📦', 3: '🚚', 4: '✅' }
			return map[s] || (s === -1 ? '❌' : '📋')
		},
		statusDesc(s) {
			const map = { 0: '请尽快完成支付', 1: '等待买家付款', 2: '卖家正在备货', 3: '商品运输中', 4: '交易已完成' }
			return map[s] || (s === -1 ? '订单已取消' : '')
		},
		statusBgColor(s) {
			const map = { 0: '#f0ad4e', 1: '#f0ad4e', 2: '#2979FF', 3: '#2979FF', 4: '#18bc37' }
			return map[s] || '#999'
		}
	}
}
</script>

<style lang="scss">
.order-detail {
	min-height: 100vh;
	background: $uni-bg-color-grey;
	padding-bottom: 120rpx;

	.status-bar {
		display: flex;
		align-items: center;
		padding: 40rpx $uni-spacing-base;
		color: #fff;

		.status-icon { font-size: 60rpx; margin-right: 24rpx; }

		.status-info {
			display: flex;
			flex-direction: column;

			.status-text { font-size: 36rpx; font-weight: 600; }
			.status-desc { font-size: $uni-font-size-sm; opacity: 0.9; margin-top: 4rpx; }
		}
	}

	.address-section {
		display: flex;
		align-items: flex-start;
		background: #fff;
		padding: $uni-spacing-sm;
		margin: 16rpx 0;
		border-radius: $uni-border-radius-base;
		margin: $uni-spacing-sm;

		.address-icon { font-size: 36rpx; margin-right: 16rpx; }

		.address-info {
			flex: 1;
			.address-user { font-size: $uni-font-size-base; font-weight: 500; }
			.address-detail { font-size: $uni-font-size-sm; color: $uni-text-color-secondary; margin-top: 4rpx; display: block; }
		}
	}

	.goods-section {
		background: #fff;
		margin: $uni-spacing-sm;
		border-radius: $uni-border-radius-base;
		padding: $uni-spacing-sm;

		.goods-item {
			display: flex;
			margin-bottom: 16rpx;
			&:last-child { margin-bottom: 0; }

			.goods-img {
				width: 160rpx;
				height: 160rpx;
				border-radius: $uni-border-radius-sm;
				background: #f5f5f5;
			}

			.goods-info {
				flex: 1;
				margin-left: 16rpx;
				display: flex;
				flex-direction: column;
				justify-content: center;

				.goods-name { font-size: $uni-font-size-base; }
				.goods-price { font-size: $uni-font-size-sm; color: $uni-text-color-grey; margin-top: 8rpx; }
			}
		}
	}

	.info-section {
		background: #fff;
		margin: $uni-spacing-sm;
		border-radius: $uni-border-radius-base;
		padding: $uni-spacing-sm;

		.info-row {
			display: flex;
			justify-content: space-between;
			padding: 12rpx 0;
			font-size: $uni-font-size-sm;

			.label { color: $uni-text-color-grey; }
			.value { color: $uni-text-color; }
			.price { color: $uni-color-error; font-weight: 600; }
		}
	}

	.action-bar {
		position: fixed;
		bottom: 0;
		left: 0;
		right: 0;
		display: flex;
		justify-content: flex-end;
		padding: 16rpx $uni-spacing-sm;
		background: #fff;
		border-top: 1rpx solid $uni-border-color;
		gap: 20rpx;

		.cancel-btn {
			padding: 16rpx 40rpx;
			border: 1rpx solid #ddd;
			border-radius: 40rpx;
			background: #fff;
			font-size: $uni-font-size-base;
			color: $uni-text-color;
			line-height: 1.4;
		}

		.pay-btn, .confirm-btn {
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
</style>
