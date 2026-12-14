import { Link, useLocation } from "react-router-dom";

function Receipt() {
  const location = useLocation();

  const customer = location.state?.customer;
  const total = location.state?.total;

  if (!customer) {
    return (
      <section className="receipt-section">
        <h1>No Receipt Available</h1>
        <p>Please place an order first.</p>

        <Link to="/menu" className="checkout-button">
          Browse Menu
        </Link>
      </section>
    );
  }

  return (
    <section className="receipt-section">
      <h1>Order Confirmed</h1>

      <p>Thank you, {customer.name}!</p>

      <p>Email: {customer.email}</p>

      <p>Phone: {customer.phone}</p>

      <p>Address: {customer.address}</p>

      <h2>Total Paid: {total} ETB</h2>

      <Link to="/menu" className="checkout-button">
        Back to Menu
      </Link>
    </section>
  );
}

export default Receipt;