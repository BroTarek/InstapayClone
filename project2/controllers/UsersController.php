<?php

class UsersController

class UsersController
{
    private $db;
    private $UserModel;
    private $UserView;
    private $ValidationController;
    private $OTPServices;
    public function __construct($db) {
        $this->db = $db;
        $this->UserModel = new UserModel($db);
        $this->UserView =  new UserView();
        $this->ValidationController =  new ValidationController($db);
        $this->OTPServices =  new OTPServices($db);
    }

    public function register() {
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $name = $_POST['name'] ;
                $phone = $_POST['phone'];
                $pass = $_POST['pass'] ;
                $email =$_POST['email'] ;
                $SSN = $_POST['SSN'] ;
//
//                 if (!$this->validatePhone($phone)) throw new Exception("Invalid phone number format");
//                 if (!$this->validateSSN($SSN)) throw new Exception("Invalid SSN format (use XXX-XX-XXXX)");
//                 if (!$this->validateEmail($email)) throw new Exception("Invalid email address");

                // Handle profile picture upload
                $profilePath = null;
                if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
                    $uploadResult = $this->handleProfileUpload($_FILES['profile_picture']);
                    if (!$uploadResult['success']) throw new Exception($uploadResult['error']);
                    $profilePath = $uploadResult['path'];
                }

                // Register user
                if ($this->UserModel->register($name, $phone, $pass, $email, $SSN, $profilePath)) {
                    $user_id = $this->UserModel->getUserIDBySSN($SSN);
                    $otp = $this->OTPServices->generateOTP($user_id);

                  header("Location: /?route=ValidationController&user_id=" . urlencode($user_id));
                  exit;

                } else {
                    throw new Exception("Registration failed. Please try again.");
                }
            } else {
                $this->UserView->renderRegistrationForm();
            }
        } catch (Exception $e) {
                    throw new Exception($e->getMessage());
        }
    }

     public function updateProfile() {
         try {
             if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                 $user_id = $_POST['user_id'];
                 $name = $_POST['name'];
                 $phone = $_POST['phone'];
                 $pass = $_POST['pass'];
                 $email = $_POST['email'];
                 $SSN = $_POST['SSN'];

                 // Handle profile picture update
                 $profilePath = $_POST['existing_picture'] ?? null;
                 if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
                     $uploadResult = $this->handleProfileUpload($_FILES['profile_picture']);
                     if (!$uploadResult['success']) throw new Exception($uploadResult['error']);
                     $profilePath = $uploadResult['path'];
                 }

                 if ($this->UserModel->updateUser($user_id, $name, $phone, $pass, $email, $SSN, $profilePath)) {
                     header("Location: /?route=home&user_id=" . urlencode($user_id));
                     exit;
                 } else {
                     throw new Exception("Update failed.");
                 }
             } else {
                 $user_id = $_GET['user_id'] ?? null;
                 if (!$user_id) throw new Exception("Missing user ID");
                 $user = $this->UserModel->getUserById($user_id);
                 $this->UserView->renderUpdateForm($user);
             }
         } catch (Exception $e) {
             echo "Error: " . $e->getMessage();
         }
     }


     private function handleProfileUpload($file) {
         $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
         $maxSize = 2 * 1024 * 1024; // 2MB

         $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
         $mimeType = finfo_file($fileInfo, $file['tmp_name']);
         finfo_close($fileInfo);

         if (!in_array($mimeType, $allowedTypes)) {
             return ['success' => false, 'error' => 'Only JPG, PNG, and GIF files are allowed.'];
         }

         if ($file['size'] > $maxSize) {
             return ['success' => false, 'error' => 'File size must be less than 2MB.'];
         }

         $uploadDir = 'uploads/profile_pictures/';
         if (!file_exists($uploadDir)) {
             mkdir($uploadDir, 0755, true);
         }

         $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
         $fileName = 'user_' . uniqid() . '.' . $extension;
         $targetPath = $uploadDir . $fileName;

         if (move_uploaded_file($file['tmp_name'], $targetPath)) {
             return ['success' => true, 'path' => $targetPath];
         } else {
             return ['success' => false, 'error' => 'Failed to move uploaded file.'];
         }
     }



}

