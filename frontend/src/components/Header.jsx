// Liens de la barre de navigation : les ajouter ici, pas dans le JSX
const liens = [
  { libelle: 'Accueil', href: '#accueil', icone: 'bi-house' },
  { libelle: 'Nos produits', href: '#produits', icone: 'bi-basket' },
  { libelle: 'Commandes', href: '#commandes', icone: 'bi-truck' },
  { libelle: 'Conseils d’élevage', href: '#conseils', icone: 'bi-journal-text' },
  { libelle: 'Contact', href: '#contact', icone: 'bi-telephone' },
]

function Header() {
  return (
    <header id="accueil">
      {/* Bloc 1 : logo, nom et slogan */}
      <div className="sc-marque text-white py-3">
        <div className="container d-flex align-items-center gap-3">
          <img src="/logo.svg" alt="Logo SmartChicken" className="sc-logo" />
          <div>
            <h1 className="h2 fw-bold mb-0">SmartChicken</h1>
            <p className="mb-0 fst-italic">Du poulailler à votre table, la qualité en confiance</p>
          </div>
          <div className="ms-auto d-none d-md-block text-end small">
            <i className="bi bi-telephone-fill me-1"></i> +237 678 62 75 97
            <br />
            <i className="bi bi-clock me-1"></i> Lun – Sam, 7 h – 18 h
          </div>
        </div>
      </div>

      {/* Bloc 2 : barre de navigation */}
      <nav className="navbar navbar-expand-lg navbar-dark sc-navbar">
        <div className="container">
          <span className="navbar-brand d-lg-none">Menu</span>
          <button
            className="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menuPrincipal"
            aria-controls="menuPrincipal"
            aria-expanded="false"
            aria-label="Ouvrir le menu"
          >
            <span className="navbar-toggler-icon"></span>
          </button>

          <div className="collapse navbar-collapse" id="menuPrincipal">
            <ul className="navbar-nav me-auto">
              {liens.map((lien) => (
                <li className="nav-item" key={lien.href}>
                  <a className="nav-link" href={lien.href}>
                    <i className={`bi ${lien.icone} me-1`}></i>
                    {lien.libelle}
                  </a>
                </li>
              ))}
            </ul>
            <button type="button" className="btn btn-outline-light btn-sm">
              <i className="bi bi-box-arrow-in-right me-1"></i> Connexion
            </button>
          </div>
        </div>
      </nav>
    </header>
  )
}

export default Header