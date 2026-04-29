# FoodieExpress - Food Delivery System

FoodieExpress is a comprehensive Food Delivery web application built with a robust PHP and MySQL backend. The platform provides a seamless experience for users to browse restaurants, explore menus, and place orders, while offering a powerful administrative dashboard to manage the entire ecosystem.

## 🚀 Tech Stack

*   **Frontend:**
    *   HTML5 & CSS3
    *   Vanilla JavaScript
    *   Bootstrap 5 (via CDN for responsive design and UI components)
    *   Bootstrap Icons
*   **Backend:**
    *   PHP (Core PHP)
*   **Database:**
    *   MySQL (Relational Database Management System)

## 📋 Features Implemented

### **User Panel**
*   **Authentication:** Secure User Registration and Login functionality.
*   **Restaurant Discovery:** Browse a curated list of available restaurants along with their details (cuisine type, operating hours, and location).
*   **Interactive Menus:** View dishes offered by specific restaurants with pricing.
*   **Cart Management:** Add dishes to a shopping cart before checkout.
*   **Order Placement:** Place food orders securely and seamlessly.
*   **Order Tracking:** View order history and monitor the real-time status of current orders (e.g., Pending, Delivered).
*   **Feedback System:** Submit remarks and feedback regarding the food and service.

### **Admin Panel**
*   **Admin Authentication:** Secure access to the administrative dashboard.
*   **Dashboard Overview:** Centralized hub for monitoring the platform's activity.
*   **Restaurant Management:** Full CRUD (Create, Read, Update, Delete) operations for restaurants.
*   **Dish/Menu Management:** Add, edit, or remove dishes linked to specific restaurants.
*   **Order Management:** Oversee all user orders and update their statuses (e.g., mark as Delivered).
*   **User Management:** View registered users on the platform.
*   **Feedback Monitoring:** Read and review remarks submitted by users.

## 🗄️ Database Schema

The system relies on a relational database design with the following key entities:
*   `admin`: Stores administrator credentials.
*   `users`: Stores customer information, including name, email, and delivery address.
*   `restaurant`: Contains restaurant details, linked to an managing admin.
*   `dishes`: Stores food items, pricing, and links them to specific restaurants.
*   `orders`: Tracks user orders, quantities, timestamps, and delivery status.
*   `remark`: Captures user feedback and reviews.

## ⚙️ Installation & Setup

1.  **Clone the Repository:**
    ```bash
    git clone <repository_url>
    ```
2.  **Environment Setup:**
    Ensure you have a local server environment like XAMPP, MAMP, or LAMP installed with PHP and MySQL.
3.  **Database Configuration:**
    *   Open your database management tool (e.g., phpMyAdmin).
    *   Create a new database named `food_delivery_system`.
    *   Import the provided `food_delivery.sql` file into the newly created database.
4.  **Connect Database:**
    *   Ensure the database credentials in `includes/db_connect.php` match your local database settings (typically `root` user with an empty password on XAMPP).
5.  **Run the Application:**
    *   Place the project folder in your server's root directory (e.g., `htdocs` for XAMPP).
    *   Access the application via your web browser: `http://localhost/food-delivery`

## 🔐 Default Credentials

To test the application, you can use the sample data provided in the SQL file:

*   **Admin Login:**
    *   Email: `admin@foodie.com`
    *   Password: `admin123`
*   **User Login:**
    *   Email: `john@example.com`
    *   Password: `12345`

---
*Developed as a robust solution for online food ordering and management.*
