

DROP DATABASE IF EXISTS lms;
CREATE DATABASE lms;

--tables:
CREATE TABLE `Book` (
    `BookId` INT(20) AUTO_INCREMENT,
    `ISBN` VARCHAR(13),
    `Title` VARCHAR(100),
    `Publisher` VARCHAR(100),
    `PublicationYear` Date,
    `Edition` VARCHAR(100),
    `Copies` INT(100),
    `Availability` VARCHAR(100),
    `ConditionOfBook` VARCHAR(100),
    `Location` VARCHAR(100),
    `Description` VARCHAR(600),
    `Type` VARCHAR(50),
    `DateAdded` Date,
    `CallNumber` varchar(20) NOT NULL,
    PRIMARY KEY (`BookId`)
);

CREATE TABLE `author` (
    `AuthorId` INT(20) AUTO_INCREMENT,
    `BookId` INT(20),
    `FirstName` VARCHAR(50),
    `LastName` VARCHAR(50),
    PRIMARY KEY (`AuthorId`),
    CONSTRAINT `fk_author_book` FOREIGN KEY (`BookId`) REFERENCES `book` (`BookId`)
);

CREATE TABLE `category` (
    `BookId` INT(20) NOT NULL,
    `CategoryName` VARCHAR(50) NOT NULL,
    PRIMARY KEY (`BookId`,`CategoryName`),
    CONSTRAINT `fk_category_book` FOREIGN KEY (`BookId`) REFERENCES `book` (`BookId`)
);

CREATE TABLE `genre` (
    `BookId` INT(20) NOT NULL,
    `GenreName` VARCHAR(50) NOT NULL,
    PRIMARY KEY (`BookId`,`GenreName`),
    CONSTRAINT `fk_genre_book` FOREIGN KEY (`BookId`) REFERENCES `book` (`BookId`)
);

CREATE TABLE `Librarian` (
    `LibrarianId` INT(20) AUTO_INCREMENT,
    `FirstName` VARCHAR(50),
    `LastName` VARCHAR(50),
    `UserName` VARCHAR(50),
    `Password` VARCHAR(50),
    `Contact` VARCHAR(50),
    `Email` VARCHAR(50),
    PRIMARY KEY (`LibrarianId`)
);

CREATE TABLE `Patron` (
    `PatronId` INT(20) AUTO_INCREMENT,
    `FirstName` VARCHAR(50),
    `LastName` VARCHAR(50),
    `UserName` VARCHAR(50),
    `Password` VARCHAR(50),
    `Email` VARCHAR(50),
    `DateAdded` DATE,
    PRIMARY KEY (`PatronId`)
);

CREATE TABLE `hold` (
    `HoldId` INT(20) AUTO_INCREMENT,
    `BookId` INT(20),
    `PatronId` INT(20),
    `HoldDate` DATE,
    PRIMARY KEY (`HoldId`),
    CONSTRAINT `fk_hold_book` FOREIGN KEY (`BookId`) REFERENCES `book` (`BookId`),
    CONSTRAINT `fk_hold_patron` FOREIGN KEY (`PatronId`) REFERENCES `patron` (`PatronId`)
);

CREATE TABLE `checkin` (
    `CheckInId` INT(20) AUTO_INCREMENT,
    `BookId` INT(20),
    `PatronId` INT(20),
    `CheckInDate` DATE,
    `LibrarianId` INT(20),
    `ConditionOfBook` VARCHAR(50),   
    `LateFee` Int(200),
    PRIMARY KEY (`CheckInId`),
    CONSTRAINT `fk_checkin_book` FOREIGN KEY (`BookId`) REFERENCES `book` (`BookId`),
    CONSTRAINT `fk_checkin_patron` FOREIGN KEY (`PatronId`) REFERENCES `patron` (`PatronId`),
    CONSTRAINT `fk_checkin_librarian` FOREIGN KEY (`LibrarianId`) REFERENCES `librarian` (`LibrarianId`)
);
CREATE TABLE `checkout` (
    `CheckOutId` INT(20) AUTO_INCREMENT,
    `BookId` INT(20),
    `PatronId` INT(20),
    `CheckOutDate` DATE,
    `DueDate` DATE,
    `DateReturned` DATE,
    `LibrarianId` INT(20),
    `ConditionOfBook` VARCHAR(50), 
    PRIMARY KEY (`CheckOutId`),
    CONSTRAINT `fk_checkout_book` FOREIGN KEY (`BookId`) REFERENCES `book` (`BookId`),
    CONSTRAINT `fk_checkout_patron` FOREIGN KEY (`PatronId`) REFERENCES `patron` (`PatronId`),
    CONSTRAINT `fk_checkout_librarian` FOREIGN KEY (`LibrarianId`) REFERENCES `librarian` (`LibrarianId`) 
);

CREATE TABLE `request` (
    `RequestId` INT(20) AUTO_INCREMENT,
    `PatronId` INT(20),
    `BookTitle` VARCHAR(100), 
    `Description` VARCHAR(500), 
    PRIMARY KEY (`RequestId`),
    CONSTRAINT `fk_request_patron` FOREIGN KEY (`PatronId`) REFERENCES `patron` (`PatronId`)
);

-- values: 
INSERT INTO `Book` (`ISBN`, `Title`, `Publisher`, `PublicationDate`, `Edition`, `Copies`, `Availability`, `Condition`, `Location`, `Description`, `Type`, `DateAdded`)
VALUES
    ('9780306406157', 'The Hitchhiker\'s Guide to the Galaxy', 'Pan Books', '1980-10-12', 'First Edition', 5, 5, 'Good', 'Science Fiction Section', 'A hilarious sci-fi adventure across the universe.', 'circulation', '2024-08-18'),
    ('0451450523', 'Neuromancer', 'Ace Books', '1984-07-01', 'Paperback', 3, 3, 'Very Good', 'Cyberpunk Shelf', 'Classic cyberpunk novel by William Gibson.', 'circulation', '2024-08-18'),
    ('0061124958', 'To Kill a Mockingbird', 'Harper Perennial Modern Classics', '1960-07-11', '50th Anniversary Edition', 8, 8, 'Excellent', 'Classics Section', 'Harper Lee\'s timeless novel about racial injustice.', 'circulation', '2024-08-18'),
    ('0141439564', 'Pride and Prejudice', 'Penguin Classics', '1813-01-28', 'Revised Edition', 6, 6, 'Fair', 'Romance Section', 'Jane Austen\'s beloved romantic novel.', 'reference', '2024-08-18'),
    ('055338256X', 'Dune', 'Ace Books', '1965-06-01', '40th Anniversary Edition', 4, 4, 'Acceptable', 'Science Fiction Section', 'Frank Herbert\'s epic space opera.', 'circulation', '2024-08-18'),
    ('0060256656', 'Where the Wild Things Are', 'HarperCollins', '1963-04-19', 'First Edition', 2, 2, 'Like New', 'Children\'s Books', 'Maurice Sendak\'s beloved children\'s picture book.', 'reference', '2024-08-18'),
    ('0316015849', 'The Road', 'Vintage Books', '2006-09-26', 'Trade Paperback', 7, 7, 'Very Good', 'Contemporary Fiction', 'Cormac McCarthy\'s post-apocalyptic novel.', 'circulation', '2024-08-18'),
    ('0061120081', 'The Catcher in the Rye', 'Little, Brown and Company', '1951-07-16', 'Hardcover', 4, 4, 'Fair', 'Classics Section', 'J.D. Salinger\'s iconic coming-of-age novel.', 'archive', '2024-08-18'),
    ('0345339681', 'The Hobbit', 'Del Rey', '1937-09-21', '75th Anniversary Edition', 5, 5, 'Good', 'Fantasy Section', 'J.R.R. Tolkien\'s delightful fantasy adventure.', 'circulation', '2024-08-18'),
    ('0062316095', 'Ready Player One', 'Broadway Books', '2011-08-16', 'Paperback', 3, 3, 'Excellent', 'Science Fiction Section', 'Ernest Cline\'s nostalgic virtual reality quest.', 'archive', '2024-08-18');



INSERT INTO `author` (`BookId`, `FirstName`, `LastName`)
VALUES
    (1, 'Douglas', 'Adams'), -- The Hitchhiker's Guide to the Galaxy
    (2, 'William', 'Gibson'), -- Neuromancer
    (3, 'Harper', 'Lee'), -- To Kill a Mockingbird
    (4, 'Jane', 'Austen'), -- Pride and Prejudice
    (5, 'Frank', 'Herbert'), -- Dune
    (6, 'Maurice', 'Sendak'), -- Where the Wild Things Are
    (7, 'Cormac', 'McCarthy'), -- The Road
    (8, 'J.D.', 'Salinger'), -- The Catcher in the Rye
    (9, 'J.R.R.', 'Tolkien'), -- The Hobbit
    (10, 'Ernest', 'Cline');


INSERT INTO `category` (`BookId`, `CategoryName`)
VALUES
    (1, 'SciFi'), -- The Hitchhiker's Guide to the Galaxy
    (2, 'Cyberpunk'), -- Neuromancer
    (3, 'Classics'), -- To Kill a Mockingbird
    (4, 'Romance'), -- Pride and Prejudice
    (5, 'SciFi'), -- Dune
    (6, 'Children'), -- Where the Wild Things Are
    (7, 'ContemporaryFiction'), -- The Road
    (8, 'Classics'), -- The Catcher in the Rye
    (9, 'Fantasy'), -- The Hobbit
    (10, 'SciFi'); -- Ready Player One

INSERT INTO `librarian` (`FirstName`, `LastName`, `UserName`, `Password`, `Contact`, `Email`) 
VALUES
    ('Hawawi', 'Beletee', 'Hawawii', '211', '0930938293', 'hawawi@gmail.com'),
    ('Jo', 'belete', 'jo', '1111', '5555555', 'hawibelete010@gmail.com');
