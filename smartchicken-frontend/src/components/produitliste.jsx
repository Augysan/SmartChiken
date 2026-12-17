import produits from '../data/produits.json'
import Produit from './Produit.jsx'

function ProduitListe() {
  return (
    <section id="produits" className="py-5">
      <div className="d-flex justify-content-between align-items-end mb-4">
        <div>
          <h2 className="mb-0">Nos produits</h2>
          <p className="text-muted mb-0">Directement de la ferme, livrés à Ebolowa et environs.</p>
        </div>
        <span className="badge text-bg-dark">{produits.length} produits</span>
      </div>

      <div className="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
        {produits.map((produit) => (
          <div className="col" key={produit.id}>
            <Produit
              nom={produit.nom}
              categorie={produit.categorie}
              description={produit.description}
              prix={produit.prix}
              unite={produit.unite}
              stock={produit.stock}
              image={produit.image}
              nouveau={produit.nouveau}
            />
          </div>
        ))}
      </div>
    </section>
  )
}

export default ProduitListe