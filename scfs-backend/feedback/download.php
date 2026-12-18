<?php
require_once __DIR__ . "/../database.php";
requireMethod("GET");
$user = requireAuthenticated();

$feedbackId = stringField($_GET, "FeedbackID");
if ($feedbackId === "") fail("Feedback ID is required.");

$stmt = $pdo->prepare("SELECT FeedbackID, StudentID, `File` FROM feedback WHERE FeedbackID = ?");
$stmt->execute([$feedbackId]);
$feedback = $stmt->fetch();
if (!$feedback) fail("Feedback not found.", 404);
if ($user["role"] === "student" && $feedback["StudentID"] !== $user["id"]) {
  fail("You do not have permission to download this file.", 403);
}
if ($feedback["File"] === "") fail("This feedback has no attachment.", 404);
if (!preg_match('/^[A-Za-z0-9_-]+$/', $feedback["FeedbackID"])) fail("Invalid feedback ID.", 500);

$path = __DIR__ . "/../uploads/" . $feedback["FeedbackID"] . ".upload";
if (!is_file($path)) fail("The attachment file could not be found on the server.", 404);

// Always sent as a download (never displayed in the page), so an uploaded
// HTML/script file can not run in the browser.
$asciiName = preg_replace('/[^A-Za-z0-9._-]/', "_", $feedback["File"]);
header("Content-Type: application/octet-stream");
header("X-Content-Type-Options: nosniff");
header("Content-Length: " . filesize($path));
header("Content-Disposition: attachment; filename=\"" . $asciiName . "\"; filename*=UTF-8''" . rawurlencode($feedback["File"]));
readfile($path);
exit;
