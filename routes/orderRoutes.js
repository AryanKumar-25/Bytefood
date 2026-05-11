const express = require('express');
const router = express.Router();
const orderController = require('../controllers/orderController');
const authMiddleware = require('../middleware/authMiddleware');

router.get('/checkout', authMiddleware, orderController.getCheckout);
router.post('/orders/place', authMiddleware, orderController.placeOrder);
router.get('/orders', authMiddleware, orderController.getOrders);
router.get('/orders/:id/confirmation', authMiddleware, orderController.getConfirmation);
router.get('/track-order/:id', authMiddleware, orderController.trackOrder);

module.exports = router;
