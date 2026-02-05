<?php
class OTPView {
    public function OTPForm($OTPArray, $user_id) {
        $OTP = htmlspecialchars($OTPArray["OTP"]);
        $user_id = htmlspecialchars($user_id);

        echo <<<HTML
        <div class="container">
            <form method="POST" action="/?route=ValidationController&user_id=$user_id">
                <label for="otp">Enter OTP:</label>
                <input type="text" name="OTP" id="otp" required />

                <input type="hidden" name="user_id" value="$user_id">

                <button type="submit">Verify</button>
            </form>

            <p>(For testing, OTP is: <strong>$OTP</strong>)</p>
        </div>
        HTML;
    }
}
?>
