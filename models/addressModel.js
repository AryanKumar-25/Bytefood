const db = require('./db');

const Address = {
    getByUserId: async (userId) => {
        const [rows] = await db.execute('SELECT * FROM delivery_addresses WHERE user_id = ? ORDER BY created_at DESC', [userId]);
        return rows;
    },
    findById: async (id) => {
        const [rows] = await db.execute('SELECT * FROM delivery_addresses WHERE id = ?', [id]);
        return rows[0];
    },
    create: async (addressData) => {
        const { user_id, label, address_line, city, zip_code, phone } = addressData;
        const [result] = await db.execute(
            'INSERT INTO delivery_addresses (user_id, label, address_line, city, zip_code, phone) VALUES (?, ?, ?, ?, ?, ?)',
            [user_id, label, address_line, city, zip_code, phone]
        );
        return result.insertId;
    },
    delete: async (id, userId) => {
        await db.execute('DELETE FROM delivery_addresses WHERE id = ? AND user_id = ?', [id, userId]);
    }
};

module.exports = Address;
