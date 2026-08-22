import axios from 'axios'

const API_URL = 'http://localhost:8001/api/categories'

export const apiGetCategories = () => {
  return axios.get(API_URL)
}

export const apiGetCategory = (id) => {
  return axios.get(`${API_URL}/${id}`)
}

export const apiCreateCategory = (data) => {
  return axios.post(API_URL, data)
}

export const apiUpdateCategory = (id, data) => {
  return axios.put(`${API_URL}/${id}`, data)
}

export const apiDeleteCategory = (id) => {
  return axios.delete(`${API_URL}/${id}`)
}