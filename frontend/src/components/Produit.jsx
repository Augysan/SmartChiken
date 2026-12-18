// Formate 18500 en « 18 500 FCFA »
const formaterPrix = (montant) => `${new Intl.NumberFormat('fr-FR').format(montant)} FCFA`

const IMAGE_PAR_DEFAUT = '/images/produits/defaut.svg'

// Les props arrivent dans un seul objet ; on le « déstructure » pour nommer chaque prop.
// « nouveau = false » : valeur utilisée si le parent n'envoie pas la prop.
function Produit({ nom, categorie, description, prix, unite, stock, image, nouveau = false }) {
  const enRupture = stock === 0

  return (
    <div className="card h-100 shadow-sm">
      <img
        src={image || IMAGE_PAR_DEFAUT}
        alt={nom}
        className="card-img-top sc-produit-image"
        onError={(e) => {
          e.currentTarget.onerror = null // évite une boucle si l'image par défaut manque aussi
          e.currentTarget.src = IMAGE_PAR_DEFAUT
        }}
      />

      <div className="card-body d-flex flex-column">
        <div className="mb-2">
          <span className="badge text-bg-secondary me-1">{categorie}</span>
          {nouveau && <span className="badge text-bg-warning">Nouveau</span>}
        </div>

        <h5 className="card-title">{nom}</h5>
        <p className="card-text small text-muted flex-grow-1">{description}</p>

        <p className="fs-5 fw-bold sc-prix mb-1">
          {formaterPrix(prix)} <small className="fs-6 fw-normal text-muted">/ {unite}</small>
        </p>
        <p className={`small mb-3 ${enRupture ? 'text-danger' : 'text-success'}`}>
          <i className={`bi ${enRupture ? 'bi-x-circle' : 'bi-check-circle'} me-1`}></i>
          {enRupture ? 'Rupture de stock' : `${stock} en stock`}
        </p>

        <button type="button" className="btn btn-success w-100" disabled={enRupture}>
          <i className="bi bi-cart-plus me-1"></i> Ajouter au panier
        </button>
      </div>
    </div>
  )
}

export default Produit