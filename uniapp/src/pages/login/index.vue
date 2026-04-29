<template>
	<view class="login-page">
		<view class="login-header">
			<text class="logo">B2B 商城</text>
			<text class="slogan">企业采购批发平台</text>
		</view>

		<view class="form-wrap">
			<view class="tab-bar">
				<text class="tab" :class="{ active: isLogin }" @click="isLogin = true">登录</text>
				<text class="tab" :class="{ active: !isLogin }" @click="isLogin = false">注册</text>
			</view>

			<!-- 登录表单 -->
			<view v-if="isLogin">
				<view class="input-group">
					<text class="input-label">用户名</text>
					<input class="input-field" v-model="username" placeholder="请输入用户名" />
				</view>
				<view class="input-group">
					<text class="input-label">密码</text>
					<input class="input-field" v-model="password" type="password" placeholder="请输入密码" />
				</view>
				<button class="submit-btn" :loading="loading" @click="doLogin">登录</button>
			</view>

			<!-- 注册表单 -->
			<view v-else>
				<view class="input-group">
					<text class="input-label">用户名</text>
					<input class="input-field" v-model="username" placeholder="请输入用户名" />
				</view>
				<view class="input-group">
					<text class="input-label">密码</text>
					<input class="input-field" v-model="password" type="password" placeholder="请设置密码（至少6位）" />
				</view>
				<view class="input-group">
					<text class="input-label">确认密码</text>
					<input class="input-field" v-model="confirmPwd" type="password" placeholder="请再次输入密码" />
				</view>
				<button class="submit-btn" :loading="loading" @click="doRegister">注册</button>
			</view>
		</view>
	</view>
</template>

<script>
import { useUserStore } from '@/stores/user'

export default {
	setup() {
		const userStore = useUserStore()
		return { userStore }
	},
	data() {
		return {
			isLogin: true,
			username: '',
			password: '',
			confirmPwd: '',
			loading: false
		}
	},
	methods: {
		async doLogin() {
			if (!this.username || !this.password) {
				uni.showToast({ title: '请填写完整信息', icon: 'none' })
				return
			}
			this.loading = true
			try {
				await this.userStore.login({
					username: this.username,
					password: this.password
				})
				uni.showToast({ title: '登录成功', icon: 'success' })
				setTimeout(() => uni.navigateBack(), 500)
			} catch (e) {
				uni.showToast({ title: e.message || '登录失败', icon: 'none' })
			} finally {
				this.loading = false
			}
		},

		async doRegister() {
			if (!this.username || !this.password) {
				uni.showToast({ title: '请填写完整信息', icon: 'none' })
				return
			}
			if (this.password.length < 6) {
				uni.showToast({ title: '密码至少6位', icon: 'none' })
				return
			}
			if (this.password !== this.confirmPwd) {
				uni.showToast({ title: '两次密码不一致', icon: 'none' })
				return
			}
			this.loading = true
			try {
				const { userApi } = await import('@/api/user')
				await userApi.register({
					username: this.username,
					password: this.password
				})
				uni.showToast({ title: '注册成功，请登录', icon: 'success' })
				this.isLogin = true
				this.password = ''
				this.confirmPwd = ''
			} catch (e) {
				uni.showToast({ title: e.message || '注册失败', icon: 'none' })
			} finally {
				this.loading = false
			}
		}
	}
}
</script>

<style lang="scss">
.login-page {
	min-height: 100vh;
	background: #fff;

	.login-header {
		padding: 100rpx 0 60rpx;
		text-align: center;

		.logo {
			font-size: 48rpx;
			font-weight: 700;
			color: $uni-color-primary;
		}

		.slogan {
			display: block;
			font-size: $uni-font-size-sm;
			color: $uni-text-color-grey;
			margin-top: 12rpx;
		}
	}

	.tab-bar {
		display: flex;
		margin-bottom: 40rpx;
		border-bottom: 2rpx solid $uni-border-color;

		.tab {
			flex: 1;
			text-align: center;
			padding: 20rpx 0;
			font-size: $uni-font-size-base;
			color: $uni-text-color-grey;
			position: relative;

			&.active {
				color: $uni-color-primary;
				font-weight: 500;

				&::after {
					content: '';
					position: absolute;
					bottom: -2rpx;
					left: 50%;
					transform: translateX(-50%);
					width: 60rpx;
					height: 4rpx;
					background: $uni-color-primary;
					border-radius: 2rpx;
				}
			}
		}
	}

	.form-wrap {
		padding: 0 60rpx;
	}

	.input-group {
		margin-bottom: 30rpx;

		.input-label {
			font-size: $uni-font-size-sm;
			color: $uni-text-color-secondary;
			display: block;
			margin-bottom: 12rpx;
		}

		.input-field {
			height: 88rpx;
			border: 2rpx solid $uni-border-color;
			border-radius: $uni-border-radius-base;
			padding: 0 24rpx;
			font-size: $uni-font-size-base;
			box-sizing: border-box;
			width: 100%;
		}
	}

	.submit-btn {
		width: 100%;
		height: 88rpx;
		line-height: 88rpx;
		background: $uni-color-primary;
		color: #fff;
		border-radius: $uni-border-radius-base;
		font-size: $uni-font-size-base;
		border: none;
		margin-top: 30rpx;
	}
}
</style>
