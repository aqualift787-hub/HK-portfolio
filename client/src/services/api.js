import axios from 'axios'

const getAppBasePath = () => {
  if (typeof window === 'undefined') return ''

  const { pathname } = window.location
  if (pathname === '/portfolio/client' || pathname.startsWith('/portfolio/client/')) {
    return '/portfolio/client'
  }
  if (pathname === '/portfolio/client-dist' || pathname.startsWith('/portfolio/client-dist/')) {
    return '/portfolio/client-dist'
  }

  return ''
}

// ── PHP Backend URL ────────────────────────────────────────
// Point the frontend to the XAMPP/Apache-hosted PHP backend so requests go through the
// same local server path that your portfolio is deployed under.
const BASE = import.meta.env.VITE_API_URL || 'http://localhost/portfolio/backend/api'

const api = axios.create({
  baseURL: BASE,
  timeout: 15000,
  withCredentials: false, // PHP uses token in header, not cookies
})

// ── Attach token to every request ─────────────────────────
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('access_token') || localStorage.getItem('token')
  if (token) {
    config.headers['Authorization'] = `Bearer ${token}`
    config.params = { ...(config.params || {}), access_token: token }
  }
  return config
})

// ── Auto handle 401 — clear token + redirect to login ─────
api.interceptors.response.use(
  (res) => res,
  (err) => {
    if (err.response?.status === 401) {
      localStorage.removeItem('access_token')
      if (!window.location.pathname.includes('/login')) {
        const basePath = getAppBasePath()
        window.location.href = `${basePath}/login`
      }
    }
    return Promise.reject(err)
  }
)

export default api
