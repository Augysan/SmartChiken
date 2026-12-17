import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'

// 1. Styles de Bootstrap, puis les icônes
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap-icons/font/bootstrap-icons.min.css'
// 2. JavaScript de Bootstrap (menu burger, listes déroulantes…)
import 'bootstrap/dist/js/bootstrap.bundle.min.js'
// 3. Nos styles en dernier, pour pouvoir surcharger Bootstrap
import './index.css'

import App from './App.jsx'

createRoot(document.getElementById('root')).render(
  <StrictMode>
    <App />
  </StrictMode>,
)