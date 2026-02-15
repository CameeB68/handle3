<?php
// Hide PHP warnings/notices from the user
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $gender     = $_POST['gender'];
    $comments   = $_POST['comments'];

    echo "<h2>Registration Results</h2>";

    // #1 First Name
    if (!empty($first_name)) {
        echo "<p>First Name: $first_name</p>";
    } else {
        echo "<p><strong>First name is missing.</strong></p>";
    }

    // #2 Last Name
    if (!empty($last_name)) {
        echo "<p>Last Name: $last_name</p>";
    } else {
        echo "<p><strong>Last name is missing.</strong></p>";
    }

    // #3 Email
    if (!empty($email)) {
        echo "<p>Email: $email</p>";
    } else {
        echo "<p><strong>Email address is missing.</strong></p>";
    }

    // #4 Gender
    if ($gender == 'M') {
        echo "<p>Gender: Male</p>";
    } else {
        echo "<p><strong>Gender not selected.</strong></p>";
    }

    // #5 Comments
    if (!empty($comments)) {
        echo "<p>Comments:<br>" . nl2br($comments) . "</p>";
    } else {
        echo "<p><strong>No comments entered.</strong></p>";
    }

} else {
    // #6 Accessed incorrectly
    echo "<p>This page has been accessed incorrectly.</p>";
}
?>
