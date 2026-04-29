const BASE_URL = 'http://localhost:8081/api/v1'

let token = ''

export function setToken(t) {
	token = t
}

export function getToken() {
	return token || uni.getStorageSync('token')
}

function request(method, url, data = {}) {
	return new Promise((resolve, reject) => {
		uni.request({
			url: BASE_URL + url,
			method,
			data,
			header: {
				'Content-Type': 'application/json',
				'Authorization': getToken() ? 'Bearer ' + getToken() : ''
			},
			success: (res) => {
				if (res.statusCode === 401) {
					token = ''
					uni.removeStorageSync('token')
					const pages = getCurrentPages()
					const currentPage = pages[pages.length - 1]?.route || ''
					if (currentPage !== 'pages/login/index') {
						uni.navigateTo({ url: '/pages/login/index' })
					}
					reject(new Error('请先登录'))
					return
				}
				if (res.statusCode >= 200 && res.statusCode < 300) {
					resolve(res.data)
				} else {
					reject(new Error(res.data?.message || '请求失败'))
				}
			},
			fail: (err) => {
				reject(new Error('网络错误'))
			}
		})
	})
}

export const get = (url, params) => request('GET', url, params)
export const post = (url, data) => request('POST', url, data)
export const put = (url, data) => request('PUT', url, data)
export const del = (url) => request('DELETE', url)
