<?php
// Start a new session or resume the existing one.
// This is required for storing state and user data.
session_start();

/**
 * Core PHP script for LinkedIn login using OpenID Connect.
 *
 * This file handles the entire process:
 * 1. Displaying the login button.
 * 2. Redirecting to LinkedIn for user authorization.
 * 3. Handling the callback from LinkedIn to exchange the code for an access token.
 * 4. Fetching the user's profile and email using the correct /v2/userinfo endpoint.
 * 5. Managing a simple user session.
 */

// --- CONFIGURATION ---
// IMPORTANT: Replace these with your actual LinkedIn app credentials.
// The redirect URI MUST match what is configured in your LinkedIn application settings.
$client_id = '86do2ryoes9cce';
$client_secret = 'WPL_AP1.40CX39g3qqkVt1X3.GNiY8A==';
// The URL of THIS SCRIPT.
$redirect_uri = 'https://seoanalyst.in/seoanalyst/linkedin-login.php'; 

// --- FUNCTIONS ---

/**
 * Exchanges the authorization code for an access token.
 *
 * @param string $code The authorization code received from LinkedIn.
 * @return string|false The access token on success, false on failure.
 */
function get_access_token($code) {
    global $client_id, $client_secret, $redirect_uri;
    
    $url = 'https://www.linkedin.com/oauth/v2/accessToken';
    $post_data = http_build_query([
        'grant_type' => 'authorization_code',
        'code' => $code,
        'redirect_uri' => $redirect_uri,
        'client_id' => $client_id,
        'client_secret' => $client_secret
    ]);

    // Initialize cURL session
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded'
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    // Check for cURL errors
    if (curl_errno($ch)) {
        error_log('cURL Error: ' . curl_error($ch));
        return false;
    }
    
    curl_close($ch);

    // Decode the JSON response
    $data = json_decode($response, true);

    // Check if the response was successful
    if ($http_code != 200 || isset($data['error'])) {
        $error_description = $data['error_description'] ?? 'No description provided.';
        error_log("LinkedIn Access Token Error (HTTP: {$http_code}): {$error_description}");
        return false;
    }

    return $data['access_token'] ?? false;
}

/**
 * Fetches the user's profile and email from the new /v2/userinfo endpoint.
 * This is the correct method for OpenID Connect.
 *
 * @param string $access_token The access token for API calls.
 * @return array|false An array of user info on success, false on failure.
 */
function get_user_info($access_token) {
    // Correct endpoint for OpenID Connect user info
    $url = 'https://api.linkedin.com/v2/userinfo';
    
    // Initialize cURL session
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $access_token
    ]);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    // Check for cURL errors
    if (curl_errno($ch)) {
        error_log('cURL Error: ' . curl_error($ch));
        return false;
    }
    
    curl_close($ch);

    // Decode the JSON response
    $user_data = json_decode($response, true);

    // Check if the response was successful and contains the user's ID
    if ($http_code != 200 || !isset($user_data['sub'])) {
        error_log('LinkedIn UserInfo Fetch Error: ' . ($user_data['message'] ?? 'Unknown error.'));
        return false;
    }
    
    return [
        'id' => $user_data['sub'], // 'sub' is the unique user ID in OpenID Connect
        'firstName' => $user_data['given_name'] ?? '',
        'lastName' => $user_data['family_name'] ?? '',
        'emailAddress' => $user_data['email'] ?? ''
    ];
}

/**
 * Handles the login/registration of the user and redirects.
 * In a real application, this would involve database operations.
 * Here, we just set a session variable.
 *
 * @param array $user_info The user data from LinkedIn.
 */
function login_user($user_info) {
    // This is a simple session-based "login".
    // In a production app, you would verify the email against your database
    // and create a user account if one does not exist.
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_info'] = $user_info;

    // Redirect to the same page without the GET parameters to avoid re-running the login logic.
    header('Location: ' . $GLOBALS['redirect_uri']);
    exit;
}

// --- MAIN LOGIC ---

// Check if a user is already logged in
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    $user_info = $_SESSION['user_info'];
    // Display logged-in user info
    echo "<h1>Welcome, " . htmlspecialchars($user_info['firstName']) . "!</h1>";
    echo "<p>You are logged in with email: " . htmlspecialchars($user_info['emailAddress']) . "</p>";
    echo '<a href="?logout=true">Logout</a>';
    
    // Handle logout request
    if (isset($_GET['logout'])) {
        session_unset();
        session_destroy();
        header('Location: ' . $redirect_uri);
        exit;
    }
    
    // Stop script execution here as the user is logged in
    return;
}

// Check for the callback from LinkedIn containing the authorization code
if (isset($_GET['code'])) {
    // Verify state to prevent CSRF attacks
    if (!isset($_GET['state']) || !isset($_SESSION['linkedin_state']) || $_GET['state'] !== $_SESSION['linkedin_state']) {
        error_log('CSRF attack detected: State mismatch.');
        echo 'Login failed: Invalid state. Please try again.';
        exit;
    }
    unset($_SESSION['linkedin_state']); // State has been used, destroy it

    $code = $_GET['code'];
    $access_token = get_access_token($code);
    if ($access_token) {
        $user_info = get_user_info($access_token);
        // The original code had a die() statement here for debugging.
        // It has been removed to allow the script to continue.
        if ($user_info) {
            login_user($user_info);
        } else {
            echo "Failed to retrieve user information from LinkedIn.";
        }
    } else {
        echo "Failed to get access token from LinkedIn.";
    }
} else {
    // Display the login button
    
    // Generate and store a unique state for CSRF protection
    $state = bin2hex(random_bytes(16));
    $_SESSION['linkedin_state'] = $state;

    $params = [
        'response_type' => 'code',
        'client_id' => $client_id,
        'redirect_uri' => $redirect_uri,
        'state' => $state,
        'scope' => 'openid profile email'
    ];
    
    $url = 'https://www.linkedin.com/oauth/v2/authorization?' . http_build_query($params);

    // This is the HTML for your login page.
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login with LinkedIn</title>
        <style>
            body { font-family: sans-serif; text-align: center; padding-top: 50px; }
            .login-button {
                display: inline-block;
                padding: 10px 20px;
                background-color: #0077b5;
                color: white;
                text-decoration: none;
                border-radius: 5px;
            }
        </style>
    </head>
    <body>
        <h1>Login with LinkedIn</h1>
        <a class="login-button" href="<?php echo htmlspecialchars($url); ?>">
            Login with LinkedIn
        </a>
    </body>
    </html>
    <?php
}
