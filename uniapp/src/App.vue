<script>
export default {
	onLaunch: function () {
		// 检查是否有 token 自动登录
		const token = uni.getStorageSync('token')
		if (token) {
			// 静默获取用户信息
			try {
				const userStore = useUserStore()
				userStore.getProfile()
			} catch (e) {
				// store 尚未初始化
			}
		}
	},
	onShow: function () {
		console.log('B2B商城 App Show')
	},
	onHide: function () {
		console.log('B2B商城 App Hide')
	}
}
</script>

<style>
/* 全局样式 */
page {
	background-color: #F5F5F5;
	color: #333333;
	font-size: 28rpx;
	font-family: -apple-system, BlinkMacSystemFont, 'Helvetica Neue', Helvetica, 'PingFang SC', 'Hiragino Sans GB', 'Microsoft YaHei', sans-serif;
	box-sizing: border-box;
}

view,
scroll-view,
swiper {
	box-sizing: border-box;
}

button {
	box-sizing: border-box;
}

button::after {
	border: none;
}

image {
	will-change: transform;
}

::-webkit-scrollbar {
	width: 0;
	height: 0;
	color: transparent;
	display: none;
}
</style>
