const express = require('express');
const router = express.Router();
const addressController = require('../controllers/addressController');
const authMiddleware = require('../middleware/authMiddleware');

router.get('/new', authMiddleware, addressController.getNewAddress);
router.post('/add', authMiddleware, addressController.postAddAddress);
router.delete('/:id', authMiddleware, addressController.deleteAddress);

module.exports = router;
