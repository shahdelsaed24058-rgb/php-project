-- Learnify database
-- Project: Student Learning Hub (PHP + MySQL + Bootstrap)
-- Import this file in phpMyAdmin: choose Import, select this file, then click Go.

CREATE DATABASE IF NOT EXISTS `learnify_db`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE `learnify_db`;


-- Table 1: categories

DROP TABLE IF EXISTS `comments`;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `categories`;

CREATE TABLE `categories` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Table 2: posts

CREATE TABLE `posts` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `content` TEXT NOT NULL,
    `category_id` INT NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('Published','Draft') NOT NULL DEFAULT 'Published',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `category_id` (`category_id`),
    CONSTRAINT `posts_category_fk` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Sample categories

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'HTML & CSS'),
(2, 'JavaScript'),
(3, 'PHP & MySQL');


-- Sample posts

INSERT INTO `posts` (`id`, `title`, `content`, `category_id`, `image`, `status`, `created_at`) VALUES
(1, 'What is HTML?',
'HTML stands for HyperText Markup Language. It is the language we use to write the structure of a web page. Think of it as the skeleton: the text, the images and the links are all placed with HTML tags.

A page is built from elements. A heading goes inside h1, a paragraph inside p, and a link inside a. Elements can be nested inside other elements, and the browser reads them from top to bottom.

The browser does not show the tags on the screen. It uses them to know what each part of the page is, then it draws the page.

The best way to learn HTML is to write a small page and keep changing one tag at a time. After a few tries the tags become easy to remember.',
1, 'html1.jpg', 'Published', '2026-11-18 10:30:00'),

(2, 'CSS Basics: Colors, Fonts and Spacing',
'CSS stands for Cascading Style Sheets. HTML gives the page its structure, and CSS decides how that structure looks: the colors, the font, the spaces between the elements and the position of everything.

We write CSS in a separate file and connect it to the page with a link tag in the head. Each rule has a selector and a group of properties. The selector chooses the element, and the properties say how it should look.

A rule for the body can set the background color and the font family. A rule for a class can set the padding, the border and the border radius of a card.

It is better to use classes instead of writing the style inside the tag. A class can be used many times, and when we change it, every element that uses it changes with it.',
1, 'css1.jpg', 'Published', '2026-11-19 09:15:00'),

(3, 'Getting Started with Bootstrap',
'Bootstrap is a CSS framework. It gives us ready classes for the layout, the buttons, the forms, the tables and the navigation bar, so we do not have to write all the CSS by hand.

We add it to the page with a link tag from the CDN, then we use its classes in the HTML. The container class keeps the content in the middle of the page, the row class makes a horizontal line, and the col class divides that line into columns.

The grid has twelve columns. col-md-4 means the element takes four columns, so three of them fit in one row. On a small screen the columns go under each other, and that is how the page becomes responsive.

Bootstrap also has ready components like cards, alerts and modals. Using them saves time and keeps the design consistent.',
1, 'bootstrap1.jpg', 'Published', '2026-11-20 14:00:00'),

(4, 'JavaScript: Variables and Functions',
'JavaScript is the language that makes the page interactive. HTML and CSS make the page look good, but JavaScript lets the page react when the user clicks, types or scrolls.

We can write JavaScript inside a script tag at the end of the body, or in a separate file. Variables store values. let is used for a value that can change, and const for a value that stays the same.

Functions are blocks of code that we write once and call when we need them. A function can take parameters, do something with them, and return a result.

The most common use in a small project is reading a value from an input, checking it, and showing a message to the user. That alone makes the page feel alive.',
2, 'js1.jpg', 'Published', '2026-11-21 11:45:00'),

(5, 'Connecting PHP to MySQL with PDO',
'PHP runs on the server. When the browser asks for a page, the server runs the PHP code, and the code sends back the HTML. That is why we can read data from the database and put it inside the page before the user sees it.

PDO is the way we connect PHP to MySQL. We create a new PDO object with the host, the database name, the username and the password. If the connection fails, PDO throws an exception, so we put the connection inside a try and catch block.

To read data we write a query, send it with query() or prepare(), then fetch the rows one by one inside a while loop. Every row is an array, and we print the columns we need.

When the query contains a value from the user, we use a prepared statement with a question mark and pass the value in execute(). This protects the query from SQL injection.',
3, 'php1.jpg', 'Published', '2026-11-22 16:20:00'),

(6, 'Git Basics for Beginners',
'Git saves the history of your project. Every time you reach a good point, you make a commit, and you can always go back to it later.

The three commands you need first are git add, git commit and git push. Add chooses the files, commit saves them with a short message, and push sends them to GitHub.

This lesson is still being written.',
3, 'git1.jpg', 'Draft', '2026-11-23 12:00:00');

-- Table 3: comments

CREATE TABLE `comments` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `post_id` INT NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `comment` TEXT NOT NULL,
    `status` ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `post_id` (`post_id`),
    CONSTRAINT `comments_post_fk` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Sample comments

INSERT INTO `comments` (`post_id`, `name`, `email`, `comment`, `status`, `created_at`) VALUES
(1, 'Mariam', 'mariam@example.com', 'This made HTML much easier to understand. Thank you!', 'Approved', '2026-11-24 18:20:00'),
(3, 'Omar', 'omar@example.com', 'The part about the twelve columns was the most useful for me.', 'Approved', '2026-11-25 12:05:00'),
(5, 'Nour', 'nour@example.com', 'Can you explain the question mark in the query a bit more?', 'Pending', '2026-11-26 20:40:00');
