<?php
session_start();
require_once __DIR__.'/config.php';

function form_error($message) {
  http_response_code(400);
  $safe=h($message);
  echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="style.css"><title>Submission Error</title></head><body><main id="main-content"><section class="page-hero"><div class="container"><h1>Unable to submit</h1><p>'.$safe.'</p><a class="btn alt" href="javascript:history.back()">Go back</a></div></section></main></body></html>';
  exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') form_error('This form only accepts submissions.');

$type=$_POST['form_type']??'';
try {
  if ($type==='admission') {
    $student=trim($_POST['student_name']??'');
    $class=trim($_POST['class_applying']??'');
    $guardian=trim($_POST['guardian_name']??'');
    $contact=trim($_POST['contact']??'');
    $message=trim($_POST['message']??'');
    $allowed=['Montessori','Nursery','LKG','UKG','Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6','Grade 7','Grade 8','Grade 9','Grade 10'];
    if($student===''||$guardian===''||$contact===''||!in_array($class,$allowed,true)) form_error('Please complete all required admission fields.');
    $s1=trim($_POST['optional_subject_1']??''); $s2=trim($_POST['optional_subject_2']??'');
    $group1=['Economics','Optional Mathematics']; $group2=['Account','Computer Science'];
    if($class==='Grade 9') {
      if(!in_array($s1,$group1,true)||!in_array($s2,$group2,true)) form_error('Grade 9 requires one subject from each optional-subject group.');
    } else { $s1=''; $s2=''; }
    $st=db()->prepare('INSERT INTO admissions(student,class_applying,guardian,contact,subject1,subject2,message) VALUES(?,?,?,?,?,?,?)');
    $st->execute([$student,$class,$guardian,$contact,$s1,$s2,$message]);
  } elseif ($type==='contact') {
    $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $message=trim($_POST['message']??'');
    if($name===''||$message===''||!filter_var($email,FILTER_VALIDATE_EMAIL)) form_error('Please provide a valid name, email address and message.');
    $st=db()->prepare('INSERT INTO messages(name,email,message) VALUES(?,?,?)');
    $st->execute([$name,$email,$message]);
  } else form_error('Invalid form submission.');
} catch (Throwable $e) {
  form_error('The submission could not be saved. Please try again or contact the school directly.');
}
header('Location: thank-you.html');
exit;
?>
