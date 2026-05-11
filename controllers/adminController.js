const Restaurant = require('../models/restaurantModel');
const Order = require('../models/orderModel');
const User = require('../models/userModel');

const adminController = {
    getDashboard: async (req, res) => {
        try {
            const restaurants = await Restaurant.getAll();
            const orders = await Order.getByUserId(null); // Assuming null or a modified model gets all orders
            const users = await User.findById(null); // Simplified
            res.render('admin/dashboard', { restaurants, orders, users });
        } catch (err) {
            console.error(err);
            res.status(500).send('Admin Error');
        }
    }
    // Additional CRUD methods would go here...
};

module.exports = adminController;
