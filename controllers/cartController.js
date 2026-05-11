const Cart = require('../models/cartModel');

const cartController = {
    getCart: async (req, res) => {
        if (!req.session.userId) return res.redirect('/login');
        try {
            const cartItems = await Cart.getByUserId(req.session.userId);
            res.render('cart', { 
                cartItems,
                user: { name: req.session.userName }
            });
        } catch (err) {
            console.error(err);
            res.status(500).send('Server Error');
        }
    },
    addToCart: async (req, res) => {
        if (!req.session.userId) return res.json({ success: false, message: 'Please login first' });
        const { foodId, quantity } = req.body;
        try {
            await Cart.addItem(req.session.userId, foodId, quantity);
            res.json({ success: true, message: 'Added to cart' });
        } catch (err) {
            console.error(err);
            res.json({ success: false, message: 'Error adding to cart' });
        }
    },
    updateQuantity: async (req, res) => {
        const { cartId, quantity } = req.body;
        try {
            await Cart.updateQuantity(cartId, quantity);
            res.json({ success: true });
        } catch (err) {
            console.error(err);
            res.json({ success: false });
        }
    },
    removeItem: async (req, res) => {
        const { cartId } = req.body;
        try {
            await Cart.removeItem(cartId);
            res.json({ success: true });
        } catch (err) {
            console.error(err);
            res.json({ success: false });
        }
    }
};

module.exports = cartController;
