<template>
	<view class="search-page">
		<!-- 搜索框 -->
		<view class="search-header">
			<view class="search-input-wrap">
				<text class="search-icon">🔍</text>
				<input
					class="search-input"
					v-model="keyword"
					:focus="true"
					placeholder="搜索商品名称"
					@confirm="doSearch"
					@input="onInput"
				/>
				<text v-if="keyword" class="clear-btn" @click="clear">✕</text>
			</view>
			<text class="search-cancel" @click="goBack">取消</text>
		</view>

		<!-- 搜索建议 / 搜索结果 -->
		<view v-if="results.length > 0" class="results">
			<view class="result-item" v-for="item in results" :key="item.id" @click="goDetail(item)">
				<image class="result-img" :src="item.image" mode="aspectFill" />
				<view class="result-info">
					<text class="result-name">{{ item.name }}</text>
					<text class="result-price">¥{{ parseFloat(item.price).toFixed(2) }}</text>
				</view>
			</view>
			<uni-load-more v-if="searching" status="loading" />
		</view>

		<!-- 搜索历史 -->
		<view v-else class="history-section">
			<view class="history-header">
				<text>搜索历史</text>
				<text class="clear-history" @click="clearHistory">清空</text>
			</view>
			<view class="history-tags">
				<text class="history-tag" v-for="(h, i) in history" :key="i" @click="searchHistory(h)">{{ h }}</text>
			</view>
		</view>
	</view>
</template>

<script>
import { productApi } from '@/api/product'

export default {
	data() {
		return {
			keyword: '',
			results: [],
			searching: false,
			history: uni.getStorageSync('search_history') || []
		}
	},
	methods: {
		onInput(e) {
			const val = e.detail.value
			if (!val) this.results = []
		},

		async doSearch() {
			if (!this.keyword.trim()) return
			this.saveHistory(this.keyword.trim())
			this.searching = true
			try {
				const res = await productApi.search(this.keyword)
				this.results = res.products || res.data || []
				if (this.results.length === 0) {
					uni.showToast({ title: '未找到相关商品', icon: 'none' })
				}
			} catch (e) {
				this.results = []
			} finally {
				this.searching = false
			}
		},

		saveHistory(keyword) {
			this.history = [keyword, ...this.history.filter(h => h !== keyword)].slice(0, 10)
			uni.setStorageSync('search_history', this.history)
		},

		searchHistory(keyword) {
			this.keyword = keyword
			this.doSearch()
		},

		clearHistory() {
			this.history = []
			uni.setStorageSync('search_history', [])
		},

		clear() {
			this.keyword = ''
			this.results = []
		},

		goDetail(product) {
			uni.navigateTo({ url: '/pages/product/detail?id=' + product.id })
		},

		goBack() {
			uni.navigateBack()
		}
	}
}
</script>

<style lang="scss">
.search-page {
	min-height: 100vh;
	background: #fff;

	.search-header {
		display: flex;
		align-items: center;
		padding: 16rpx $uni-spacing-sm;
		background: #fff;

		.search-input-wrap {
			flex: 1;
			display: flex;
			align-items: center;
			background: $uni-bg-color-grey;
			border-radius: 40rpx;
			padding: 16rpx 24rpx;

			.search-icon { font-size: 28rpx; margin-right: 12rpx; }
			.search-input { flex: 1; font-size: $uni-font-size-base; }
			.clear-btn { font-size: 28rpx; color: $uni-text-color-grey; padding: 4rpx; }
		}

		.search-cancel {
			font-size: $uni-font-size-base;
			color: $uni-color-primary;
			margin-left: 20rpx;
		}
	}

	.results {
		padding: $uni-spacing-sm;

		.result-item {
			display: flex;
			padding: 20rpx 0;
			border-bottom: 1rpx solid $uni-border-color;

			.result-img {
				width: 140rpx;
				height: 140rpx;
				border-radius: $uni-border-radius-sm;
				background: #f5f5f5;
			}

			.result-info {
				flex: 1;
				margin-left: 16rpx;
				display: flex;
				flex-direction: column;
				justify-content: center;

				.result-name { font-size: $uni-font-size-base; }
				.result-price { color: $uni-color-error; font-weight: 600; margin-top: 8rpx; }
			}
		}
	}

	.history-section {
		padding: $uni-spacing-sm;

		.history-header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			font-size: $uni-font-size-base;
			margin-bottom: 20rpx;

			.clear-history { color: $uni-text-color-grey; font-size: $uni-font-size-sm; }
		}

		.history-tags {
			display: flex;
			flex-wrap: wrap;
			gap: 16rpx;

			.history-tag {
				padding: 12rpx 24rpx;
				background: $uni-bg-color-grey;
				border-radius: 30rpx;
				font-size: $uni-font-size-sm;
				color: $uni-text-color-secondary;
			}
		}
	}
}
</style>
