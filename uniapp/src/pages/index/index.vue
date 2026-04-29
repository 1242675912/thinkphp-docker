<template>
	<view class="home">
		<!-- 搜索栏 -->
		<view class="search-bar" @click="goSearch">
			<text class="search-icon">🔍</text>
			<text class="search-placeholder">搜索商品</text>
		</view>

		<!-- 轮播 -->
		<swiper class="banner" indicator-dots autoplay interval="3000">
			<swiper-item v-for="(item, i) in banners" :key="i">
				<image class="banner-img" :src="item.image" mode="aspectFill" />
			</swiper-item>
		</swiper>

		<!-- 分类入口 -->
		<view class="category-nav">
			<view
				class="category-item"
				v-for="cat in categories"
				:key="cat.id"
				@click="goCategory(cat)"
			>
				<image class="cat-icon" :src="cat.icon" mode="aspectFit" />
				<text class="cat-name">{{ cat.name }}</text>
			</view>
		</view>

		<!-- 推荐商品 -->
		<view class="section">
			<view class="section-header">
				<text class="section-title">推荐商品</text>
				<text class="section-more" @click="goCategory()">查看更多 &gt;</text>
			</view>
			<view class="product-list">
				<product-card
					v-for="item in recommended"
					:key="item.id"
					:product="item"
				/>
			</view>
		</view>

		<uni-load-more v-if="loading" status="loading" />
	</view>
</template>

<script>
import { productApi } from '@/api/product'
import productCard from '@/components/product-card/index.vue'

export default {
	components: { productCard },
	data() {
		return {
			banners: [
				{ image: '/static/banner1.png' },
				{ image: '/static/banner2.png' },
				{ image: '/static/banner3.png' }
			],
			categories: [],
			recommended: [],
			loading: false
		}
	},
	onLoad() {
		this.loadData()
	},
	methods: {
		async loadData() {
			this.loading = true
			try {
				const [catRes, recRes] = await Promise.all([
					productApi.categories(),
					productApi.recommended()
				])
				this.categories = (catRes.categories || []).slice(0, 8)
				this.recommended = recRes.products || recRes.data || []
			} catch (e) {
				this.categories = [
					{ id: 1, name: '电子元件', icon: '/static/cat1.png' },
					{ id: 2, name: '五金工具', icon: '/static/cat2.png' },
					{ id: 3, name: '包装材料', icon: '/static/cat3.png' },
					{ id: 4, name: '办公用品', icon: '/static/cat4.png' }
				]
				this.recommended = this.getMockProducts()
			} finally {
				this.loading = false
			}
		},
		getMockProducts() {
			return Array.from({ length: 4 }, (_, i) => ({
				id: i + 1,
				name: 'B2B优质商品' + (i + 1),
				image: '/static/product.png',
				price: (Math.random() * 1000 + 10).toFixed(2),
				sales: Math.floor(Math.random() * 1000),
				min_order_quantity: 10
			}))
		},
		goCategory(cat) {
			const url = cat
				? '/pages/category/index?id=' + cat.id
				: '/pages/category/index'
			uni.switchTab({ url })
		},
		goSearch() {
			uni.navigateTo({ url: '/pages/search/index' })
		}
	}
}
</script>

<style lang="scss">
.home {
	min-height: 100vh;
	background: $uni-bg-color-grey;

	.search-bar {
		display: flex;
		align-items: center;
		margin: 20rpx $uni-spacing-sm;
		padding: 16rpx $uni-spacing-sm;
		background: #fff;
		border-radius: 40rpx;
		box-shadow: 0 2rpx 12rpx rgba(0,0,0,0.06);

		.search-icon { font-size: 28rpx; margin-right: 12rpx; }
		.search-placeholder { font-size: $uni-font-size-base; color: $uni-text-color-grey; }
	}

	.banner {
		height: 320rpx;
		margin: 0 $uni-spacing-sm;

		.banner-img {
			width: 100%;
			height: 100%;
			border-radius: $uni-border-radius-base;
		}
	}

	.category-nav {
		display: flex;
		flex-wrap: wrap;
		background: #fff;
		margin: $uni-spacing-sm;
		padding: $uni-spacing-sm 0;
		border-radius: $uni-border-radius-base;

		.category-item {
			width: 25%;
			display: flex;
			flex-direction: column;
			align-items: center;
			padding: 16rpx 0;

			.cat-icon {
				width: 80rpx;
				height: 80rpx;
				border-radius: 50%;
				background: #f5f5f5;
			}

			.cat-name {
				font-size: $uni-font-size-sm;
				color: $uni-text-color;
				margin-top: 12rpx;
			}
		}
	}

	.section {
		margin: $uni-spacing-sm;
		background: #fff;
		border-radius: $uni-border-radius-base;
		padding: $uni-spacing-sm;

		.section-header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: $uni-spacing-sm;

			.section-title { font-size: $uni-font-size-lg; font-weight: 600; }
			.section-more { font-size: $uni-font-size-sm; color: $uni-text-color-grey; }
		}
	}
}
</style>
