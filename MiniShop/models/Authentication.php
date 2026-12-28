<?php
// Fixed admin: ad@gmail.com / ad1234 (only the hash of the password is stored)
function authenticate($email, $password) {
    $hash = '$2y$10$dXQXkU4G8QYLNJ5Aet5lkOhZd/BhemePN3FJg/RcYHMuJrMfJ1OJO';
    return $email === "ad@gmail.com" && password_verify($password, $hash);
}
