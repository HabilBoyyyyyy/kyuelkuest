<?php

declare(strict_types=1);

return [
    // Laravel standard authentication messages
    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',

    // Shared layout & navigation
    'back_home' => 'Back to home',
    'try_lesson_guest' => 'Try Lesson 1 without an account',
    'switch_locale_label' => 'Switch language',

    // Visual stage & image placeholder
    'stage_engine' => 'PostgreSQL 17 · browser sandbox',
    'placeholder_heading' => 'Graphic placeholder',
    'placeholder_path' => 'public/images/auth/auth-visual.png',
    'placeholder_spec' => '4:3 image (1600 × 1200 px) · optional -light / -dark variants',

    // Form fields & shared actions
    'name_label' => 'Name',
    'name_placeholder' => 'Your name',
    'email_label' => 'Email',
    'email_placeholder' => 'you@example.com',
    'password_label' => 'Password',
    'new_password_label' => 'New password',
    'confirm_password_label' => 'Confirm password',
    'password_placeholder' => 'Enter password',
    'password_hint' => 'Minimum 8 characters.',
    'show_password' => 'Show password',
    'hide_password' => 'Hide password',
    'remember_me' => 'Keep me signed in',

    // Passkeys
    'passkey_button' => 'Sign in with a passkey',
    'passkey_loading' => 'Checking passkey...',
    'passkey_confirm_button' => 'Confirm with a passkey',
    'passkey_confirm_loading' => 'Confirming...',
    'or_email' => 'or use email',
    'or_password' => 'or use password',

    // Login
    'login_title' => 'Log in',
    'login_description' => 'Continue your PostgreSQL lessons and SQL Detective cases.',
    'login_submit' => 'Log in',
    'forgot_link' => 'Forgot password?',
    'no_account' => 'New to KyuelKuest?',
    'signup_link' => 'Create an account',

    // Register
    'register_title' => 'Create an account',
    'register_description' => 'Save query progress, streaks, and detective case notes.',
    'register_submit' => 'Create account',
    'has_account' => 'Already have an account?',
    'login_link' => 'Log in',

    // Forgot password
    'forgot_title' => 'Reset password',
    'forgot_description' => 'Enter your email and we will send a reset link.',
    'forgot_submit' => 'Send reset link',
    'return_login_prefix' => 'Remembered it?',
    'return_login_link' => 'Back to log in',

    // Reset password
    'reset_title' => 'Set a new password',
    'reset_submit' => 'Update password',

    // Confirm password
    'confirm_title' => 'Confirm password',
    'confirm_description' => 'Verify it is you before opening security settings.',
    'confirm_submit' => 'Confirm',

    // Two-factor challenge
    'two_factor_title' => 'Two-factor code',
    'two_factor_description' => 'Enter the 6-digit code from your authenticator app.',
    'recovery_title' => 'Recovery code',
    'recovery_description' => 'Enter one of your backup recovery codes.',
    'otp_label' => '6-digit authentication code',
    'otp_digit_label' => 'Digit :number',
    'recovery_label' => 'Recovery code',
    'recovery_placeholder' => 'xxxxx-xxxxx',
    'two_factor_submit' => 'Continue',
    'use_recovery' => 'Use a recovery code instead',
    'use_otp' => 'Use an authenticator code instead',

    // Email verification
    'verify_title' => 'Verify your email',
    'verify_description' => 'Open the link we sent to your inbox to activate your account.',
    'verify_resent' => 'A new verification link has been sent.',
    'verify_resend' => 'Resend link',
    'logout_button' => 'Log out',
];
