<?php

function safe($x){
    return htmlspecialchars(trim($x), ENT_QUOTES, 'UTF-8');
}

$fullname      = safe($_POST['fullname'] ?? '');
$fathername    = safe($_POST['fathername'] ?? '');
$email         = safe($_POST['email'] ?? '');
$phone         = safe($_POST['phone'] ?? '');
$gender        = safe($_POST['gender'] ?? '');
$dob           = safe($_POST['dob'] ?? '');
$joining_date  = safe($_POST['joining_date'] ?? '');
$qualification = safe($_POST['qualification'] ?? '');
$address       = safe($_POST['address'] ?? '');
$course        = safe($_POST['course'] ?? '');
$comments      = safe($_POST['comments'] ?? '');

echo "
<div class='preview-card'>
  <h3>Application Submitted</h3>

  <div class='preview-row'><strong>Full Name</strong><div class='small'>$fullname</div></div>
  <div class='preview-row'><strong>Father's Name</strong><div class='small'>$fathername</div></div>
  <div class='preview-row'><strong>Email</strong><div class='small'>$email</div></div>
  <div class='preview-row'><strong>Phone</strong><div class='small'>$phone</div></div>
  <div class='preview-row'><strong>Gender</strong><div class='small'>$gender</div></div>
  <div class='preview-row'><strong>Date of Birth</strong><div class='small'>$dob</div></div>
  <div class='preview-row'><strong>Joining Date</strong><div class='small'>$joining_date</div></div>
  <div class='preview-row'><strong>Qualification</strong><div class='small'>$qualification</div></div>
  <div class='preview-row'><strong>Address</strong><div class='small'>$address</div></div>
  <div class='preview-row'><strong>Course</strong><div class='small'>$course</div></div>
  <div class='preview-row'><strong>Comments</strong><div class='small'>$comments</div></div>

  <br>
  <button onclick='window.print()' style=\"
    padding:10px 16px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
  \">Print / Save PDF</button>
</div>
";
?>
