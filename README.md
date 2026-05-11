# BiteDash - Online Food Delivery System

BiteDash is a modern, high-performance food delivery platform refactored from PHP to a Node.js + Express + MySQL architecture.

## 🚀 Features
- **MVC Architecture**: Clean and modular codebase.
- **Authentication**: Secure registration and login using bcrypt.
- **Session Management**: Persistent sessions with express-session.
- **Database**: MySQL integration with prepared statements.
- **Modern UI**: Tailwind CSS, Cabinet Grotesk, and Satoshi typography.
- **Real-time Feel**: Cart updates and order tracking.

## 🛠️ Tech Stack
- **Backend**: Node.js, Express.js
- **Database**: MySQL
- **Template Engine**: EJS
- **Styling**: Tailwind CSS
- **Icons**: Iconify

## 📦 Installation

1. **Clone the project**
   ```bash
   cd BiteDash
   ```

2. **Install Dependencies**
   ```bash
   npm install
   ```

3. **Database Setup**
   - Open XAMPP/MySQL.
   - Create a database named `food_delivery`.
   - Import the `schema.sql` file provided in the root directory.

4. **Environment Configuration**
   - Open `.env` and update your MySQL credentials.
   ```env
   DB_HOST=localhost
   DB_USER=root
   DB_PASSWORD=
   DB_NAME=food_delivery
   ```

5. **Start the Server**
   ```bash
   npm start
   ```
   Or for development:
   ```bash
   npm run dev
   ```

## 📂 Project Structure
- `/controllers`: Logic for each route.
- `/models`: Database interactions.
- `/routes`: URL routing.
- `/views`: EJS templates (UI).
- `/public`: Static assets (CSS, JS, Images).
- `/middleware`: Authentication and security checks.

## 📝 License
This project is for educational purposes as part of a DBMS mini-project.
