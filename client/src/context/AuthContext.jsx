import { createContext, useContext, useState, useEffect, useCallback } from 'react'
import api from '../services/api'

const defaultValue = {
  user: null,
  token: null,
  loading: false,
  login: async () => null,
  logout: async () => {},
  isAuthenticated: false,
}

const AuthContext = createContext(defaultValue)

export function AuthProvider({ children }) {
  const [user,    setUser]    = useState(null)
  const [token,   setToken]   = useState(() => localStorage.getItem('access_token') || localStorage.getItem('token'))
  const [loading, setLoading] = useState(true)

  // Attach token to axios on change
  useEffect(() => {
    if (token) {
      api.defaults.headers.common['Authorization'] = `Bearer ${token}`
      localStorage.setItem('access_token', token)
      localStorage.setItem('token', token)
    } else {
      delete api.defaults.headers.common['Authorization']
      localStorage.removeItem('access_token')
      localStorage.removeItem('token')
    }
  }, [token])

  // On mount — restore the session from storage immediately, then try refresh in the background.
  useEffect(() => {
    const restore = async () => {
      const saved = localStorage.getItem('access_token') || localStorage.getItem('token')
      if (!saved) {
        setLoading(false)
        return
      }

      const cachedUser = localStorage.getItem('admin_user')
      if (cachedUser) {
        try { setUser(JSON.parse(cachedUser)) } catch {}
      }

      setToken(saved)
      try {
        api.defaults.headers.common['Authorization'] = `Bearer ${saved}`
        const { data } = await api.post('/auth.php?action=refresh', null, { params: { access_token: saved } })
        if (data?.data?.access) setToken(data.data.access)
        if (data?.data?.user) setUser(data.data.user)
      } catch {
        // Keep the stored session active if the refresh endpoint rejects or is unavailable.
      } finally {
        setLoading(false)
      }
    }
    restore()
  }, [])

  const login = useCallback(async (email, password) => {
    const form = new URLSearchParams({ email, password })
    const { data } = await api.post('/auth.php?action=login', form, {
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    })
    setToken(data.data.access)
    setUser(data.data.user)
    return data.data.user
  }, [])

  const logout = useCallback(async () => {
    try { await api.post('/auth.php?action=logout') } catch { /* ignore */ }
    setToken(null)
    setUser(null)
  }, [])

  return (
    <AuthContext.Provider value={{ user, token, loading, login, logout, isAuthenticated: !!token }}>
      {children}
    </AuthContext.Provider>
  )
}

export const useAuth = () => useContext(AuthContext)
