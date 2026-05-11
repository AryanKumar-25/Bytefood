const bcrypt = require('bcrypt');
const User = require('../models/userModel');

const authController = {
    getLogin: (req, res) => {
        res.render('login', { error: null });
    },
    postLogin: async (req, res) => {
        const { email, password } = req.body;
        try {
            const user = await User.findByEmail(email);
            if (user && await bcrypt.compare(password, user.password)) {
                req.session.userId = user.id;
                req.session.userName = user.name;
                return res.redirect('/');
            }
            res.render('login', { error: 'Invalid email or password' });
        } catch (err) {
            console.error(err);
            res.render('login', { error: 'Something went wrong' });
        }
    },
    getRegister: (req, res) => {
        res.render('register', { error: null });
    },
    postRegister: async (req, res) => {
        const { name, email, password, phone } = req.body;
        try {
            const existingUser = await User.findByEmail(email);
            if (existingUser) {
                return res.render('register', { error: 'Email already registered' });
            }
            const hashedPassword = await bcrypt.hash(password, 10);
            await User.create({ name, email, password: hashedPassword, phone });
            res.redirect('/login');
        } catch (err) {
            console.error(err);
            res.render('register', { error: 'Something went wrong' });
        }
    },
    logout: (req, res) => {
        req.session.destroy();
        res.redirect('/');
    }
};

module.exports = authController;
