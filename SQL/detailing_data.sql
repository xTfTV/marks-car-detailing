-- Drop & recreate the DB
DROP DATABASE IF EXISTS detailing_data;
CREATE DATABASE detailing_data;
USE detailing_data;

-- Recreate tables
DROP TABLE IF EXISTS inquiries;
DROP TABLE IF EXISTS users;

-- Users table
CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  -- Make the default role 'User' and only allows two options, 'user' or 'admin' when an account is created
  -- Also states that there can never be a NULL value for the role column, it will always be assigned to user automatically
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  -- Displays the date and time of when the account was created
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inquiries table
CREATE TABLE inquiries (
  inquiry_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NULL,
  message TEXT NOT NULL,
  user_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  -- Use an index for quicker lookup as opposed to searching the entire table for user_id and email
  -- Primarily used for account creation and deletion
  INDEX (email),
  INDEX (user_id),
  CONSTRAINT fk_inquiries_user -- For user deletion to make sure the account exists
    FOREIGN KEY (user_id) REFERENCES users(user_id) -- references the pk of user table
    ON DELETE SET NULL -- when we delete a user, set the inquiry table's user id to null
    ON UPDATE CASCADE -- copies the new user id to the inquiry table
);

-- Once admin account is created using the registration form, run this line in PHP to update the user role to 'admin'
-- If this is the first account you create, if you make a user account first then update the 'id' accordingly
-- The id auto increments by 1, so if your admin account is the third account created, change the id to 3


-- UPDATE users SET role='admin' WHERE user_id=1
