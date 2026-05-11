const User = require('../models/userModel');
const Address = require('../models/addressModel');
const Order = require('../models/orderModel');

const profileController = {
    getProfile: async (req, res) => {
        if (!req.session.userId) return res.redirect('/login');
        
        console.log('--- Loading Profile ---');
        console.log('User ID from session:', req.session.userId);

        try {
            const user = await User.findById(req.session.userId);
            if (!user) {
                console.log('User not found in database.');
                return res.redirect('/logout');
            }

            const addresses = await Address.getByUserId(req.session.userId) || [];
            const orders = await Order.getByUserId(req.session.userId) || [];

            console.log('Data loaded: Addresses count:', addresses.length, 'Orders count:', orders.length);

            res.render('profile', {
                user, // This includes email, phone, etc. from DB
                addresses,
                orders: orders.slice(0, 5)
            });
        } catch (err) {
            console.error('CRITICAL PROFILE ERROR:', err);
            res.status(500).render('error', { 
                message: 'Could not load your profile. Please try again later.',
                error: err 
            });
        }
    }
};

module.exports = profileController;
