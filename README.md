# PHP and CSS Project

## Overview
This project is a simple web application built using PHP for the backend and CSS for styling. It serves as a demonstration of a basic MVC (Model-View-Controller) architecture.

## Project Structure
```
php-css-project
├── public
│   ├── index.php
│   └── css
│       └── styles.css
├── src
│   ├── controllers
│   │   └── HomeController.php
│   ├── views
│   │   └── home.php
│   └── includes
│       └── functions.php
├── tests
│   └── ExampleTest.php
├── .gitignore
└── README.md
```

## Setup Instructions
1. **Clone the repository**:
   ```
   git clone <repository-url>
   ```
2. **Navigate to the project directory**:
   ```
   cd php-css-project
   ```
3. **Start a local PHP server**:
   ```
   php -S localhost:8000 -t public
   ```
4. **Access the application**:
   Open your web browser and go to `http://localhost:8000`.

## Usage
- The entry point of the application is `public/index.php`, which routes requests to the appropriate controller.
- The home page is managed by the `HomeController` located in `src/controllers/HomeController.php`.
- The view for the home page can be found in `src/views/home.php`, and it is styled using `public/css/styles.css`.

## Testing
- Test cases are located in the `tests/ExampleTest.php` file. You can run the tests using PHPUnit.

## Contributing
Feel free to submit issues or pull requests for improvements or bug fixes. 

## License
This project is open-source and available under the MIT License.