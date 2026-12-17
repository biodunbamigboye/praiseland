import { defineStore } from 'pinia'
import { ref } from 'vue'
import { api } from '@/lib/api'

export interface User {
  id: number
  identifier: string
  name: string
  email: string
  is_admin: boolean
}

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const token = ref<string | null>(localStorage.getItem('kjpa_token'))

  function setSession(newToken: string, newUser: User) {
    token.value = newToken
    user.value = newUser
    localStorage.setItem('kjpa_token', newToken)
  }

  function clearSession() {
    token.value = null
    user.value = null
    localStorage.removeItem('kjpa_token')
  }

  async function fetchUser() {
    if (!token.value) return null
    try {
      const response = await api.get('/user')
      user.value = response.data.data
      return user.value
    } catch {
      clearSession()
      return null
    }
  }

  async function login(email: string, password: string) {
    const response = await api.post('/login', { email, password })
    setSession(response.data.data.token, response.data.data.user)
    return response.data.data.user as User
  }

  async function register(name: string, email: string, password: string, passwordConfirmation: string) {
    const response = await api.post('/register', {
      name,
      email,
      password,
      password_confirmation: passwordConfirmation,
    })
    setSession(response.data.data.token, response.data.data.user)
    return response.data.data.user as User
  }

  async function logout() {
    try {
      await api.post('/logout')
    } finally {
      clearSession()
    }
  }

  return { user, token, fetchUser, login, register, logout, clearSession }
})
