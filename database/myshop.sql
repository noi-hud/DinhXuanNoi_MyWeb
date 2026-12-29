-- MyWeb: cơ sở dữ liệu myshop (Lab 06)
CREATE DATABASE IF NOT EXISTS myshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE myshop;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS products, users, brands, categories;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(150) UNIQUE,
    description TEXT,
    image VARCHAR(255),
    status TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(150) UNIQUE,
    description TEXT,
    image VARCHAR(255),
    status TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    brand_id INT,
    sku VARCHAR(50) UNIQUE,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(250) UNIQUE,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    sale_price DECIMAL(12,2),
    quantity INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    description TEXT,
    is_featured TINYINT NOT NULL DEFAULT 0,
    status TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (brand_id) REFERENCES brands(id)
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255),
    avatar VARCHAR(255),
    role VARCHAR(20) NOT NULL DEFAULT 'customer',
    status TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO categories (name, slug, description, status) VALUES
('Trà sữa','tra-sua','Các loại trà sữa',1),
('Trà trái cây','tra-trai-cay','Trà kết hợp trái cây tươi',1),
('Cà phê','ca-phe','Cà phê pha chế',1),
('Đá xay','da-xay','Thức uống đá xay',1),
('Topping','topping','Topping thêm cho đồ uống',1);

INSERT INTO brands (name, slug, description, status) VALUES
('Nội Tea','noi-tea','Công thức pha chế riêng của quán',1),
('Lipton','lipton','Trà Lipton',1),
('Dilmah','dilmah','Trà Dilmah',1),
('Vinamilk','vinamilk','Sữa Vinamilk',1),
('Cozy','cozy','Trà Cozy',1);

INSERT INTO products (category_id, brand_id, name, slug, sku, description, price, sale_price, quantity, is_featured, status) VALUES
(1,1,'Trà sữa trân châu đen','tra-sua-tran-chau-den','NT001','Mô tả Trà sữa trân châu đen',35000,32000,100,1,1),
(1,1,'Trà sữa matcha','tra-sua-matcha','NT002','Mô tả Trà sữa matcha',42000,NULL,80,1,1),
(1,2,'Trà sữa Thái xanh','tra-sua-thai-xanh','NT003','Mô tả Trà sữa Thái xanh',38000,NULL,70,0,1),
(1,1,'Trà sữa khoai môn','tra-sua-khoai-mon','NT004','Mô tả Trà sữa khoai môn',40000,36000,60,0,1),
(1,3,'Hồng trà sữa','hong-tra-sua','NT005','Mô tả Hồng trà sữa',32000,NULL,90,0,1),
(2,1,'Trà đào cam sả','tra-dao-cam-sa','NT006','Mô tả Trà đào cam sả',38000,35000,85,1,1),
(2,5,'Trà vải','tra-vai','NT007','Mô tả Trà vải',36000,NULL,75,0,1),
(2,1,'Trà dâu tằm','tra-dau-tam','NT008','Mô tả Trà dâu tằm',39000,NULL,60,0,1),
(2,2,'Trà chanh mật ong','tra-chanh-mat-ong','NT009','Mô tả Trà chanh mật ong',30000,NULL,95,0,1),
(3,1,'Cà phê sữa đá','ca-phe-sua-da','NT010','Mô tả Cà phê sữa đá',29000,NULL,120,1,1),
(3,4,'Bạc xỉu','bac-xiu','NT011','Mô tả Bạc xỉu',32000,29000,100,0,1),
(3,1,'Cà phê muối','ca-phe-muoi','NT012','Mô tả Cà phê muối',35000,NULL,70,0,1),
(4,1,'Matcha đá xay','matcha-da-xay','NT013','Mô tả Matcha đá xay',45000,42000,50,1,1),
(4,1,'Socola đá xay','socola-da-xay','NT014','Mô tả Socola đá xay',45000,NULL,50,0,1),
(4,4,'Cookie đá xay','cookie-da-xay','NT015','Mô tả Cookie đá xay',48000,NULL,45,0,1),
(4,1,'Xoài đá xay','xoai-da-xay','NT016','Mô tả Xoài đá xay',42000,NULL,55,0,1),
(5,1,'Trân châu đen','tran-chau-den','NT017','Mô tả Trân châu đen',8000,NULL,200,0,1),
(5,1,'Pudding trứng','pudding-trung','NT018','Mô tả Pudding trứng',10000,NULL,150,0,1),
(5,1,'Thạch dừa','thach-dua','NT019','Mô tả Thạch dừa',8000,NULL,180,0,1),
(5,4,'Kem cheese','kem-cheese','NT020','Mô tả Kem cheese',12000,10000,120,1,1);

INSERT INTO users (fullname, username, email, password_hash, phone, address, role, status) VALUES
('Quản trị viên','admin','noideptrai@myweb.local','$2y$10$rMWpnJmaKV8YgJPJP.iiU.dAheW68Mvboe661cr0HrgfA32jLdl8i','0900000001','TP. Hồ Chí Minh','admin',1),
('Nhân viên bán hàng','staff','nhanvien@myweb.local','$2y$10$cFJeuL.0F2lZdpreWGH5S.OPR/bpYfXfUwNtthcP1D7eFZTIFQWoq','0900000002','TP. Hồ Chí Minh','staff',1),
('Khách hàng mẫu','customer','customer@myweb.local','$2y$10$xOE4.zUDiGAYOZP29/ISIOQOaSEbIpWoDoZXhztt7gxxZQtcIluq6','0900000003','Hà Nội','customer',1);
