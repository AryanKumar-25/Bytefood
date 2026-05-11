const Cart = require('../models/cartModel');

const globalMiddleware = async (req, res, next) => {
    // Set user data globally
    res.locals.user = req.session.userId ? { 
        id: req.session.userId, 
        name: req.session.userName,
        email: req.session.userEmail 
    } : null;

    // Set cart count globally
    res.locals.cartCount = 0;
    if (req.session.userId) {
        try {
            const cartItems = await Cart.getByUserId(req.session.userId);
            res.locals.cartCount = cartItems.length;
        } catch (err) {
            console.error('Global Middleware Cart Error:', err);
        }
    }

    next();
};

module.exports = globalMiddleware;
