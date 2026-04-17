CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'user') DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `books` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `publisher` VARCHAR(150) NOT NULL,
  `year` YEAR NOT NULL,
  `stock` INT NOT NULL DEFAULT 1,
  `cover_image` VARCHAR(255) DEFAULT 'default.png',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `borrowings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `book_id` INT NOT NULL,
  `borrow_date` DATE NOT NULL,
  `return_date` DATE NOT NULL,
  `status` ENUM('borrowed', 'returned', 'late') DEFAULT 'borrowed',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`book_id`) REFERENCES `books`(`id`) ON DELETE CASCADE
);

-- Insert a default admin user
-- Password is 'admin123' (hashed using BCRYPT)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@library.local', '$2y$10$wEvyY2Z.LdGxzY9cRz4pMeEEXnZ46Q2sH4sF/y6C3r/u3qV3Nl3aC', 'admin');

-- Insert a default normal user
-- Password is 'user123' 
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('John Doe', 'user@library.local', '$2y$10$U.y6SDE//3gJ6e.D5P/4Yuyg4y386Xb2B3G9d9sJ79U2j7e.w./yG', 'user');

-- Insert some sample books
INSERT INTO `books` (`title`, `author`, `publisher`, `year`, `stock`, `cover_image`) VALUES
('The Pragmatic Programmer', 'David Thomas', 'Addison-Wesley', 2019, 5, 'default.png'),
('Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 3, 'default.png'),
('PHP & MySQL Novice to Ninja', 'Tom Butler', 'SitePoint', 2022, 2, 'default.png');
