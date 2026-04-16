-- phpMyAdmin SQL Dump -- version 4.7.9 -- https://www.phpmyadmin.net/ -- 
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO"; 
SET AUTOCOMMIT = 0; 
START TRANSACTION; 
SET time_zone = "+00:00"; 
 
CREATE TABLE `about_us` ( 
`about_id` int(10) NOT NULL, 
`about_heading` text NOT NULL, 
`about_short_desc` text NOT NULL, 
`about_desc` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
INSERT INTO `about_us` (`about_id`, `about_heading`, `about_short_desc`, `about_desc`) VALUES 
(1, 'About Us - Our Story', '\r\nIt is a long established fact that a reader will be distracted by the readable content 
of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal 
distribution of letters,\r\n', 'Rhone was the collective vision of a small group of weekday warriors. For years, we 
were frustrated by the lack of activewear designed for men and wanted something better. With that in mind, we 
set out to design premium apparel that is made for motion and engineered to endure.\r\n\r\nAdvanced materials 
and state of the art technology are combined with heritage craftsmanship to create a new standard in activewear. 
Every product tells a story of premium performance, reminding its wearer to push themselves physically without 
having to sacrifice comfort and style.\r\n\r\nBeyond our product offering, Rhone is founded on principles of 
progress and integrity. Just as we aim to become better as a company, we invite men everywhere to raise the bar 
and join us as we move Forever Forward.'); 
 
 
CREATE TABLE `admins` ( 
`admin_id` int(10) NOT NULL, 
`admin_name` varchar(255) NOT NULL, 
`admin_email` varchar(255) NOT NULL, 
`admin_pass` varchar(255) NOT NULL, 
`admin_image` text NOT NULL, 
`admin_contact` varchar(255) NOT NULL, 
`admin_country` text NOT NULL, 
`admin_job` varchar(255) NOT NULL, 
`admin_about` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
INSERT INTO `admins` (`admin_id`, `admin_name`, `admin_email`, `admin_pass`, `admin_image`, 
`admin_contact`, `admin_country`, `admin_job`, `admin_about`) VALUES 
(2, 'Test Name', 'admin@ave.com', '123', 'admin.jpg', '077885221', 'Morocco', 'Front-End Developer', ' Contrary 
to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 
45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in 
Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going 
through the cites of the word in classical '); 
  
CREATE TABLE `bundle_product_relation` ( 
`rel_id` int(10) NOT NULL, 
`rel_title` varchar(255) NOT NULL, 
`product_id` int(10) NOT NULL, 
`bundle_id` int(10) NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
 
INSERT INTO `bundle_product_relation` (`rel_id`, `rel_title`, `product_id`, `bundle_id`) VALUES 
(8, 'jacket bundle relation -1', 4, 11), 
(9, 'jacket bundle relation -2', 5, 11), 
(10, 'jacket bundle relation -3', 6, 11); 
 
 
CREATE TABLE `cart` ( 
`p_id` int(10) NOT NULL, 
`ip_add` varchar(255) NOT NULL, 
`qty` int(10) NOT NULL, 
`p_price` varchar(255) NOT NULL, 
`size` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
 
CREATE TABLE `categories` ( 
`cat_id` int(10) NOT NULL, 
`cat_title` text NOT NULL, 
`cat_top` text NOT NULL, 
`cat_image` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
INSERT INTO `categories` (`cat_id`, `cat_title`, `cat_top`, `cat_image`) VALUES 
(2, 'Feminine', 'no', 'zinta_preity.jpg'), 
(3, 'Kids', 'no', 'image10.jpg'), 
(4, 'Others', 'yes', 'cat_image.jpg'), 
(5, 'Men', 'yes', 'image11.jpg'); 
 
 
CREATE TABLE `contact_us` ( 
`contact_id` int(10) NOT NULL, 
`contact_email` text NOT NULL, 
`contact_heading` text NOT NULL, 
`contact_desc` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 -- 
 -- 
 
INSERT INTO `contact_us` (`contact_id`, `contact_email`, `contact_heading`, `contact_desc`) VALUES 
(1, 'sad.ahmed22224@gmail.com', 'Contact To Us', 'If you have any questions, please feel free to contact us, 
our customer service center is working for you 24/7.'); 
 
INSERT INTO `contact_us` (`contact_id`, `contact_email`, `contact_heading`, `contact_desc`) VALUES 
(1, 'sad.ahmed22224@gmail.com', 'Contact To Us', 'If you have any questions, please feel free to contact us, our 
customer service center is working for you 24/7.'); 
 
 
CREATE TABLE `coupons` ( 
`coupon_id` int(10) NOT NULL, 
`product_id` int(10) NOT NULL, 
`coupon_title` varchar(255) NOT NULL, 
`coupon_price` varchar(255) NOT NULL, 
`coupon_code` varchar(255) NOT NULL, 
`coupon_limit` int(100) NOT NULL, 
`coupon_used` int(100) NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
 
INSERT INTO `coupons` (`coupon_id`, `product_id`, `coupon_title`, `coupon_price`, `coupon_code`, `coupon_limit`, 
`coupon_used`) VALUES 
(3, 9, 'Remind T-shirt', '40', '333444', 5, 1); 
 
 
CREATE TABLE `customers` ( 
`customer_id` int(10) NOT NULL, 
`customer_name` varchar(255) NOT NULL, 
`customer_email` varchar(255) NOT NULL, 
`customer_pass` varchar(255) NOT NULL, 
`customer_country` text NOT NULL, 
`customer_city` text NOT NULL, 
`customer_contact` varchar(255) NOT NULL, 
`customer_address` text NOT NULL, 
`customer_image` text NOT NULL, 
`customer_ip` varchar(255) NOT NULL, 
`customer_confirm_code` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
 
INSERT INTO `customers` (`customer_id`, `customer_name`, `customer_email`, `customer_pass`, 
`customer_country`, `customer_city`, `customer_contact`, `customer_address`, `customer_image`, `customer_ip`, 
`customer_confirm_code`) VALUES 
(2, 'user', 'user@ave.com', '123', 'United State', 'New York', '0092334566931', 'new york', 'user.jpg', '::1', ''); 
 
 
CREATE TABLE `customer_orders` ( 
`order_id` int(10) NOT NULL, 
`customer_id` int(10) NOT NULL, 
`due_amount` int(100) NOT NULL, 
`invoice_no` int(100) NOT NULL, 
`qty` int(10) NOT NULL, 
`size` text NOT NULL, 
`order_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE 
CURRENT_TIMESTAMP, 
`order_status` text NOT NULL 
 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
 
INSERT INTO `customer_orders` (`order_id`, `customer_id`, `due_amount`, `invoice_no`, `qty`, `size`, 
`order_date`, `order_status`) VALUES 
(16, 2, 207, 1715523401, 3, 'Small', '2017-02-20 08:21:42', 'pending'), 
(17, 2, 100, 1715523401, 2, 'Large', '2017-02-20 08:21:42', 'pending'), 
(18, 2, 300, 1715523401, 1, 'Medium', '2017-02-20 08:21:42', 'pending'), 
(19, 2, 150, 1068059025, 1, 'Medium', '2017-02-20 08:26:47', 'pending'), 
(20, 2, 288, 909940689, 3, 'Large', '2017-02-27 11:06:32', 'complete'), 
(21, 2, 400, 909940689, 2, 'Meduim', '2017-02-27 11:06:37', 'complete'); 
 
 
CREATE TABLE `enquiry_types` ( 
`enquiry_id` int(10) NOT NULL, 
`enquiry_title` varchar(255) NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
 
INSERT INTO `enquiry_types` (`enquiry_id`, `enquiry_title`) VALUES 
(1, 'Order and Delivery Support'), 
(2, 'Technical Support'), 
(3, 'Price Concern'); 
 
 
CREATE TABLE `manufacturers` ( 
`manufacturer_id` int(10) NOT NULL, 
`manufacturer_title` text NOT NULL, 
`manufacturer_top` text NOT NULL, 
`manufacturer_image` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
INSERT INTO `manufacturers` (`manufacturer_id`, `manufacturer_title`, `manufacturer_top`, 
`manufacturer_image`) VALUES 
(2, 'Adidas', 'no', 'image2.jpg'), 
(3, 'Nike', 'no', 'image3.jpg'), 
(4, 'Philip Plein', 'no', 'manufacturer.jpg'), 
(5, 'Lacost', 'no', 'image6.jpg'), 
(6, 'Gucci', 'yes', 'akshay-kumar.jpg'); 
 
 
CREATE TABLE `payments` ( 
`payment_id` int(10) NOT NULL, 
`invoice_no` int(10) NOT NULL, 
`amount` int(10) NOT NULL, 
`payment_mode` text NOT NULL, 
`ref_no` int(10) NOT NULL, 
`code` int(10) NOT NULL, 
`payment_date` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
 
INSERT INTO `payments` (`payment_id`, `invoice_no`, `amount`, `payment_mode`, `ref_no`, `code`, 
`payment_date`) VALUES 
(2, 1607603019, 447, 'UBL/Omni Paisa', 5678, 33, '11/1/2016'), 
 
CREATE TABLE `pending_orders` ( 
`order_id` int(10) NOT NULL, 
`customer_id` int(10) NOT NULL, 
`invoice_no` int(10) NOT NULL, 
`product_id` text NOT NULL, 
`qty` int(10) NOT NULL, 
`size` text NOT NULL, 
`order_status` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; -- 
 -- 
INSERT INTO `pending_orders` (`order_id`, `customer_id`, `invoice_no`, `product_id`, `qty`, `size`, 
`order_status`) VALUES 
(16, 2, 1715523401, '2', 3, 'Small', 'pending'), 
(17, 2, 1715523401, '9', 2, 'Large', 'pending'), 
(18, 2, 1715523401, '11', 1, 'Medium', 'pending'), 
(19, 2, 1068059025, '7', 1, 'Medium', 'pending'), 
(20, 2, 909940689, '6', 3, 'Large', 'complete'), 
(21, 2, 909940689, '11', 2, 'Meduim', 'complete'); 
 
 
CREATE TABLE `products` ( 
`product_id` int(10) NOT NULL, 
`p_cat_id` int(10) NOT NULL, 
`cat_id` int(10) NOT NULL, 
`manufacturer_id` int(10) NOT NULL, 
`date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE 
CURRENT_TIMESTAMP, 
`product_title` text NOT NULL, 
`product_url` text NOT NULL, 
`product_img1` text NOT NULL, 
`product_img2` text NOT NULL, 
`product_img3` text NOT NULL, 
`product_price` int(10) NOT NULL, 
`product_psp_price` int(100) NOT NULL, 
`product_desc` text NOT NULL, 
`product_features` text NOT NULL, 
`product_video` text NOT NULL, 
`product_keywords` text NOT NULL, 
`product_label` text NOT NULL, 
`status` varchar(255) NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
INSERT INTO `products` (`product_id`, `p_cat_id`, `cat_id`, `manufacturer_id`, `date`, 
 
`product_title`, `product_url`, `product_img1`, `product_img2`, `product_img3`, 
 
`product_price`, `product_psp_price`, `product_desc`, `product_features`, 
 
`product_video`, `product_keywords`, `product_label`, `status`) VALUES 
( 
 
CREATE TABLE `product_categories` ( 
`p_cat_id` int(10) NOT NULL, 
`p_cat_title` text NOT NULL, 
`p_cat_top` text NOT NULL, 
`p_cat_image` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 -- 
 -- 
 
INSERT INTO `product_categories` (`p_cat_id`, `p_cat_title`, `p_cat_top`, `p_cat_image`) VALUES 
(4, 'Coats', 'no', 'image3.jpg'), 
(5, 'T-Shirts', 'no', 'image2.jpg'), 
(6, 'Sweater', 'no', 'sweater.jpg'), 
(7, 'jackets', 'yes', 'jacket.jpg'); 
 
 
 -- 
 -- 
 
CREATE TABLE `store` ( 
`store_id` int(10) NOT NULL, 
`store_title` varchar(255) NOT NULL, 
`store_image` varchar(255) NOT NULL, 
`store_desc` text NOT NULL, 
`store_button` varchar(255) NOT NULL, 
`store_url` varchar(255) NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 -- 
 -- 
 
INSERT INTO `store` (`store_id`, `store_title`, `store_image`, `store_desc`, `store_button`, `store_url`) 
VALUES 
(4, 'London Store', 'store (3).jpg', '<p style=\"text-align: center;\"><strong>180-182 RECENTS STREET, 
LONDON, W1B 5BT</strong></p>\r\n<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut libero 
erat, aliquet eget mauris ut, dictum sagittis libero. Nam at dui dapibus, semper dolor ac, malesuada mi. Duis 
quis lobortis arcu. Vivamus sed sodales orci, non varius dolor.</p>', 'View Map', 
'http://www.thedailylux.com/ecommerce'), 
.</p>', 'View Map', 'http://www.thedailylux.com/ecommerce'), 
 
 
 
CREATE TABLE `terms` ( 
`term_id` int(10) NOT NULL, 
`term_title` varchar(100) NOT NULL, 
`term_link` varchar(100) NOT NULL, 
`term_desc` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
INSERT INTO `terms` (`term_id`, `term_title`, `term_link`, `term_desc`) VALUES 
(1, 'Rules And Regulations', 'rules', '<p>Contrary to popular belief, Lorem Ipsum is not simply random text. It 
has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard 
McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure 
Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical 
literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de 
Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a 
treatise on the theory of ethics, very popular during the Renaissance.&nbsp;</p>'), 
(2, 'Refund Policy', 'link2', 'It is a long established fact that a reader will be distracted by the readable content of 
a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal 
distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. 
Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and 
a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various versions have evolved 
over the years, sometimes by accident, sometimes on purpose (injected humour and the like).Why do we use 
it?It is a long established fact that a reader will be distracted by the readable content of a page when looking at 
its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed 
to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages 
and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will 
uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by 
accident, sometimes on'), 
(3, 'Pricing and Promotions Policy', 'link3', 'It is a long established fact that a reader will be distracted by the 
readable content of a page when looking at its layout. 
 
CREATE TABLE `wishlist` ( 
`wishlist_id` int(10) NOT NULL, 
`customer_id` int(10) NOT NULL, 
`product_id` int(10) NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
 
INSERT INTO `wishlist` (`wishlist_id`, `customer_id`, `product_id`) VALUES 
(2, 2, 8); 
 -- 
 
ALTER TABLE `about_us` 
ADD PRIMARY KEY (`about_id`); 
 
ALTER TABLE `admins` 
ADD PRIMARY KEY (`admin_id`); 
 
ALTER TABLE `bundle_product_relation` 
ADD PRIMARY KEY (`rel_id`); 
 
ALTER TABLE `cart` 
ADD PRIMARY KEY (`p_id`); 
 
ALTER TABLE `categories` 
ADD PRIMARY KEY (`cat_id`); 
 
ALTER TABLE `contact_us` 
ADD PRIMARY KEY (`contact_id`); 
   
INSERT INTO `customer_orders` (`order_id`, `customer_id`, `due_amount`, `invoice_no`, `qty`, 
`size`, `order_date`, `order_status`) VALUES 
(16, 2, 207, 1715523401, 3, 'Small', '2017-02-20 08:21:42', 'pending'), 
(17, 2, 100, 1715523401, 2, 'Large', '2017-02-20 08:21:42', 'pending'), 
(18, 2, 300, 1715523401, 1, 'Medium', '2017-02-20 08:21:42', 'pending'), 
(19, 2, 150, 1068059025, 1, 'Medium', '2017-02-20 08:26:47', 'pending'), 
(20, 2, 288, 909940689, 3, 'Large', '2017-02-27 11:06:32', 'complete'), 
(21, 2, 400, 909940689, 2, 'Meduim', '2017-02-27 11:06:37', 'complete'); 
 
CREATE TABLE `enquiry_types` ( 
`enquiry_id` int(10) NOT NULL, 
`enquiry_title` varchar(255) NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
INSERT INTO `enquiry_types` (`enquiry_id`, `enquiry_title`) VALUES 
(1, 'Order and Delivery Support'), 
(2, 'Technical Support'), 
(3, 'Price Concern'); 
 
CREATE TABLE `manufacturers` ( 
`manufacturer_id` int(10) NOT NULL, 
`manufacturer_title` text NOT NULL, 
`manufacturer_top` text NOT NULL, 
`manufacturer_image` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
INSERT INTO `manufacturers` (`manufacturer_id`, `manufacturer_title`, `manufacturer_top`, 
`manufacturer_image`) VALUES 
(2, 'Adidas', 'no', 'image2.jpg'), 
(3, 'Nike', 'no', 'image3.jpg'), 
(4, 'Philip Plein', 'no', 'manufacturer.jpg'), 
(5, 'Lacost', 'no', 'image6.jpg'), 
(6, 'Gucci', 'yes', 'akshay-kumar.jpg'); 
 
CREATE TABLE `payments` ( 
`payment_id` int(10) NOT NULL, 
`invoice_no` int(10) NOT NULL, 
`amount` int(10) NOT NULL, 
`payment_mode` text NOT NULL, 
`ref_no` int(10) NOT NULL, 
`code` int(10) NOT NULL, 
`payment_date` text NOT NULL 
) ENGINE=InnoDB DEFAULT CHARSET=latin1; 
 
INSERT INTO `payments` (`payment_id`, `invoice_no`, `amount`, `payment_mode`, `ref_no`, 
`code`, `payment_date`) VALUES 
(2, 1607603019, 447, 'UBL/Omni Paisa', 5678, 33, '11/1/2016'), 
(3, 314788500, 345, 'UBL/Omni Paisa', 443, 865, '11/1/2016'); 
   -- -- AUTO_INCREMENT for table `coupons` -- 
ALTER TABLE `coupons` 
MODIFY `coupon_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4; 
 -- -- AUTO_INCREMENT for table `customers` -- 
ALTER TABLE `customers` 
MODIFY `customer_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3; 
 -- -- AUTO_INCREMENT for table `customer_orders` -- 
ALTER TABLE `customer_orders` 
MODIFY `order_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22; 
 -- -- AUTO_INCREMENT for table `enquiry_types` -- 
ALTER TABLE `enquiry_types` 
MODIFY `enquiry_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4; 
 -- -- AUTO_INCREMENT for table `manufacturers` -- 
ALTER TABLE `manufacturers` 
MODIFY `manufacturer_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7; 
 -- -- AUTO_INCREMENT for table `payments` -- 
ALTER TABLE `payments` 
MODIFY `payment_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4; 
 -- -- AUTO_INCREMENT for table `pending_orders` -- 
ALTER TABLE `pending_orders` 
MODIFY `order_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22; 
 -- -- AUTO_INCREMENT for table `products` -- 
ALTER TABLE `products` 
MODIFY `product_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12; 
 -- -- AUTO_INCREMENT for table `product_categories` -- 
ALTER TABLE `product_categories` 
MODIFY `p_cat_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8; 
 -- -- AUTO_INCREMENT for table `store`  
 