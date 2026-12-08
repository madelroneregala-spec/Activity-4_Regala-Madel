<?php
// Activity 04: simple form that saves a borrowing request.
$message = isset($_GET['saved']) ? 'Borrowing record saved successfully!' : '';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Library Book Borrowing System</title><link rel="stylesheet" href="assets/style.css"></head>
<body><header><h1>Library Book Borrowing System</h1><nav><a href="index.php">Home</a></nav></header>
<main><section class="card"><h2>Borrow a Book</h2><p class="muted">Fill in the form to record a library book borrowing request.</p>
<?php if($message): ?><div class="notice"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form action="controller.php" method="post">
<div class="grid"><div><label for="student_name">Student Name</label><input id="student_name" name="student_name" required maxlength="100"></div>
<div><label for="student_id">Student ID</label><input id="student_id" name="student_id" required maxlength="30"></div>
<div><label for="book_title">Book Title</label><input id="book_title" name="book_title" required maxlength="150"></div>
<div><label for="borrow_date">Borrow Date</label><input id="borrow_date" type="date" name="borrow_date" required></div>
</div><button type="submit">Save Borrowing Record</button></form></section>
<section class="card"><h2>About the System</h2><p>This activity demonstrates saving form data from PHP into a MySQL database.</p></section></main></body></html>
