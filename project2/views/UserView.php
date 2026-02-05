<?php
class UserView {

public function renderRegistrationForm() {
    echo <<<HTML
    <div class="container">
        <form action="?route=registerUser" method="POST" class="user-form" enctype="multipart/form-data">
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="name" required class="form-control">
            </div>

            <div class="form-group">
                <label>Phone Number:</label>
                <input type="text" name="phone" required class="form-control">
            </div>

            <div class="form-group">
                <label>SSN (XXX-XX-XXXX):</label>
                <input type="text" name="SSN" required class="form-control">
            </div>

            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="pass" required class="form-control">
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required class="form-control">
            </div>

            <div class="form-group">
                <label>Profile Picture:</label>
                <input type="file" name="profile_picture" accept="image/*" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Register</button>
        </form>
    </div>
    HTML;
//     $this->renderFooter();
}


public function renderUpdateForm($user) {
    $profile = htmlspecialchars($user['profile_picture']);
    echo <<<HTML
    <h2>Update Profile</h2>
    <form method="POST" enctype="multipart/form-data" action="?route=UsersController&action=updateProfile">
        <input type="hidden" name="user_id" value="{$user['user_id']}">
        <input type="hidden" name="existing_picture" value="{$profile}">
        <label>Name: <input type="text" name="name" value="{$user['name']}" required></label><br>
        <label>Phone: <input type="text" name="phone" value="{$user['phone_number']}" required></label><br>
        <label>Email: <input type="email" name="email" value="{$user['email']}" required></label><br>
        <label>SSN: <input type="text" name="SSN" value="{$user['SSN']}" required></label><br>
        <label>Password: <input type="password" name="pass" required></label><br>
        <label>Profile Picture: <input type="file" name="profile_picture"></label><br>
        <img src="{$profile}" width="100" height="100" alt="Current Picture"><br>
        <button type="submit">Update</button>
    </form>
    HTML;
}

}
?>
