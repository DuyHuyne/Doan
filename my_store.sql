-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 28, 2025 lúc 07:20 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `my_store`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address_detail` varchar(255) NOT NULL,
  `ward` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `price` decimal(12,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `phone`, `email`, `address_detail`, `ward`, `city`, `product_id`, `product_name`, `quantity`, `price`, `order_date`) VALUES
(2, 'Thạch Đức Huy', '0384002506', 'Thachduchuytv@gmail.com', 'trà cú', 'hòa thuạn', 'Trà Vinh', 1, 'Ốp lưng điện thoại', 1, 250000.00, '2025-12-23 11:22:24');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `product_name`, `price`, `stock`, `is_active`, `description`, `category`, `image`, `created_at`) VALUES
(1, 'Ốp lưng điện thoại', 250000.00, 10, 1, 'Chống sốc, bảo vệ toàn diện. \r\n     Chống va đập và trầy xước. \r\n     Vật liệu chống ố, bền theo thời gian. \r\n     Thiết kế ôm sát nhiều loại điện thoại.', 'Chuột', 'anhoplungip (1).png', '2025-12-23 06:40:43'),
(2, 'Giá đỡ livestream', 450000.00, 10, 1, 'Kẹp chắc, điều chỉnh góc linh hoạt, phù hợp cho điện thoại và ring light.\r\n     Thương hiệu H&M.\r\n     Kết nối USB Type-C, dây rời.\r\n     Số phím 87 phím (TKL).\r\n     Chất liệu nhựa ABS cao cấp.\r\n     Đèn nền RGB nhiều chế độ.\r\n     Bảo hành 12 tháng.', 'Bàn phím', 'giadodt (1).png', '2025-12-23 06:44:37'),
(3, 'Dán cường lực điện thoại', 120000.00, 10, 1, 'Bảo vệ màn hình, chống trầy xước và va đập.\r\n     Chất liệu nhựa ABS cao cấp.\r\n     Thiết kế nhẹ, bám tay.\r\n     Hỗ trợ nhiều thiết bị và mục đích sử dụng.\r\n     Bảo hành 12 tháng, 1 đổi 1 trong 7 ngày đầu.', 'Tai nghe', 'anhcuongluc.png', '2025-12-23 06:44:37'),
(4, 'Tai nghe Bluetooth', 950000.00, 10, 1, 'Kết nối ổn định, pin lâu, mic tích hợp.\r\n     Thiết kế ôm sát tai, giảm tiếng ồn.\r\n     Âm thanh sống động, bass mạnh.\r\n     Có thể gập gọn, dễ mang theo.\r\n     Tương thích điện thoại, laptop, PC, máy tính bảng.\r\n     Bảo hành chính hãng 12 tháng.', 'Tai nghe', 'anhtainghe (1).png', '2025-12-23 06:44:37'),
(5, 'Bộ sạc điện thoại', 300000.00, 10, 1, 'Hỗ trợ sạc nhanh, cổng USB-C và USB-A, bảo vệ chống quá nhiệt và ngắn mạch.\r\n     Kết nối Bluetooth 5.0, pin 8-10 giờ, công suất 5W.\r\n     Chống nước IPX5, hỗ trợ đàm thoại rảnh tay.\r\n     Tương thích điện thoại, laptop, máy tính bảng.\r\n     Bảo hành chính hãng 12 tháng.', 'Loa', 'bosac.png', '2025-12-23 06:47:44'),
(6, 'Cáp sạc nhanh', 200000.00, 10, 1, 'USB-C, hỗ trợ sạc nhanh Power Delivery 60W.\r\n     Chiều dài: 1m. Đầu nối: USB-C to USB-C.\r\n     Chất liệu: Nylon bện chống đứt gãy.\r\n     Tương thích: iPhone 15 series, Macbook, iPad, Samsung, Oppo...\r\n     Bảo hành: 12 tháng 1 đổi 1.', NULL, 'anhsanpham6.png', '2025-12-23 06:47:44'),
(7, 'Sạc dự phòng', 850000.00, 10, 1, 'Dung lượng: 10.000mAh, hỗ trợ sạc nhanh 18W (PD & QC 3.0).\r\n     2 cổng USB, 1 cổng Type-C.\r\n     Kích thước nhỏ gọn, chất liệu nhựa ABS chống cháy.\r\n     Tương thích nhiều thiết bị: điện thoại, máy tính bảng, tai nghe.\r\n     Bảo hành 12 tháng chính hãng.', NULL, 'anhsanpham7.png', '2025-12-23 06:47:44'),
(8, 'Giá đỡ điện thoại', 150000.00, 10, 1, 'Giá đỡ điều chỉnh góc, chắc chắn và tiện dụng.\r\n     Chất liệu: Nhựa ABS cao cấp, bền bỉ.\r\n     Có thể gập gọn, thiết kế chống trượt bảo vệ điện thoại.\r\n     Phù hợp cho học tập, làm việc, xem phim, gọi video.', NULL, 'anhsanpham8.png', '2025-12-23 06:47:44'),
(9, 'Bút thông minh cho điện thoại', 220000.00, 9, 1, 'Tương tác chính xác, hỗ trợ viết và vẽ trên màn hình cảm ứng.\r\n     Độ phân giải: Full HD 1080p, ống kính góc rộng 90 độ.\r\n     Mic kép tích hợp lọc tiếng ồn, kết nối USB 2.0.\r\n     Tương thích Windows, MacOS, Linux.\r\n     Phù hợp cho học sinh, sinh viên và văn phòng.', NULL, 'butthongminh (1).png', '2025-12-23 06:47:44'),
(10, 'Túi chống nước cho điện thoại', 180000.00, 5, 1, 'Chống nước IPX8, dây đeo tiện lợi, phù hợp nhiều kích thước.\r\n     Hỗ trợ chuẩn USB 3.0, tốc độ đọc/ghi nhanh.\r\n     Thiết kế nhỏ gọn, chống sốc, bảo vệ dữ liệu an toàn.\r\n     Vỏ ngoài kim loại sang trọng, chống trầy xước.\r\n     Bảo hành 12 tháng chính hãng.', NULL, 'tuichongnuoc (1).png', '2025-12-23 06:47:44'),
(11, 'Adapter chuyển đổi cho điện thoại', 200000.00, 3, 1, 'Chuyển đổi nhiều chuẩn (USB-C, Lightning, Micro-USB).\r\n     Hỗ trợ sạc và truyền dữ liệu ổn định.\r\n     Thiết kế nhỏ gọn, dễ dàng mang theo sử dụng hàng ngày.', NULL, 'bochuyendoidt (1).png', '2025-12-23 06:47:44'),
(12, 'Thẻ nhớ 64GB', 350000.00, 10, 1, 'Chuẩn Class 10, tốc độ cao.\r\n     Phù hợp lưu trữ dữ liệu, hình ảnh, video cho điện thoại và máy ảnh.', NULL, 'thenhodt (1).png', '2025-12-23 06:47:44');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$XbFAFmhCeLJ4HmViTVlhEeeg9C4un0VNVan3vCRHVkQkgFAsR25lu', 'admin', '2025-12-28 05:24:30');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
