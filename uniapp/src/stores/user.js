import { defineStore } from 'pinia'
import { userApi } from '@/api/user'
import { setToken, getToken } from '@/utils/request'

export const useUserStore = defineStore('user', {
	state: () => ({
		profile: null,
		token: getToken() || ''
	}),

	getters: {
		isLoggedIn: (state) => !!state.token,
		userName: (state) => state.profile?.nickname || state.profile?.username || '游客'
	},

	actions: {
		async login(credentials) {
			const res = await userApi.login(credentials)
			this.token = res.token
			setToken(res.token)
			uni.setStorageSync('token', res.token)
			await this.getProfile()
		},

		async getProfile() {
			if (!this.token) return
			try {
				this.profile = await userApi.profile()
			} catch (e) {
				// token 无效时清理
				this.logout()
			}
		},

		logout() {
			this.profile = null
			this.token = ''
			setToken('')
			uni.removeStorageSync('token')
			uni.reLaunch({ url: '/pages/index/index' })
		}
	}
})
