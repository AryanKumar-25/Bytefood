const Address = require('../models/addressModel');

const addressController = {
    getNewAddress: (req, res) => {
        if (!req.session.userId) return res.redirect('/login');
        res.render('add-address', { 
            redirect: req.query.redirect || '/profile'
        });
    },
    postAddAddress: async (req, res) => {
        if (!req.session.userId) return res.redirect('/login');
        const { label, address_line, city, zip_code, phone, redirect } = req.body;

        // Validation
        if (!address_line || !city || !phone) {
            return res.render('add-address', {
                error: 'Address line, City, and Phone are required.',
                redirect
            });
        }

        try {
            console.log('--- Adding New Address ---');
            console.log('Data:', { user_id: req.session.userId, label, address_line, city, zip_code, phone });

            await Address.create({
                user_id: req.session.userId,
                label: label || 'Home',
                address_line,
                city,
                zip_code,
                phone
            });

            console.log('Address added successfully. Redirecting to:', redirect);
            res.redirect(redirect || '/profile');
        } catch (err) {
            console.error('DATABASE ERROR in postAddAddress:', err);
            res.render('add-address', { 
                error: 'Failed to add address: ' + err.message,
                redirect
            });
        }
    },
    deleteAddress: async (req, res) => {
        if (!req.session.userId) return res.status(401).json({ success: false });
        const { id } = req.params;
        try {
            await Address.delete(id, req.session.userId);
            res.json({ success: true });
        } catch (err) {
            console.error('DATABASE ERROR in deleteAddress:', err);
            res.status(500).json({ success: false });
        }
    }
};

module.exports = addressController;
