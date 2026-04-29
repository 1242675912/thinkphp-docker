<template>
	<view class="order-list">
		<!-- Tab 切换 -->
		<view class="tabs">
			<view
				v-for="tab in tabs"
				:key="tab.value"
				class="tab-item"
				:class="{ active: currentTab === tab.value }"
				@click="switchTab(tab.value)"
			>
				<text>{{ tab.label }}</text>
			</view>
		</view>

		<!-- 订单列表 -->
		<scroll-view scroll-y class="list-scroll" @scrolltolower="loadMore">
			<view v-if="orders.length === 0" class="empty">
				<text>暂无订单</text>
			</view>
			<view v-for="order in orders" :key="order.id" class="order-card" @click="goDetail(order)">
				<view class="order-header">
					<text class="order-number">订单号: {{ order.order_no }}</text>
					<text class="order-status" :style="{ color: statusColor(order.status) }">{{ statusText(order.status) }}</text>
				</view>
				<view class="order-items">
					<image
						v-for="(item, i) in (order.items || []).slice(0, 3)"
						:key="i"
						class="order-item-img"
						:src="item.image"
						mode="aspectFill"
					/>
				</view>
				<view class="order-footer">
					<text class="order-total">共 {{ (order.items || []).length }} 件商品</text>
					<text class="order-amount">合计: <text class="amount-price">¥{{ parseFloat(order.total_amount || order.amount).toFixed(2) }}</text></text>
				</view>
			</view>
			<uni-load-more v-if="loading" status="loading" />
			<view v-if="!hasMore && orders.length > 0" class="no-more">没有更多了</view>
		</scroll-view>
	</view>
</template>

<script>
import { orderApi } from '@/api/order'

export default {
	data() {
		return {
			tabs: [
				{ label: '全部', value: 0 },
				{ label: '待付款', value: 1 },
				{ label: '待发货', value: 2 },
				{ label: '待收货', value: 3 },
				{ label: '已完成', value: 4 }
			],
			currentTab: 0,
			orders: [],
			page: 1,
			loading: false,
			hasMore: true
		}
	},
	onLoad(options) {
		if (options.status) this.currentTab = Number(options.status)
		this.loadOrders(true)
	},
	methods: {
		switchTab(tab) {
			this.currentTab = tab
			this.loadOrders(true)
		},
		async loadOrders(reset = false) {
			if (this.loading) return
			if (reset) {
				this.page = 1
				this.hasMore = true
				this.orders = []
			}
			if (!this.hasMore) return

			this.loading = true
			try {
				const params = { page: this.page, status: this.currentTab || undefined }
				const res = await orderApi.list(params)
				const list = res.orders || res.data || []
				this.orders.push(...list)
				this.hasMore = list.length >= 10
				this.page++
			} catch (e) {
				if (reset) {
					this.orders = []
				}
				this.hasMore = false
			} finally {
				this.loading = false
			}
		},
		loadMore() { this.loadOrders() },
		goDetail(order) {
			uni.navigateTo({ url: '/pages/order/detail?id=' + order.id })
		},
		statusText(status) {
			const map = { 0: '待付款', 1: '待付款', 2: '待发货', 3: '待收货', 4: '已完成' }
			return map[status] || (status === -1 ? '已取消' : '未知')
		},
		statusColor(status) {
			const map = { 0: '#f0ad4e', 1: '#f0ad4e', 2: '#2979FF', 3: '#2979FF', 4: '#18bc37' }
			return map[status] || '#999'
		}
	}
}
</script>

<style lang="scss">
.order-list {
	height: 100vh;
	display: flex;
	flex-direction: column;
	background: $uni-bg-color-grey;

	.tabs {
		display: flex;
		background: #fff;
		padding: 20rpx 0;
		border-bottom: 1rpx solid $uni-border-color;

		.tab-item {
			flex: 1;
			text-align: center;
			font-size: $uni-font-size-base;
			color: $uni-text-color;
			position: relative;

			&.active {
				color: $uni-color-primary;
				font-weight: 500;

				&::after {
					content: '';
					position: absolute;
					bottom: -20rpx;
					left: 50%;
					transform: translateX(-50%);
					width: 40rpx;
					height: 4rpx;
					background: $uni-color-primary;
					border-radius: 2rpx;
				}
			}
		}
	}

	.list-scroll {
		flex: 1;

		.empty {
			text-align: center;
			padding: 120rpx 0;
			color: $uni-text-color-grey;
			font-size: $uni-font-size-base;
		}

		.order-card {
			background: #fff;
			margin: $uni-spacing-sm;
			border-radius: $uni-border-radius-base;
			padding: $uni-spacing-sm;

			.order-header {
				display: flex;
				justify-content: space-between;
				align-items: center;
				margin-bottom: 16rpx;

				.order-number { font-size: $uni-font-size-sm; color: $uni-text-color-grey; }
				.order-status { font-size: $uni-font-size-sm; font-weight: 500; }
			}

			.order-items {
				display: flex;
				gap: 12rpx;
				margin-bottom: 16rpx;

				.order-item-img {
					width: 140rpx;
					height: 140rpx;
					border-radius: $uni-border-radius-sm;
					background: #f5f5f5;
				}
			}

			.order-footer {
				display: flex;
				justify-content: space-between;
				align-items: center;
				font-size: $uni-font-size-sm;

				.order-total { color: $uni-text-color-grey; }
				.amount-price { color: $uni-color-error; font-weight: 600; }
			}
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
