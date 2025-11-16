<?php
require_once __DIR__ . '/../config/database.php';

class LibraryModel extends Database {
    
    // User Management
    public function addUser($name, $password, $email, $type) {
        $hashedPass = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->getConnection()->prepare(
            "INSERT INTO userdata(name, email, pass, type) VALUES (:name, :email, :pass, :type)"
        );
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':pass' => $hashedPass,
            ':type' => $type
        ]);
    }

    public function getUserByEmail($email) {
        $stmt = $this->getConnection()->prepare("SELECT * FROM userdata WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function getUserById($id) {
        $stmt = $this->getConnection()->prepare("SELECT * FROM userdata WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getAllUsers() {
        $stmt = $this->getConnection()->query("SELECT * FROM userdata ORDER BY name");
        return $stmt->fetchAll();
    }

    public function deleteUser($id) {
        $stmt = $this->getConnection()->prepare("DELETE FROM userdata WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Admin Management
    public function getAdminByEmail($email) {
        $stmt = $this->getConnection()->prepare("SELECT * FROM admin WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    // Book Management
    public function addBook($bookpic, $bookname, $bookdetail, $bookaudor, $bookpub, $branch, $bookprice, $bookquantity) {
        $stmt = $this->getConnection()->prepare(
            "INSERT INTO book (bookpic, bookname, bookdetail, bookaudor, bookpub, branch, bookprice, bookquantity, bookava, bookrent) 
             VALUES (:pic, :name, :detail, :author, :pub, :branch, :price, :qty, :qty, 0)"
        );
        return $stmt->execute([
            ':pic' => $bookpic,
            ':name' => $bookname,
            ':detail' => $bookdetail,
            ':author' => $bookaudor,
            ':pub' => $bookpub,
            ':branch' => $branch,
            ':price' => $bookprice,
            ':qty' => $bookquantity
        ]);
    }

    public function getAllBooks() {
        $stmt = $this->getConnection()->query("SELECT * FROM book ORDER BY bookname");
        return $stmt->fetchAll();
    }

    public function getAvailableBooks() {
        $stmt = $this->getConnection()->query("SELECT * FROM book WHERE bookava > 0 ORDER BY bookname");
        return $stmt->fetchAll();
    }

    public function getBookById($id) {
        $stmt = $this->getConnection()->prepare("SELECT * FROM book WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getBookByName($name) {
        $stmt = $this->getConnection()->prepare("SELECT * FROM book WHERE bookname = :name LIMIT 1");
        $stmt->execute([':name' => $name]);
        return $stmt->fetch();
    }

    public function updateBookAvailability($bookId, $available, $rented) {
        $stmt = $this->getConnection()->prepare(
            "UPDATE book SET bookava = :ava, bookrent = :rent WHERE id = :id"
        );
        return $stmt->execute([
            ':ava' => $available,
            ':rent' => $rented,
            ':id' => $bookId
        ]);
    }

    public function deleteBook($id) {
        $stmt = $this->getConnection()->prepare("DELETE FROM book WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Issue Book Management
    public function issueBook($userId, $userName, $bookName, $userType, $days, $issueDate, $returnDate) {
        $stmt = $this->getConnection()->prepare(
            "INSERT INTO issuebook (userid, issuename, issuebook, issuetype, issuedays, issuedate, issuereturn, fine) 
             VALUES (:userid, :name, :book, :type, :days, :date, :return, 0)"
        );
        return $stmt->execute([
            ':userid' => $userId,
            ':name' => $userName,
            ':book' => $bookName,
            ':type' => $userType,
            ':days' => $days,
            ':date' => $issueDate,
            ':return' => $returnDate
        ]);
    }

    public function getUserIssuedBooks($userId) {
        $stmt = $this->getConnection()->prepare("SELECT * FROM issuebook WHERE userid = :userid ORDER BY issuedate DESC");
        $stmt->execute([':userid' => $userId]);
        return $stmt->fetchAll();
    }

    public function getAllIssuedBooks() {
        $stmt = $this->getConnection()->query("SELECT * FROM issuebook ORDER BY issuedate DESC");
        return $stmt->fetchAll();
    }

    public function getIssueById($id) {
        $stmt = $this->getConnection()->prepare("SELECT * FROM issuebook WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function updateFine($issueId, $fine) {
        $stmt = $this->getConnection()->prepare("UPDATE issuebook SET fine = :fine WHERE id = :id");
        return $stmt->execute([':fine' => $fine, ':id' => $issueId]);
    }

    public function calculateAndUpdateFines($userId) {
        $issues = $this->getUserIssuedBooks($userId);
        $today = new DateTime();
        
        foreach ($issues as $issue) {
            if (empty($issue['issuereturn']) || $issue['fine'] > 0) continue;
            
            $returnDate = DateTime::createFromFormat('d/m/Y', $issue['issuereturn']);
            if ($returnDate && $returnDate < $today) {
                $daysOverdue = $today->diff($returnDate)->days;
                $fine = $daysOverdue * 10;
                $this->updateFine($issue['id'], $fine);
            }
        }
    }

    public function returnBook($issueId) {
        $issue = $this->getIssueById($issueId);
        if (!$issue || $issue['fine'] > 0) {
            return false;
        }

        $book = $this->getBookByName($issue['issuebook']);
        if (!$book) {
            return false;
        }

        $this->getConnection()->beginTransaction();
        try {
            $newAvailable = $book['bookava'] + 1;
            $newRented = $book['bookrent'] - 1;
            $this->updateBookAvailability($book['id'], $newAvailable, $newRented);
            
            $stmt = $this->getConnection()->prepare("DELETE FROM issuebook WHERE id = :id");
            $stmt->execute([':id' => $issueId]);
            
            $this->getConnection()->commit();
            return true;
        } catch (Exception $e) {
            $this->getConnection()->rollBack();
            return false;
        }
    }

    // Book Request Management
    public function requestBook($userId, $bookId) {
        $user = $this->getUserById($userId);
        $book = $this->getBookById($bookId);
        
        if (!$user || !$book) {
            return false;
        }

        $days = ($user['type'] === 'student') ? 7 : 21;
        
        $stmt = $this->getConnection()->prepare(
            "INSERT INTO requestbook (userid, bookid, username, usertype, bookname, issuedays) 
             VALUES (:userid, :bookid, :username, :usertype, :bookname, :days)"
        );
        return $stmt->execute([
            ':userid' => $userId,
            ':bookid' => $bookId,
            ':username' => $user['name'],
            ':usertype' => $user['type'],
            ':bookname' => $book['bookname'],
            ':days' => $days
        ]);
    }

    public function getAllRequests() {
        $stmt = $this->getConnection()->query("SELECT * FROM requestbook ORDER BY requestdate DESC");
        return $stmt->fetchAll();
    }

    public function approveRequest($requestId, $bookName, $userName, $days, $issueDate, $returnDate) {
        $book = $this->getBookByName($bookName);
        $user = $this->getUserByName($userName);
        
        if (!$book || !$user) {
            return false;
        }

        $this->getConnection()->beginTransaction();
        try {
            $newAvailable = $book['bookava'] - 1;
            $newRented = $book['bookrent'] + 1;
            $this->updateBookAvailability($book['id'], $newAvailable, $newRented);
            
            $this->issueBook($user['id'], $userName, $bookName, $user['type'], $days, $issueDate, $returnDate);
            
            $stmt = $this->getConnection()->prepare("DELETE FROM requestbook WHERE id = :id");
            $stmt->execute([':id' => $requestId]);
            
            $this->getConnection()->commit();
            return true;
        } catch (Exception $e) {
            $this->getConnection()->rollBack();
            return false;
        }
    }

    public function getUserByName($name) {
        $stmt = $this->getConnection()->prepare("SELECT * FROM userdata WHERE name = :name LIMIT 1");
        $stmt->execute([':name' => $name]);
        return $stmt->fetch();
    }
}

