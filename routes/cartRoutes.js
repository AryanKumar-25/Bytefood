const express = require('express');
const router = express.Router();
const cartController = require('../controllers/cartController');
const authMiddleware = require('../middleware/authMiddleware');

router.get('/cart', authMiddleware, cartController.getCart);
router.post('/cart/add', cartController.addToCart); // Handled inside controller for AJAX, but good to have
router.post('/cart/update', authMiddleware, cartController.updateQuantity);
router.post('/cart/remove', authMiddleware, cartController.removeItem);

module.exports = router;
