import { useEffect, useState } from "react";
import { fetchDishes } from "../data/dishes";
import DishCard from "../components/DishCard";
import MenuUnavailable from "../components/MenuUnavailable";
import RouteSkeleton from "../components/RouteSkeleton";

function Menu() {
  const [dishes, setDishes] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    async function loadDishes() {
      try {
        const data = await fetchDishes();
        setDishes(data);
      } catch (error) {
        setError(error.message);
      } finally {
        setLoading(false);
      }
    }

    loadDishes();
  }, []);

  if (loading) {
    return <RouteSkeleton />;
  }

  if (error) {
    return <MenuUnavailable/>;
  }

  return (
    <section className="menu-section">
      <h1>Our Menu</h1>

      <div className="menu-grid">
        {dishes.map((dish) => (
          <DishCard key={dish.id} dish={dish} />
        ))}
      </div>
    </section>
  );
}

export default Menu;