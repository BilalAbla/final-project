-- quick dump for blog_api (hand written)
CREATE DATABASE IF NOT EXISTS blog_api;
USE blog_api;

-- USERS
CREATE TABLE `users` (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL
);

-- POSTS
CREATE TABLE posts (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(255) NOT NULL,
 content TEXT NOT NULL,
 user_id INT NOT NULL,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- COMMENTS
CREATE TABLE comments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 content TEXT NOT NULL,
 post_id INT NOT NULL,
 user_id INT NOT NULL,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- sample users
INSERT INTO users (name, email) VALUES
('Layla Hassan','layla.h@example.com'),
('Omar Khaled','omar.k@example.com'),
('Nadia Ali','nadia@example.org'),
('Yousef Ahmad','yousef@mailservice.com'),
('Sara Nassar','sara.nassar@example.net');

-- sample posts
INSERT INTO posts (title, content, user_id, created_at) VALUES
('A short note about summer','Trying out ideas for summer collection. Notes: fabrics, colors, and modest cuts.',1,'2025-06-20 10:15:00'),
('Thoughts on modest fashion','Longer post text here. I wrote some thoughts about designing clothes that respect faith and style.',3,'2025-06-25 14:00:00'),
('How we test products','Testing procedure: wash, dry, and check stitching. Also customer feedback.',2,'2025-07-01 09:30:00'),
('Launch day','Big day! Launching the mini-collection. Details to follow.',1,'2025-07-15 18:00:00'),
('Behind the scenes','We visited the atelier and met the seamstresses. Lovely craftsmanship.',4,'2025-07-20 11:00:00'),
('Summer sale announcement','Summer pieces discounted, limited sizes available.',5,'2025-07-28 08:00:00'),
('Final thoughts','Wrapping up the season with gratitude.',3,'2025-07-30 21:45:00');

-- sample comments
INSERT INTO comments (content, post_id, user_id, created_at) VALUES
('Love this idea!',1,2,'2025-06-21 12:00:00'),
('Can you share measurements?',1,4,'2025-06-22 09:45:00'),
('Very helpful, thanks',2,5,'2025-06-26 10:10:00'),
('Congrats on the launch',4,3,'2025-07-15 19:01:00'),
('When is restock?',6,2,'2025-07-29 12:40:00'),
('Amazing craftsmanship',5,1,'2025-07-21 13:22:00'),
('Nice read',3,4,'2025-07-02 11:11:00'),
('Good luck',7,5,'2025-07-31 08:00:00');