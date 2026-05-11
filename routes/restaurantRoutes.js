const express = require('express');
const router = express.Router();
const restaurantController = require('../controllers/restaurantController');

router.get('/', restaurantController.getIndex);
router.get('/restaurants', restaurantController.getAllRestaurants);
router.get('/restaurants/:id/menu', restaurantController.getMenu);

module.exports = router;
