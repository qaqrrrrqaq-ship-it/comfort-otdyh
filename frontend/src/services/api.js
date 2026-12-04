
const API_URL = 'http://127.0.0.1:8000/api'

function getToken() {
  return localStorage.getItem('auth_token')
}

async function request(endpoint, options = {}) {
  const token = getToken()

  const headers = {
    Accept: 'application/json',
    ...options.headers,
  }

  if (options.body) {
    headers['Content-Type'] = 'application/json; charset=utf-8'
  }

  if (token) {
    headers.Authorization = `Bearer ${token}`
  }

  const response = await fetch(`${API_URL}${endpoint}`, {
    ...options,
    headers,
  })

  const data = await response.json().catch(() => ({}))

  if (!response.ok) {
    if (response.status === 401) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('auth_user')

      if (window.location.pathname !== '/login') {
        window.location.href = '/login'
      }
    }

    const error = new Error(
      data.message || data.error?.message || 'Произошла ошибка при запросе',
    )

    error.status = response.status
    error.errors = data.errors || {}

    throw error
  }

  return data
}

export const api = {
  get(endpoint) {
    return request(endpoint)
  },

  post(endpoint, body) {
    return request(endpoint, {
      method: 'POST',
      body: JSON.stringify(body),
    })
  },

  put(endpoint, body) {
    return request(endpoint, {
      method: 'PUT',
      body: JSON.stringify(body),
    })
  },

  delete(endpoint) {
    return request(endpoint, {
      method: 'DELETE',
    })
  },
}

export const authApi = {
  register(data) {
    return api.post('/register', data)
  },

  login(data) {
    return api.post('/login', data)
  },

  logout() {
    return api.post('/logout')
  },

  user() {
    return api.get('/user')
  },
}

export const countriesApi = {
  getAll() {
    return api.get('/countries')
  },

  get(id) {
    return api.get(`/countries/${id}`)
  },

  create(data) {
    return api.post('/countries', data)
  },

  update(id, data) {
    return api.put(`/countries/${id}`, data)
  },

  delete(id) {
    return api.delete(`/countries/${id}`)
  },
}

export const toursApi = {
  getAll() {
    return api.get('/tours')
  },

  get(id) {
    return api.get(`/tours/${id}`)
  },

  create(data) {
    return api.post('/tours', data)
  },

  update(id, data) {
    return api.put(`/tours/${id}`, data)
  },

  delete(id) {
    return api.delete(`/tours/${id}`)
  },
}

export const clientsApi = {
  getAll() {
    return api.get('/clients')
  },

  get(id) {
    return api.get(`/clients/${id}`)
  },

  create(data) {
    return api.post('/clients', data)
  },

  update(id, data) {
    return api.put(`/clients/${id}`, data)
  },

  delete(id) {
    return api.delete(`/clients/${id}`)
  },
}
