import { create } from "zustand";

const useCartStore = create((set) => ({
  cart: [],

  addToCart: (dish) =>
    set((state) => {
      const existingDish = state.cart.find(
        (item) => item.id === dish.id
      );

      if (existingDish) {
        return {
          cart: state.cart.map((item) =>
            item.id === dish.id
              ? { ...item, quantity: item.quantity + 1 }
              : item
          ),
        };
      }

      return {
        cart: [...state.cart, { ...dish, quantity: 1 }],
      };
    }),

  increaseQuantity: (dishId) =>
    set((state) => ({
      cart: state.cart.map((dish) =>
        dish.id === dishId
          ? { ...dish, quantity: dish.quantity + 1 }
          : dish
      ),
    })),

  decreaseQuantity: (dishId) =>
    set((state) => ({
      cart: state.cart
        .map((dish) =>
          dish.id === dishId
            ? { ...dish, quantity: dish.quantity - 1 }
            : dish
        )
        .filter((dish) => dish.quantity > 0),
    })),

  removeFromCart: (dishId) =>
    set((state) => ({
      cart: state.cart.filter((dish) => dish.id !== dishId),
    })),

  clearCart: () =>
    set({
      cart: [],
    }),
}));

export default useCartStore;