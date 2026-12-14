export async function fetchDishes() {
  const response = await fetch("/data/dishes.json");

  if (!response.ok) {
    throw new Error("Failed to load dishes");
  }

  return response.json();
}