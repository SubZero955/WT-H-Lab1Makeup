<?php
class LibraryBook {
    private $bookId;
    private $title;
    private $author;
    private $availableCopies;
    private $borrowHistory = [];

    public function __construct($bookId, $title, $author, $availableCopies) {
        $this->bookId = $bookId;
        $this->title = $title;
        $this->author = $author;
        $this->availableCopies = (int)$availableCopies;
    }

    public function borrowBook($borrowerName, $date) {
        if ($this->availableCopies > 0) {
            $this->availableCopies--;
            $this->borrowHistory[] = [
                "borrowerName" => $borrowerName,
                "borrowDate"   => $date,
                "returnDate"   => null,
                "status"       => "Borrowed"
            ];
            return "$borrowerName borrowed the book successfully. Remaining copies: {$this->availableCopies}";
        }
        return "$borrowerName failed to borrow the book. No copies available.";
    }

    public function returnBook($borrowerName, $date) {
        for ($i = count($this->borrowHistory) - 1; $i >= 0; $i--) {
            if ($this->borrowHistory[$i]["borrowerName"] === $borrowerName &&
                $this->borrowHistory[$i]["status"] === "Borrowed") {

                $this->borrowHistory[$i]["returnDate"] = $date;
                $this->borrowHistory[$i]["status"] = "Returned";
                $this->availableCopies++;
                return "$borrowerName returned the book. Remaining copies: {$this->availableCopies}";
            }
        }
        return "$borrowerName cannot return the book (no active borrow found).";
    }

    public function getBookInfo() {
        return [
            "Book ID" => $this->bookId,
            "Title" => $this->title,
            "Author" => $this->author,
            "Available Copies" => $this->availableCopies
        ];
    }

    public function getBorrowHistory() {
        return $this->borrowHistory;
    }
}

$book1 = new LibraryBook("B001", "To Kill a Mockingbird", "Harper Lee", 2);

$borrowDate = "2025-09-01";
$returnDate = "2025-09-02";

echo "=== Library Management System ===<br><br>";

echo "Book Added: B001 - To Kill a Mockingbird<br>";
echo "Available Copies: 2<br><br>";

echo $book1->borrowBook("Alice", $borrowDate) . "<br>";
echo $book1->borrowBook("Bob", $borrowDate) . "<br>";
echo $book1->borrowBook("Charlie", $borrowDate) . "<br><br>";

echo $book1->returnBook("Alice", $returnDate) . "<br><br>";

echo "=== Book Information ===<br>";
foreach ($book1->getBookInfo() as $k => $v) {
    echo "$k: $v<br>";
}
echo "<br>";

echo "=== Borrow History ===<br>";
$history = $book1->getBorrowHistory();
$idx = 1;
foreach ($history as $rec) {
    $borrowDate = $rec["borrowDate"];
    $returned = ($rec["status"] === "Returned")
        ? "Returned on {$rec["returnDate"]}"
        : "Not Returned";
    echo "$idx. {$rec["borrowerName"]} - Borrowed on $borrowDate, $returned<br>";
    $idx++;
}
