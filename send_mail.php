<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ========== Validation ==========
    function clean($data){
        return htmlspecialchars(trim($data));
    }

    $testing_id   = clean($_POST['testing_id'] ?? '');
    $tester_name  = clean($_POST['tester_name'] ?? '');
    $day_date     = clean($_POST['day_date'] ?? '');
    $device_name  = clean($_POST['device_name'] ?? '');
    $login_time   = clean($_POST['login_time'] ?? '');
    $logout_time  = clean($_POST['logout_time'] ?? '');
    $feedback     = clean($_POST['feedback'] ?? '');
    $problem      = clean($_POST['problem'] ?? '');
    $image = $_FILES['formFiledLg'] ?? null;


    if(
        empty($testing_id) ||
        empty($tester_name) ||
        empty($day_date) ||
        empty($device_name) ||
        empty($login_time) ||
        empty($logout_time) ||
        empty($problem)||
        empty($image)
    ){
        $response['status'] = "error";
        $response['msg'] = "All required fields are mandatory!";
        echo json_encode($response);
        exit;
    }

    // ========== Mail Body ==========
    $message = "
    <h3>Testing Report</h3>
    <table border='1' cellpadding='8'>
        <tr><td>Testing ID</td><td>$testing_id</td></tr>
        <tr><td>Tester Name</td><td>$tester_name</td></tr>
        <tr><td>Date</td><td>$day_date</td></tr>
        <tr><td>Device</td><td>$device_name</td></tr>
        <tr><td>Login Time</td><td>$login_time</td></tr>
        <tr><td>Logout Time</td><td>$logout_time</td></tr>
        <tr><td>Feedback</td><td>$feedback</td></tr>
        <tr><td>Problem</td><td>$problem</td></tr>
        <tr><td>Problem Image</td><td>".($image['name'] ?? 'None')."</td></tr>
    </table>
    ";

    // ========== PHPMailer ==========
    $mail = new PHPMailer(true);
    
    if(!empty($image['name'])){

    $allowed = ['jpg','jpeg','png','webp'];

    $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));

    if(in_array($ext, $allowed)){

        $mail->addAttachment(
            $image['tmp_name'],
            $image['name']
        );

    }

}

    try {

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // 👉 Change with your Email
        // $mail->Username   = 'mantusingh5138@gmail.com';
        $mail->Username   = 'info.mindmanthan@gmail.com';
        // $mail->Password   = 'omfo cbml couq iaew';
        $mail->Password   = 'xmaj oulp blpd xwmd';

        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('info.mindmanthan@gmail.com', 'Testing Report');
        // $mail->setFrom('mantusingh5138@gmail.com', 'Testing Report');
        // $mail->addAddress('amantusingh4429@gmail.com');
        $mail->addAddress('info.mindmanthan@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = 'Testing Report Form - ' . $testing_id;
        $mail->Body    = $message;

        $mail->send();

        $response['status'] = "success";
        $response['msg'] = "Form Submitted Successfully!";

    } catch (Exception $e) {

        $response['status'] = "error";
        $response['msg'] = "Mail Failed: " . $mail->ErrorInfo;

    }

    echo json_encode($response);
}
