const liensUtiles = [
  { libelle: 'Nos produits', href: '#produits' },
  { libelle: 'Passer une commande', href: '#commandes' },
  { libelle: 'Conseils d’élevage', href: '#conseils' },
  { libelle: 'Questions fréquentes', href: '#faq' },
  { libelle: 'Mentions légales', href: '#mentions' },
]

const reseaux = [
  { nom: 'Facebook', icone: 'bi-facebook', url: 'https://www.facebook.com/' },
  { nom: 'WhatsApp', icone: 'bi-whatsapp', url: 'https://wa.me/' },
  { nom: 'Instagram', icone: 'bi-instagram', url: 'https://www.instagram.com/' },
  { nom: 'TikTok', icone: 'bi-tiktok', url: 'https://www.tiktok.com/' },
  { nom: 'YouTube', icone: 'bi-youtube', url: 'https://www.youtube.com/' },
]

// Calculé une seule fois au chargement : un composant doit rester « pur »
const annee = new Date().getFullYear()

function Footer() {
  return (
    <footer id="contact" className="sc-footer bg-dark text-white pt-5 pb-3 mt-auto">
      <div className="container">
        <div className="row g-4">
          {/* Colonne 1 : informations utiles */}
          <div className="col-md-4">
            <h5 className="text-uppercase mb-3">Informations utiles</h5>
            <ul className="list-unstyled small">
              <li className="mb-2"><i className="bi bi-geo-alt me-2"></i>Ferme SmartChicken, Ebolowa – Cameroun</li>
              <li className="mb-2"><i className="bi bi-telephone me-2"></i>+237 6XX XX XX XX</li>
              <li className="mb-2"><i className="bi bi-envelope me-2"></i>contact@smartchicken.cm</li>
              <li className="mb-2"><i className="bi bi-clock me-2"></i>Lundi – samedi : 7 h – 18 h</li>
              <li><i className="bi bi-phone me-2"></i>Paiement : Orange Money, MTN MoMo, espèces</li>
            </ul>
          </div>

          {/* Colonne 2 : liens utiles */}
          <div className="col-md-4">
            <h5 className="text-uppercase mb-3">Liens utiles</h5>
            <ul className="list-unstyled small">
              {liensUtiles.map((lien) => (
                <li className="mb-2" key={lien.href}>
                  <a href={lien.href}><i className="bi bi-chevron-right me-1"></i>{lien.libelle}</a>
                </li>
              ))}
            </ul>
          </div>

          {/* Colonne 3 : réseaux sociaux */}
          <div className="col-md-4">
            <h5 className="text-uppercase mb-3">Suivez-nous</h5>
            <p className="small text-white-50">Nouveautés, promotions et conseils d’élevage chaque semaine.</p>
            <div className="d-flex gap-2">
              {reseaux.map((reseau) => (
                <a
                  key={reseau.nom}
                  href={reseau.url}
                  target="_blank"
                  rel="noreferrer"
                  className="btn btn-outline-light btn-sm rounded-circle"
                  aria-label={reseau.nom}
                  title={reseau.nom}
                >
                  <i className={`bi ${reseau.icone}`}></i>
                </a>
              ))}
            </div>
          </div>
        </div>

        <hr className="border-secondary my-4" />
        <p className="text-center small text-white-50 mb-0">
          © {annee} SmartChicken — Tous droits réservés.
        </p>
      </div>
    </footer>
  )
}

export default Footer