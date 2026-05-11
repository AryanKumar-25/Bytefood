const db = require('./db');

const Restaurant = {
    getAll: async () => {
        const [rows] = await db.execute('SELECT * FROM restaurants');
        return rows;
    },
    getFeatured: async () => {
        const [rows] = await db.execute('SELECT * FROM restaurants WHERE is_featured = TRUE');
        return rows;
    },
    findById: async (id) => {
        const [rows] = await db.execute('SELECT * FROM restaurants WHERE id = ?', [id]);
        return rows[0];
    },
    findByCategory: async (category) => {
        const [rows] = await db.execute('SELECT * FROM restaurants WHERE category = ?', [category]);
        return rows;
    }
};

module.exports = Restaurant;
