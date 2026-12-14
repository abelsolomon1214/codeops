import { Link } from "react-router-dom";

function DishCard({ dish }) {
  return (
    <article className="dish-card">
      <img src={dish.image} alt={dish.name} />

      <div className="dish-card-content">
        <p>{dish.category}</p>

        <h2>{dish.name}</h2>

        <p>{dish.price} ETB</p>

        <Link to={`/menu/${dish.id}`} className="dish-card-link">
          View Details
        </Link>
      </div>
    </article>
  );
}

export default DishCard;