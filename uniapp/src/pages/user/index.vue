<template>
	<view class="user-page">
		<!-- 用户信息 -->
		<view class="user-header" @click="goLogin">
			<image class="user-avatar" :src="userStore.profile?.avatar || '/static/avatar.png'" mode="aspectFill" />
			<view class="user-info">
				<text class="user-name">{{ userStore.userName }}</text>
				<text class="user-level" v-if="userStore.profile?.level_name">{{ userStore.profile.level_name }}</text>
			</view>
			<text class="arrow">&gt;</text>
		</view>

		<!-- 订单入口 -->
		<view class="order-section">
			<view class="section-header" @click="goOrderList(0)">
				<text class="section-title">我的订单</text>
				<text class="section-more">查看全部 &gt;</text>
			</view>
			<view class="order-actions">
				<view class="action-item" @click="goOrderList(1)">
					<text class="action-icon">📋</text>
					<text>待付款</text>
				</view>
				<view class="action-item" @click="goOrderList(2)">
					<text class="action-icon">📦</text>
					<text>待发货</text>
				</view>
				<view class="action-item" @click="goOrderList(3)">
					<text class="action-icon">🚚</text>
					<text>待收货</text>
				</view>
				<view class="action-item" @click="goOrderList(4)">
					<text class="action-icon">⭐</text>
					<text>待评价</text>
				</view>
			</view>
		</view>

		<!-- 功能列表 -->
		<view class="menu-section">
			<view class="menu-item" @click="goFavorites">
				<text class="menu-icon">❤️</text>
				<text>我的收藏</text>
				<text class="arrow">&gt;</text>
			</view>
			<view class="menu-item" @click="goAddress">
				<text class="menu-icon">📍</text>
				<text>收货地址</text>
				<text class="arrow">&gt;</text>
			</view>
			<view class="menu-item" @click="goSetting">
				<text class="menu-icon">⚙️</text>
				<text>账号设置</text>
				<text class="arrow">&gt;</text>
			</view>
		</view>

		<button v-if="userStore.isLoggedIn" class="logout-btn" @click="logout">退出登录</button>
	</view>
</template>

<script>
import { useUserStore } from '@/stores/user'

export default {
	setup() {
		const userStore = useUserStore()
		return { userStore }
	},
	onShow() {
		if (this.userStore.isLoggedIn) {
			this.userStore.getProfile()
		}
	},
	methods: {
		goLogin() {
			if (!this.userStore.isLoggedIn) {
				uni.navigateTo({ url: '/pages/login/index' })
			}
		},
		goOrderList(status) {
			uni.navigateTo({ url: '/pages/order/list?status=' + status })
		},
		goFavorites() {
			uni.showToast({ title: '功能开发中', icon: 'none' })
		},
		goAddress() {
			uni.showToast({ title: '功能开发中', icon: 'none' })
		},
		goSetting() {
			uni.showToast({ title: '功能开发中', icon: 'none' })
		},
		logout() {
			uni.showModal({
				title: '提示',
				content: '确定退出登录吗？',
				success: (res) => {
					if (res.confirm) this.userStore.logout()
				}
			})
		}
	}
}
</script>

<style lang="scss">
.user-page {
	min-height: 100vh;
	background: $uni-bg-color-grey;

	.user-header {
		display: flex;
		align-items: center;
		background: linear-gradient(135deg, $uni-color-primary, #5ca3ff);
		padding: 60rpx $uni-spacing-base;
		color: #fff;

		.user-avatar {
			width: 120rpx;
			height: 120rpx;
			border-radius: 50%;
			border: 4rpx solid rgba(255,255,255,0.5);
			background: #fff;
		}

		.user-info {
			flex: 1;
			margin-left: 24rpx;

			.user-name { font-size: 36rpx; font-weight: 600; }
			.user-level {
				font-size: $uni-font-size-sm;
				background: rgba(255,255,255,0.2);
				padding: 4rpx 16rpx;
				border-radius: 20rpx;
				margin-top: 8rpx;
				display: inline-block;
			}
		}

		.arrow { font-size: 32rpx; opacity: 0.8; }
	}

	.order-section {
		background: #fff;
		margin: $uni-spacing-sm;
		border-radius: $uni-border-radius-base;
		padding: $uni-spacing-sm;

		.section-header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 20rpx;

			.section-title { font-size: $uni-font-size-base; font-weight: 500; }
			.section-more { font-size: $uni-font-size-sm; color: $uni-text-color-grey; }
		}

		.order-actions {
			display: flex;
			justify-content: space-around;

			.action-item {
				display: flex;
				flex-direction: column;
				align-items: center;
				font-size: $uni-font-size-sm;
				color: $uni-text-color;

				.action-icon { font-size: 44rpx; margin-bottom: 8rpx; }
			}
		}
	}

	.menu-section {
		background: #fff;
		margin: 0 $uni-spacing-sm;
		border-radius: $uni-border-radius-base;

		.menu-item {
			display: flex;
			align-items: center;
			padding: 28rpx $uni-spacing-sm;
			font-size: $uni-font-size-base;
			border-bottom: 1rpx solid $uni-border-color;

			&:last-child { border-bottom: none; }

			.menu-icon { font-size: 36rpx; margin-right: 20rpx; }
			.arrow { margin-left: auto; color: $uni-text-color-grey; }
		}
	}

	.logout-btn {
		margin: 60rpx $uni-spacing-base;
		color: $uni-color-error;
		background: #fff;
		border: 1rpx solid $uni-color-error;
		border-radius: $uni-border-radius-base;
		font-size: $uni-font-size-base;
	}
}
</style>
