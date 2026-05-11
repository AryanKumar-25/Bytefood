const db = require('./db');

const Order = {
    create: async (orderData) => {
        const { user_id, restaurant_id, address_id, total_amount, payment_method, items } = orderData;
        console.log('--- DB: Creating Order ---');
        console.log('Input:', { user_id, restaurant_id, address_id, total_amount, payment_method });

        try {
            const [result] = await db.execute(
                'INSERT INTO orders (user_id, restaurant_id, address_id, total_amount, payment_method, status, payment_status) VALUES (?, ?, ?, ?, ?, "Pending", "Pending")',
                [user_id, restaurant_id, address_id, total_amount, payment_method]
            );
            const orderId = result.insertId;
            console.log('Order ID generated:', orderId);

            for (const item of items) {
                console.log('Adding item:', item.food_id, 'Qty:', item.quantity);
                await db.execute(
                    'INSERT INTO order_details (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)',
                    [orderId, item.food_id, item.quantity, item.price]
                );
            }
            return orderId;
        } catch (error) {
            console.error('DATABASE ERROR in Order.create:', error);
            throw error; // Rethrow to be caught by controller
        }
    },
    getByUserId: async (userId) => {
        const [rows] = await db.execute(
            `SELECT o.*, r.name as restaurant_name, r.image_url as restaurant_image
             FROM orders o 
             JOIN restaurants r ON o.restaurant_id = r.id 
             WHERE o.user_id = ? ORDER BY o.created_at DESC`,
            [userId]
        );
        return rows;
    },
    findById: async (orderId) => {
        const [rows] = await db.execute(
            `SELECT o.*, r.name as restaurant_name, a.address_line, a.city 
             FROM orders o 
             JOIN restaurants r ON o.restaurant_id = r.id 
             JOIN delivery_addresses a ON o.address_id = a.id
             WHERE o.id = ?`,
            [orderId]
        );
        return rows[0];
    },
    getOrderDetails: async (orderId) => {
        const [rows] = await db.execute(
            `SELECT od.*, f.name as food_name 
             FROM order_details od 
             JOIN food_items f ON od.food_id = f.id 
             WHERE od.order_id = ?`,
            [orderId]
        );
        return rows;
    }
};

module.exports = Order;
