function Home() {
  return (
    <section className="home-section">
      <div className="home-content">
        <h1>Welcome to Addis Eats</h1>

        <p>
          Discover and order delicious Ethiopian food from one place.
        </p>

        <a href="/menu" className="home-button">
          Explore Menu
        </a>
      </div>
    </section>
  );
}

export default Home;