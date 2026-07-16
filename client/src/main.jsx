import React from 'react'
import ReactDOM from 'react-dom/client'
import { BrowserRouter } from 'react-router-dom'
import App from './App'
import './styles/globals.css'

const getBasename = () => {
  if (typeof window === 'undefined') return '/'

  const { pathname } = window.location
  if (pathname === '/portfolio/client' || pathname.startsWith('/portfolio/client/')) {
    return '/portfolio/client'
  }
  if (pathname === '/portfolio/client-dist' || pathname.startsWith('/portfolio/client-dist/')) {
    return '/portfolio/client-dist'


    
  }

  return '/'
}

ReactDOM.createRoot(document.getElementById('root')).render(
  <React.StrictMode>
    <BrowserRouter basename={getBasename()}>
      <App />
    </BrowserRouter>
  </React.StrictMode>
)
