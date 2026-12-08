CREATE DATABASE sahara_ebook;
USE sahara_ebook;

-- user_data
CREATE TABLE user_data (
    u_name VARCHAR(50) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(100) NOT NULL,
    sex VARCHAR(1)
);

-- ebook
CREATE TABLE ebook (
    isbn VARCHAR(15) PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    price_usd DECIMAL(10,2),
    free_a_book BOOLEAN,
    release_date VARCHAR(10) NOT NULL,
    pages INT
);

-- audio_book
CREATE TABLE audio_book (
    a_id INT PRIMARY KEY,
    narrator VARCHAR(100) NOT NULL,
    price_usd DECIMAL(10,2),
    time_min INT,
    isbn VARCHAR(15) NOT NULL,
    FOREIGN KEY (isbn) REFERENCES ebook(isbn)
);

-- ebook_files
CREATE TABLE ebook_files (
    e_file VARCHAR(300) PRIMARY KEY,
    language VARCHAR(50) NOT NULL,
    isbn VARCHAR(15) NOT NULL,
    FOREIGN KEY (isbn) REFERENCES ebook(isbn)
);

-- audio_book_files
CREATE TABLE audio_book_files (
    a_file VARCHAR(300) PRIMARY KEY,
    language VARCHAR(50) NOT NULL,
    a_id INT NOT NULL,
    FOREIGN KEY (a_id) REFERENCES audio_book(a_id)
);

-- access_control
CREATE TABLE access_control (
    auth_id INT PRIMARY KEY,
    u_name VARCHAR(50) NOT NULL,
    password VARCHAR(300) NOT NULL,
    description VARCHAR(50) NOT NULL,
    FOREIGN KEY (u_name) REFERENCES user_data(u_name)
);

-- site_languages
CREATE TABLE site_languages (
    l_id INT PRIMARY KEY,
    u_name VARCHAR(50) NOT NULL,
    site_language VARCHAR(50) NOT NULL,
    l_file VARCHAR(300) NOT NULL,
    FOREIGN KEY (u_name) REFERENCES user_data(u_name)
);

-- owned_ebook
CREATE TABLE owned_ebook (
    u_name VARCHAR(50) NOT NULL,
    e_file VARCHAR(300) NOT NULL,
    date VARCHAR(10) NOT NULL,
    PRIMARY KEY (u_name, e_file),
    FOREIGN KEY (u_name) REFERENCES user_data(u_name),
    FOREIGN KEY (e_file) REFERENCES ebook_files(e_file)
);

-- owned_audio_book
CREATE TABLE owned_audio_book (
    u_name VARCHAR(50) NOT NULL,
    a_file VARCHAR(300) NOT NULL,
    date VARCHAR(10) NOT NULL,
    PRIMARY KEY (u_name, a_file),
    FOREIGN KEY (u_name) REFERENCES user_data(u_name),
    FOREIGN KEY (a_file) REFERENCES audio_book_files(a_file)
);

-- reviews
CREATE TABLE reviews (
    r_id INT PRIMARY KEY,
    u_name VARCHAR(50) NOT NULL,
    isbn VARCHAR(15) NOT NULL,
    e_book BOOLEAN,
    a_book BOOLEAN,
    rating INT NOT NULL,
    comments TEXT,
    FOREIGN KEY (u_name) REFERENCES user_data(u_name),
    FOREIGN KEY (isbn) REFERENCES ebook(isbn)
);

-- free_trial_a_files
CREATE TABLE free_trial_a_files (
    fta_file VARCHAR(300) PRIMARY KEY,
    isbn VARCHAR(15) NOT NULL,
    language VARCHAR(50) NOT NULL,
    FOREIGN KEY (isbn) REFERENCES ebook(isbn)
);

-- free_trial_e_files
CREATE TABLE free_trial_e_files (
    fte_file VARCHAR(300) PRIMARY KEY,
    isbn VARCHAR(15) NOT NULL,
    language VARCHAR(50) NOT NULL,
    FOREIGN KEY (isbn) REFERENCES ebook(isbn)
);

-- distribution
CREATE TABLE distribution (
    d_id INT PRIMARY KEY,
    isbn VARCHAR(15) NOT NULL,
    location VARCHAR(300) NOT NULL,
    charity VARCHAR(150),
    amount INT NOT NULL,
    FOREIGN KEY (isbn) REFERENCES ebook(isbn)
);