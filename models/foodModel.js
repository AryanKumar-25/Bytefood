const db = require('./db');

const FoodItem = {
    getByRestaurantId: async (restaurantId) => {
        const [rows] = await db.execute('SELECT * FROM food_items WHERE restaurant_id = ? AND is_available = TRUE', [restaurantId]);
        return rows;
    },
    findById: async (id) => {
        const [rows] = await db.execute('SELECT * FROM food_items WHERE id = ?', [id]);
        return rows[0];
    }
};

module.exports = FoodItem;
