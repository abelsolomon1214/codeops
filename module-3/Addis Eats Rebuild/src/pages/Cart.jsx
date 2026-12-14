import { Link } from "react-router-dom";
import useCartStore from "../store/cartStore";

function Cart() {
  const cart = useCartStore((state) => state.cart);
  const increaseQuantity = useCartStore(
    (state) => state.increaseQuantity
  );
  const decreaseQuantity = useCartStore(
    (state) => state.decreaseQuantity
  );
  const removeFromCart = useCartStore(
    (state) => state.removeFromCart
  );
  const clearCart = useCartStore((state) => state.clearCart);

  const total = cart.reduce(
    (sum, dish) => sum + dish.price * dish.quantity,
    0
  );

  if (cart.length === 0) {
    return (
      <section className="cart-section">
        <h1>Your Cart</h1>
        <p>Your cart is empty.</p>

        <Link to="/menu" className="checkout-button">
          Browse Menu
        </Link>
      </section>
    );
  }

  return (
    <section className="cart-section">
      <h1>Your Cart</h1>

      {cart.map((dish) => (
        <article key={dish.id} className="cart-item">
          <img src={dish.image} alt={dish.name} />

          <div>
            <h2>{dish.name}</h2>

            <p>{dish.price} ETB each</p>

            <p>
              Subtotal: {dish.price * dish.quantity} ETB
            </p>

            <div className="quantity-controls">
              <button
                type="button"
                onClick={() => decreaseQuantity(dish.id)}
              >
                −
              </button>

              <span>{dish.quantity}</span>

              <button
                type="button"
                onClick={() => increaseQuantity(dish.id)}
              >
                +
              </button>
            </div>

            <button
              type="button"
              onClick={() => removeFromCart(dish.id)}
            >
              Remove
            </button>
          </div>
        </article>
      ))}

      <div className="cart-total">
        <h2>Total: {total} ETB</h2>

        <button type="button" onClick={clearCart}>
          Clear Cart
        </button>

        <Link to="/checkout" className="checkout-button">
          Go to Checkout
        </Link>
      </div>
    </section>
  );
}

export default Cart;