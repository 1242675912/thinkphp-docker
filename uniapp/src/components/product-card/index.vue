<template>
	<view class="product-card" @click="goDetail">
		<image class="product-image" :src="product.image" mode="aspectFill" />
		<view class="product-info">
			<text class="product-name text-ellipsis">{{ product.name }}</text>
			<text class="product-desc text-ellipsis">{{ product.description || product.subtitle }}</text>
			<view class="product-bottom">
				<text class="product-price">
					<text class="price-symbol">¥</text>
					<text class="price-value">{{ formatPrice(product.price) }}</text>
				</text>
				<text class="product-sales">已售 {{ product.sales || 0 }}</text>
			</view>
			<view v-if="product.min_order_quantity" class="moq-tag">
				起订量: {{ product.min_order_quantity }}{{ product.unit || '件' }}
			</view>
		</view>
	</view>
</template>

<script>
export default {
	props: {
		product: { type: Object, required: true }
	},
	methods: {
		goDetail() {
			uni.navigateTo({ url: '/pages/product/detail?id=' + this.product.id })
		},
		formatPrice(price) {
			return parseFloat(price || 0).toFixed(2)
		}
	}
}
</script>

<style lang="scss">
.product-card {
	background: #fff;
	border-radius: $uni-border-radius-base;
	overflow: hidden;
	margin-bottom: $uni-spacing-sm;

	.product-image {
		width: 100%;
		height: 320rpx;
		background: #f5f5f5;
	}

	.product-info {
		padding: $uni-spacing-sm;

		.product-name {
			font-size: $uni-font-size-base;
			font-weight: 500;
			color: $uni-text-color;
			line-height: 1.4;
		}

		.product-desc {
			font-size: $uni-font-size-sm;
			color: $uni-text-color-grey;
			margin-top: 8rpx;
		}

		.product-bottom {
			display: flex;
			align-items: baseline;
			justify-content: space-between;
			margin-top: 12rpx;
		}

		.product-price {
			color: $uni-color-price;

			.price-symbol {
				font-size: $uni-font-size-sm;
			}

			.price-value {
				font-size: $uni-font-size-lg;
				font-weight: 600;
			}
		}

		.product-sales {
			font-size: $uni-font-size-sm;
			color: $uni-text-color-grey;
		}

		.moq-tag {
			font-size: 22rpx;
			color: $uni-color-primary;
			background: rgba($uni-color-primary, 0.08);
			padding: 4rpx 12rpx;
			border-radius: $uni-border-radius-sm;
			margin-top: 8rpx;
			display: inline-block;
		}
	}
}
</style>
