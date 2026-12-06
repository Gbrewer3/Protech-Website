<?php
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['email']);

$firstName = htmlspecialchars(trim($_POST['firstname'] ?? ''));
$lastName = htmlspecialchars(trim($_POST['lastname'] ?? ''));
$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$frequency = htmlspecialchars(ucfirst($_POST['frequency'] ?? ''));

$interestNames = array(
    'repair' => 'Repair',
    'business' => 'Business',
    'security' => 'Cybersecurity'
);
$interests = array();
foreach ((array)($_POST['interests'] ?? array()) as $item) {
    if (isset($interestNames[$item])) {
        $interests[] = $interestNames[$item];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Thank You</title>
<link rel="stylesheet" type="text/css" href="stylerules.css">
<meta charset="utf-8">
<meta name="description" content="Thank you for joining the ProTech Computer Repair mailing list.">
<meta name="author" content="ProTech Computer Repair LLC">
</head>

<body>

<div id="container" class="centertext">
<header><h1>Thank You</h1></header>
<nav>
  <table class="menu">
    <tr>
      <td><a href="index.html">Home</a></td>
      <td><a href="Business Services.html">Business Services</a></td>
      <td><a href="Repair Services.html">Repair Services</a></td>
      <td><a href="Cybersecurity.html">Cybersecurity</a></td>
      <td><a href="Contact us.html">Contact Us</a></td>
    </tr>
  </table>
</nav>
<div id="left"></div>
<div id="main">
<?php if ($submitted) { ?>
<p>Thank you, <strong><?php echo $firstName . ' ' . $lastName; ?></strong>! You're on the list.</p>
<p>We've added <strong><?php echo $email; ?></strong> to the ProTech Computer Repair mailing list.</p>
<?php if ($frequency !== '') { ?>
<p>You'll receive emails <strong><?php echo strtolower($frequency); ?></strong>.</p>
<?php } ?>
<?php if (count($interests) > 0) { ?>
<p>Topics you chose: <strong><?php echo implode(', ', $interests); ?></strong>.</p>
<?php } ?>
<p><a href="index.html">Return to the home page</a></p>
<?php } else { ?>
<p>We didn't receive any sign-up information.</p>
<p><a href="Contact us.html">Go to the mailing list form</a></p>
<?php } ?>
</div>
<footer>
<a href="index.html">HOME</a> |
<a href="Business Services.html">BUSINESS SERVICES</a> |
<a href="Repair Services.html">REPAIR SERVICES</a> |
<a href="Cybersecurity.html">CYBERSECURITY</a> |
<a href="Contact us.html">CONTACT US</a>
</footer>
</div>

</body>
</html>
