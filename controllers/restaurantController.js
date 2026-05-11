const Restaurant = require('../models/restaurantModel');
const FoodItem = require('../models/foodModel');

const restaurantController = {
    getIndex: async (req, res) => {
        try {
            const featuredRestaurants = await Restaurant.getFeatured();
            res.render('index', { 
                restaurants: featuredRestaurants,
                user: req.session.userId ? { name: req.session.userName } : null
            });
        } catch (err) {
            console.error(err);
            res.status(500).send('Server Error');
        }
    },
    getAllRestaurants: async (req, res) => {
        try {
            const restaurants = await Restaurant.getAll();
            res.render('restaurants', { 
                restaurants,
                user: req.session.userId ? { name: req.session.userName } : null
            });
        } catch (err) {
            console.error(err);
            res.status(500).send('Server Error');
        }
    },
    getMenu: async (req, res) => {
        const { id } = req.params;
        try {
            const restaurant = await Restaurant.findById(id);
            const foodItems = await FoodItem.getByRestaurantId(id);
            res.render('menu', { 
                restaurant, 
                foodItems,
                user: req.session.userId ? { name: req.session.userName } : null
            });
        } catch (err) {
            console.error(err);
            res.status(500).send('Server Error');
        }
    }
};

module.exports = restaurantController;
