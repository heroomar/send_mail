<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
        
require './phpmailer/Exception.php';
require './phpmailer/PHPMailer.php';
require './phpmailer/SMTP.php';
$msg='';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        

        $fromName = $_POST['from_name'];
        $fromEmail = $_POST['from_email'];
        $toName = $_POST['to_name'];
        $toEmail = $_POST['to_email'];
        $ccNames = $_POST['cc_name'];
        $ccEmails = $_POST['cc_email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];

        $attachments = $_FILES['attachments'];
        $uploadDir = 'uploads/';

        $uploadedFiles = [];
        for ($i = 0; $i < count($attachments['name']); $i++) {
            $filePath = $uploadDir . basename($attachments['name'][$i]);
            if (move_uploaded_file($attachments['tmp_name'][$i], $filePath)) {
                $uploadedFiles[] = $filePath;
            }
        }

        $mail = new PHPMailer(true);

        try {
            // print_r($_POST);
            // $mail->SMTPDebug = true;
            $mail->Mailer = "smtp";
            $mail->SMTPAuth = true; // authentication enabled
            $mail->SMTPSecure = 'ssl';
        
        
            $mail->isSMTP();
            $mail->Host = $_POST['smtpHost'];
            $mail->Port = $_POST['smtpPort'];
            
            $mail->Username = $_POST['smtpUsername'];
            $mail->Password = $_POST['smtpPassword'];

            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($toEmail, $toName);

            foreach ($ccEmails as $key => $ccEmail) {
                if($ccEmail != ''){
                    $mail->addCC($ccEmail, $ccNames[$key]);
                }
                
            }

            foreach ($uploadedFiles as $file) {
                $mail->addAttachment($file);
            }

            $mail->Subject = $subject;
            $mail->Body = $message;

            if($mail->send()){
                $success = 1;
            } else {
                $success = 0;
            }
            
            $f1 = $uploadedFiles[0] ?? null;
            $f2 = $uploadedFiles[1] ?? null;
            

            $db = new mysqli('localhost', 'user', 'pass', 'DB');

            $db->query("INSERT INTO table (from_name, from_email, to_name, to_email, cc_to_name, cc_to_email, subject, body, attachment_1, attachment_2, success) VALUES ('".$fromName."', '".$fromEmail."', '".$toName."', '".$toEmail."', '".implode(',', $ccNames)."', '".implode(',', $ccEmails)."', '".$subject."', '".$message."', '".$f1."', '".$f2."', '".$success."')");

            $msg=  '<div class="alert alert-success">Email sent successfully!</div>';
        } catch (Exception $e) {
            $msg=  '<div class="alert alert-danger">Email could not be sent. Error: ' . $mail->ErrorInfo . '</div>';
        }
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <div style="max-width: 700px;margin: auto;background: #f1f1f1;padding: 15px;border-radius: 10px;box-shadow: 0px 1px 4px;" >
            <h2>Send Email</h2>
            <?= $msg ?>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="toEmail" class="form-label">To Email</label>
                    <input type="email" name="to_email" id="toEmail" class="form-control" required>
                </div>
    
                <div class="mb-3">
                    <label for="toName" class="form-label">To Name</label>
                    <input type="text" name="to_name" id="toName" class="form-control">
                </div>
    
                <div class="mb-3">
                    <label for="cc" class="form-label">CC Name and Email</label>
                    <div id="ccList">
                        <div class="d-flex mb-2">
                            <input type="text" name="cc_name[]" placeholder="CC Name" class="form-control me-2">
                            <input type="email" name="cc_email[]" placeholder="CC Email" class="form-control">
                        </div>
                    </div>
                    <button type="button" id="addCC" class="btn btn-secondary btn-sm">Add More CC</button>
                </div>
    
                <div class="mb-3">
                    <label for="fromEmail" class="form-label">From Email</label>
                    <input type="email" name="from_email" id="fromEmail" class="form-control" required>
                </div>
    
                <div class="mb-3">
                    <label for="fromName" class="form-label">From Name</label>
                    <input type="text" name="from_name" id="fromName" class="form-control">
                </div>
    
                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text" name="subject" id="subject" class="form-control" required>
                </div>
    
                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" id="message" class="form-control" rows="5" required></textarea>
                </div>
    
                <div class="mb-3">
                    <label for="attachments" class="form-label">Attachments (Max 2)</label>
                    <input type="file" name="attachments[]" id="attachments" class="form-control" multiple accept="*">
                </div>
    
                <h4>SMTP Settings</h4>
                <div class="mb-3">
                    <label for="smtpHost" class="form-label">SMTP Host</label>
                    <input type="text" id="smtpHost" name="smtpHost" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="smtpPort" class="form-label">SMTP Port</label>
                    <input type="number" id="smtpPort" name="smtpPort" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="smtpUsername" class="form-label">SMTP Username</label>
                    <input type="text" id="smtpUsername" name="smtpUsername" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="smtpPassword" class="form-label">SMTP Password</label>
                    <input type="password" id="smtpPassword" name="smtpPassword" class="form-control">
                </div>
                <button type="button" id="saveSMTP" class="btn btn-primary">Save SMTP Settings</button>
    
                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Send Email</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Load SMTP settings from localStorage
        $(document).ready(function () {
            if (localStorage.getItem('smtpHost')) {
                $('#smtpHost').val(localStorage.getItem('smtpHost'));
                $('#smtpPort').val(localStorage.getItem('smtpPort'));
                $('#smtpUsername').val(localStorage.getItem('smtpUsername'));
                $('#smtpPassword').val(localStorage.getItem('smtpPassword'));
            }

            $('#saveSMTP').click(function () {
                localStorage.setItem('smtpHost', $('#smtpHost').val());
                localStorage.setItem('smtpPort', $('#smtpPort').val());
                localStorage.setItem('smtpUsername', $('#smtpUsername').val());
                localStorage.setItem('smtpPassword', $('#smtpPassword').val());
                //alert('SMTP settings saved!');
            });

            $('#addCC').click(function () {
                $('#ccList').append('<div class="d-flex mb-2"><input type="text" name="cc_name[]" placeholder="CC Name" class="form-control me-2"><input type="email" name="cc_email[]" placeholder="CC Email" class="form-control"></div>');
            });
        });
    </script>

    
</body>
</html>
