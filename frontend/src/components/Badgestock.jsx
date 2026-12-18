
function BadgeStock({ stock }) {
  if (stock === 0) {
    return <span className="badge bg-danger">Rupture</span>
  }

  if (stock < 30) {
    return <span className="badge bg-warning text-dark">Stock faible</span>
  }

  return <span className="badge bg-success">En stock</span>
}

export default BadgeStock
