STEFA: Leather Watch Strap Web Application

**STEFA** is an online shop where watch owners find a leather strap that fits their watch. Customers choose
their lug width first, then leather and colour. Store admins manage the catalog, stock, orders and reviews from
an admin terminal. This repository is the complete Laravel project: the API, the shop pages and the admin pages.

Repositories
| Repository | Contents |
|---|---|
| [my-first-app](https://github.com/casiken123-cyber/my-first-app) | The complete project (this repository) |
| [stefa-product-backend](https://github.com/casiken123-cyber/stefa-product-backend) | The project, described from the API side |
| [stefa-product-frontend](https://github.com/casiken123-cyber/stefa-product-frontend) | The project, described from the pages side |

 Features

Customers
- Sign up, log in, log out, and reset a forgotten password
- Browse straps and filter by category, lug width, leather, colour and quick-release
- Strap details popup with specifications and a lug width guide
- Cart with a stock limit, checkout with shipping details and a payment method
- Order history and delivery notifications
- Reviews for purchased straps (one review per purchase, editable)
- Profile page with a photo

Admins
- Dashboard with sales, users, orders and low stock counters, a 7-day sales chart and recent orders
- User and admin account management
- Category, product (with image upload) and inventory management
- Order status updates (pending, processing, completed, cancelled) and custom delivery updates for customers
- Review moderation and a sales report with best sellers

Technologies
- PHP and Laravel 13 (Blade views, Eloquent ORM, migrations)
- Laravel Sanctum for token authentication
- SQLite database
- JavaScript, HTML and CSS (Fraunces, Inter and IBM Plex Mono fonts, brown and gold theme)
- Laravel Herd, Git and GitHub, VS Code


Admin accounts are stored in the `admins` table. Create the first admin with your seeder or `php artisan tinker`.

Open these pages:
- `/shop` for the shop
- `/login` to log in (customers and admins)
- `/admin` for the admin terminal (admin account required)

Project structure
| Folder | Contents |
|---|---|
| `app/Models` | Admin, Category, Notice, Order, OrderItem, Product, Review, User |
| `app/Http/Controllers` | API and page controllers |
| `routes` | Web routes and API routes (`php artisan route:list` shows all) |
| `resources/views` | Blade pages: shop, cart, order, profile, login, password reset and admin |
| `public/js` | Shared browser scripts (cart storage, password show/hide) |
| `database/migrations` | Table definitions |
| `tests` | Automated tests (`php artisan test`) |

Database
Tables: `users`, `admins`, `categories`, `products`, `orders`, `order_items`, `reviews`, `notices` and
`personal_access_tokens`. Orders belong to users and contain order items that refer to products. Reviews link
a user to a product. Notices link a user to an optional order. Admins can manage products and orders.

Team
- Leader: Ken A. Casiño
- Members: Junvelle Cortel, Reynaldo Arnado, Orlan Yamot, Kent Kyle Dag-on, Joven Tolentino
