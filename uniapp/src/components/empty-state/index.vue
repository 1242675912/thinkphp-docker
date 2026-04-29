<template>
	<view class="empty-state">
		<image class="empty-icon" :src="icon" mode="aspectFit" />
		<text class="empty-text">{{ text }}</text>
		<button v-if="showBtn" class="empty-btn" @click="$emit('action')">{{ btnText }}</button>
	</view>
</template>

<script>
export default {
	props: {
		icon: { type: String, default: '/static/empty.png' },
		text: { type: String, default: '暂无数据' },
		showBtn: { type: Boolean, default: false },
		btnText: { type: String, default: '去看看' }
	}
}
</script>

<style lang="scss">
.empty-state {
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	padding: 120rpx 0;

	.empty-icon {
		width: 240rpx;
		height: 240rpx;
		opacity: 0.4;
	}

	.empty-text {
		font-size: $uni-font-size-base;
		color: $uni-text-color-grey;
		margin-top: 20rpx;
	}

	.empty-btn {
		margin-top: 30rpx;
		padding: 16rpx 48rpx;
		font-size: $uni-font-size-base;
		color: #fff;
		background: $uni-color-primary;
		border-radius: 40rpx;
		border: none;
		line-height: 1.4;
	}
}
</style>
