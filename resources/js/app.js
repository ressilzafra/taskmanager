import '../css/app.css'
import { createApp } from 'vue'
import App from './App.vue'
import { vuetify } from './plugins/vuetify'

import axios from 'axios'
const api = axios.create({
  baseURL: '/', 
  headers: {
    'X-Requested-With': 'XMLHttpRequest',
  },
  withCredentials: false,
})

const app = createApp(App)
app.config.globalProperties.$axios = api

app.provide('axios', api)

app.use(vuetify).mount('#app')