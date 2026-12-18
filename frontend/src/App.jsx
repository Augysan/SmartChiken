import Header from './components/Header.jsx'
import Footer from './components/Footer.jsx'
import ProduitListe from './components/ProduitListe.jsx'

function App() {
  return (
    <div className="d-flex flex-column min-vh-100">
      <Header />
      <main className="container">
        <ProduitListe />
      </main>
      <Footer />
    </div>
  )
}

export default App