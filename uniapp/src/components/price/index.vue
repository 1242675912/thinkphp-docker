<template>
	<text class="price" :class="[size, type]">
		<text class="symbol">¥</text>
		<text class="integer">{{ integer }}</text>
		<text class="decimal">.{{ decimal }}</text>
	</text>
</template>

<script>
export default {
	props: {
		value: { type: [Number, String], required: true },
		size: { type: String, default: 'medium' }, // small / medium / large
		type: { type: String, default: 'primary' } // primary / danger / origin
	},
	computed: {
		parts() {
			const num = parseFloat(this.value || 0).toFixed(2)
			const [int, dec] = num.split('.')
			return { int, dec }
		},
		integer() { return this.parts.int },
		decimal() { return this.parts.dec }
	}
}
</script>

<style lang="scss">
.price {
	.symbol { font-size: 0.7em; }
	.decimal { font-size: 0.75em; }

	&.small { font-size: 24rpx; }
	&.medium { font-size: 28rpx; }
	&.large { font-size: 36rpx; }

	&.primary { color: $uni-color-primary; }
	&.danger { color: $uni-color-error; }
}
</style>
