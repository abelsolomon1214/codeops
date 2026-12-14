import { useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import useCartStore from "../store/cartStore";
import Field from "../components/Field";

function Checkout() {
  const cart = useCartStore((state) => state.cart);
  const clearCart = useCartStore((state) => state.clearCart);

  const navigate = useNavigate();

  const [formData, setFormData] = useState({
    name: "",
    email: "",
    phone: "",
    address: "",
  });

  const total = cart.reduce(
    (sum, dish) => sum + dish.price * dish.quantity,
    0
  );

  function handleChange(event) {
    const { name, value } = event.target;

    setFormData((previousData) => ({
      ...previousData,
      [name]: value,
    }));
  }

  function handleSubmit(event) {
    event.preventDefault();

    if (cart.length === 0) {
      return;
    }

    clearCart();

    navigate("/receipt", {
      state: {
        customer: formData,
        total,
      },
    });
  }

  if (cart.length === 0) {
    return (
      <section className="checkout-section">
        <h1>Checkout</h1>
        <p>Your cart is empty.</p>

        <Link to="/menu" className="checkout-button">
          Browse Menu
        </Link>
      </section>
    );
  }

  return (
    <section className="checkout-section">
      <h1>Checkout</h1>

      <form onSubmit={handleSubmit}>
        <Field
          label="Full Name"
          name="name"
          value={formData.name}
          onChange={handleChange}
        />

        <Field
          label="Email"
          name="email"
          type="email"
          value={formData.email}
          onChange={handleChange}
        />

        <Field
          label="Phone"
          name="phone"
          type="tel"
          value={formData.phone}
          onChange={handleChange}
        />

        <Field
          label="Address"
          name="address"
          value={formData.address}
          onChange={handleChange}
        />

        <div className="checkout-summary">
          <h2>Total: {total} ETB</h2>
        </div>

        <button type="submit">
          Place Order
        </button>
      </form>
    </section>
  );
}

export default Checkout;