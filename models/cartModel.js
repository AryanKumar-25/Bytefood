const db = require('./db');

const Cart = {
    getByUserId: async (userId) => {
        const [rows] = await db.execute(
            `SELECT c.*, f.name, f.price, f.image_url, f.restaurant_id, r.name as restaurant_name 
             FROM cart c 
             JOIN food_items f ON c.food_id = f.id 
             JOIN restaurants r ON f.restaurant_id = r.id
             WHERE c.user_id = ?`,
            [userId]
        );
        return rows;
    },
    addItem: async (userId, foodId, quantity = 1) => {
        const [existing] = await db.execute('SELECT * FROM cart WHERE user_id = ? AND food_id = ?', [userId, foodId]);
        if (existing.length > 0) {
            await db.execute('UPDATE cart SET quantity = quantity + ? WHERE id = ?', [quantity, existing[0].id]);
        } else {
            await db.execute('INSERT INTO cart (user_id, food_id, quantity) VALUES (?, ?, ?)', [userId, foodId, quantity]);
        }
    },
    updateQuantity: async (cartId, quantity) => {
        await db.execute('UPDATE cart SET quantity = ? WHERE id = ?', [quantity, cartId]);
    },
    removeItem: async (cartId) => {
        await db.execute('DELETE FROM cart WHERE id = ?', [cartId]);
    },
    clear: async (userId) => {
        await db.execute('DELETE FROM cart WHERE user_id = ?', [userId]);
    }
};

module.exports = Cart;
