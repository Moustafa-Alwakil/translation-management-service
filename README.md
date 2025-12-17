# Recapet Coding Challenge

## Installation Instructions

1. Ensure your PHP version is **8.4**.
2. Open the project and navigate to the **root directory** in your terminal.
3. Run the following command to install dependencies:
   ```bash
   composer install
   ```
4. Copy the `.env.example` file located in the root directory and rename it to `.env`.
5. Generate an application key by running:
   ```bash
   php artisan key:generate
   ```
6. Migrate the database tables and seed initial data using:
   ```bash
   php artisan migrate --seed
   ```
7. Run the custom Artisan command to generate translation keys used for API response time testing:
   ```bash
   php generate:translation-keys
   ```
8. Start the development server with:
   ```bash
   php artisan serve
   ```
   If you’re using **Laravel Valet**, you can access the project at:
   ```
   http://project-name.test
   ```
9. The project should now be running successfully on your machine.

---

## Testing Credentials

- **Email:** moustafaalwakil@gmail.com
- **Password:** Password@123
  > You can find the **Postman collection** within the project files at the root directory under the name **`Translation Manager Service.postman_collection.json`**.

---

## Design Decisions

- Implemented **full-text search** index on translation key values to optimize and speed up search performance.
- Used **Action Classes** for each action in the application to keep the code modular and maintainable.
- **API route files are separated** to ensure a more stable, consistent, and organized project structure.
- Implemented **Custom Exceptions** for all non-validation error scenarios, providing clearer error handling and better debugging.
- Introduced a **Data Transfer Object (DTO) layer** between the request and action layers. For example, user creation after the register request is handled through a DTO for cleaner and more structured data flow.
- Ensured consistent code style and automated formatting using **Laravel Pint**, providing a custom pint.json configuration to define the formatting strategy.
- Performed static code analysis using **PHPStan** to improve code quality and catch potential issues early.
