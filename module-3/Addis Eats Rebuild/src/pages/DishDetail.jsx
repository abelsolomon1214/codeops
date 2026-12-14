import { useEffect, useState } from "react";
import { useParams } from "react-router-dom";
import { fetchDishes } from "../data/dishes";
import useCartStore from "../store/cartStore";

function DishDetail() {
  const { id } = useParams();

  const addToCart = useCartStore((state) => state.addToCart);
  const cart = useCartStore((state) => state.cart);

  const [dish, setDish] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    async function loadDish() {
      try {
        const data = await fetchDishes();

        const foundDish = data.find((item) => item.id === Number(id));

        if (!foundDish) {
          throw new Error("Dish Not Found");
        }

        setDish(foundDish);
      } catch (error) {
        setError(error.message);
      } finally {
        setLoading(false);
      }
    }

    loadDish();
  }, [id]);

  if (loading) {
    return <p>Loading dish...</p>;
  }

  if (error) {
    return <p>{error}</p>;
  }

  return (
    <section className="dish-detail">
      <img src={dish.image} alt={dish.name} />

      <div>
        <p>{dish.category}</p>

        <h1>{dish.name}</h1>

        <p>{dish.price} ETB</p>

        <button type="button" onClick={() => addToCart(dish)}>
            Add to Cart
        </button>
        <p>Cart items: {cart.length}</p>

      </div>

    </section>
  );
}

export default DishDetail;