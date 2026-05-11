const Order = require('../models/orderModel');
const Cart = require('../models/cartModel');
const Address = require('../models/addressModel');

const orderController = {
    getCheckout: async (req, res) => {
        if (!req.session.userId) return res.redirect('/login');
        
        console.log('--- Loading Checkout ---');
        console.log('User ID:', req.session.userId);

        try {
            const cartItems = await Cart.getByUserId(req.session.userId);
            if (!cartItems || cartItems.length === 0) {
                console.log('Checkout attempt with empty cart.');
                return res.redirect('/cart');
            }
            
            const addresses = await Address.getByUserId(req.session.userId) || [];
            
            console.log('Checkout data: Items:', cartItems.length, 'Addresses:', addresses.length);

            res.render('checkout', { 
                cartItems,
                addresses
            });
        } catch (err) {
            console.error('CRITICAL CHECKOUT ERROR:', err);
            res.status(500).render('error', { 
                message: 'There was a problem loading the checkout page. Please try again.',
                error: err 
            });
        }
    },
    placeOrder: async (req, res) => {
        if (!req.session.userId) return res.redirect('/login');
        const { address_id, payment_method } = req.body;
        
        console.log('--- Placing Order ---');
        console.log('User ID:', req.session.userId);
        console.log('Address ID:', address_id);
        console.log('Payment Method:', payment_method);

        try {
            const cartItems = await Cart.getByUserId(req.session.userId);
            console.log('Cart Items:', JSON.stringify(cartItems, null, 2));

            if (!cartItems || cartItems.length === 0) {
                console.log('Cart is empty.');
                return res.render('cart', { 
                    cartItems: [], 
                    error: 'Your cart is empty. Please add items before checking out.',
                    user: { name: req.session.userName }
                });
            }

            if (!payment_method) {
                console.log('Payment method not selected.');
                return res.render('checkout', {
                    cartItems,
                    error: 'Please select a payment method.',
                    user: { name: req.session.userName }
                });
            }

            if (!address_id) {
                console.log('Address not selected.');
                return res.render('checkout', {
                    cartItems,
                    addresses: await Address.getByUserId(req.session.userId),
                    error: 'Please select a delivery address.',
                    user: { name: req.session.userName }
                });
            }

            // Verify address belongs to user
            const userAddresses = await Address.getByUserId(req.session.userId);
            const validAddress = userAddresses.find(a => a.id == address_id);
            if (!validAddress) {
                console.log('Invalid address selection.');
                return res.render('checkout', {
                    cartItems,
                    addresses: userAddresses,
                    error: 'Invalid address selected. Please choose a valid address.',
                    user: { name: req.session.userName }
                });
            }

            const subtotal = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const total_amount = subtotal + 3.50; // Including tax/fees
            
            const orderId = await Order.create({
                user_id: req.session.userId,
                restaurant_id: cartItems[0].restaurant_id,
                address_id,
                total_amount,
                payment_method,
                items: cartItems.map(item => ({ 
                    food_id: item.food_id, 
                    quantity: item.quantity, 
                    price: item.price 
                }))
            });

            console.log('Order created successfully with ID:', orderId);

            await Cart.clear(req.session.userId);
            console.log('Cart cleared for user:', req.session.userId);

            res.redirect(`/track-order/${orderId}`);
        } catch (err) {
            console.error('CRITICAL ERROR PLACING ORDER:', err);
            // Re-fetch cart items to render checkout again with error
            try {
                const cartItems = await Cart.getByUserId(req.session.userId);
                res.render('checkout', {
                    cartItems,
                    error: 'Failed to place order: ' + err.message,
                    user: { name: req.session.userName }
                });
            } catch (innerErr) {
                res.status(500).send('Internal Server Error: ' + err.message);
            }
        }
    },
    getOrders: async (req, res) => {
        if (!req.session.userId) return res.redirect('/login');
        try {
            const orders = await Order.getByUserId(req.session.userId);
            res.render('orders', { 
                orders,
                user: { name: req.session.userName }
            });
        } catch (err) {
            console.error(err);
            res.status(500).send('Server Error');
        }
    },
    getConfirmation: async (req, res) => {
        const { id } = req.params;
        try {
            const order = await Order.findById(id);
            res.render('confirmation', { 
                order,
                user: { name: req.session.userName }
            });
        } catch (err) {
            console.error(err);
            res.status(500).send('Server Error');
        }
    },
    trackOrder: async (req, res) => {
        const { id } = req.params;
        try {
            const order = await Order.findById(id);
            res.render('track-order', { 
                order,
                user: { name: req.session.userName }
            });
        } catch (err) {
            console.error(err);
            res.status(500).send('Server Error');
        }
    }
};

module.exports = orderController;
