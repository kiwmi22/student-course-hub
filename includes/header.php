<?php
/*
|--------------------------------------------------------------------------
| HEADER FILE
|--------------------------------------------------------------------------
| This file is included at the top of every page.
| It contains:
| 1. Small PHP logic to detect the current page
| 2. The opening HTML structure
| 3. The site header
| 4. The main navigation menu
|
| Why use an include file?
| - It avoids repeating the same header on every page.
| - If you change the navigation once here, every page updates.
| - This is a simple and beginner-friendly way to reuse code in PHP.
*/

// session_start() lets us check login status on every page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// basename($_SERVER['PHP_SELF']) returns the current file name, for example: "index.php".
// We use it to decide which navigation link should look active.
$currentPage = basename($_SERVER['PHP_SELF']);

// Work out the base path depending on which folder the current file is in
// Pages inside /pages/ or /admin/ need ../ to get back to root
$currentPath = $_SERVER['PHP_SELF'];
if (strpos($currentPath, '/pages/') !== false || strpos($currentPath, '/admin/') !== false) {
    $depth = '../';
} else {
    $depth = '';
}

/*
|--------------------------------------------------------------------------
| HELPER FUNCTION: isActive
|--------------------------------------------------------------------------
| This function compares:
| - the page name in the menu, for example "index.php"
| - the current page being viewed by the user
|
| If both match, the function returns the CSS class name "active".
| If they do not match, it returns an empty string.
|
| Example:
| isActive('index.php', 'index.php') returns 'active'
| isActive('login.php', 'index.php') returns ''
*/
function isActive($page, $currentPage) {
    return $page === $currentPage ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!--
        The charset tells the browser how to read text.
        UTF-8 supports a very wide range of characters.
    -->
    <meta charset="UTF-8">

    <!--
        This viewport setting is important for responsive design.
        It helps the page fit well on phones, tablets, and desktops.
    -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--
        The page title appears in the browser tab.
        Later, students can make this dynamic if they want.
    -->
    <title>Northgate University — Student Course Hub</title>

    <!--
        This links the shared CSS file.
        Because every page includes header.php, every page gets the same styling.
    -->
    <link rel="stylesheet" href="<?php echo $depth; ?>assets/css/style.css">
</head>
<body>
    <!--
        Accessibility feature:
        This "skip link" lets keyboard users jump directly to the main content.
        It matches the coursework requirement for accessibility support.
    -->
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <!--
        Site header:
        This stays at the top of the page and contains the project title and navigation.
    -->
    <header class="site-header">
        <div class="container header-inner">
            <div>
                <!-- Small label above the site title -->
                <p class="eyebrow">Northgate University</p>

                <!-- Main site title -->
                <h1 class="site-title">
                    <a href="<?php echo $depth; ?>index.php" style="color: inherit; text-decoration: none;">
                        Student Course Hub
                    </a>
                </h1>
            </div>

            <!--
                Main navigation menu:
                aria-label improves accessibility by describing the purpose of this navigation.
            -->
            <nav class="main-nav" aria-label="Main navigation">
                <ul>
                    <!--
                        Each link calls isActive().
                        That function adds the CSS class "active" to the current page.
                    -->
                    <li><a class="<?php echo isActive('index.php', $currentPage); ?>" href="<?php echo $depth; ?>index.php">Home</a></li>
                    <li><a class="<?php echo isActive('programmes.php', $currentPage); ?>" href="<?php echo $depth; ?>pages/programmes.php">Programmes</a></li>
                    <li><a class="<?php echo isActive('modules.php', $currentPage); ?>" href="<?php echo $depth; ?>pages/modules.php">Modules</a></li>
                    <li><a class="<?php echo isActive('staff.php', $currentPage); ?>" href="<?php echo $depth; ?>pages/staff.php">Staff</a></li>
                    <li><a class="<?php echo isActive('interest-form.php', $currentPage); ?>" href="<?php echo $depth; ?>pages/interest-form.php">Register Interest</a></li>
                    <li><a class="<?php echo isActive('withdraw-interest.php', $currentPage); ?>" href="<?php echo $depth; ?>pages/withdraw-interest.php">Withdraw</a></li>

                    <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                        <!-- Admin is logged in - show dashboard and logout -->
                        <li><a class="<?php echo isActive('dashboard.php', $currentPage); ?>" href="<?php echo $depth; ?>admin/dashboard.php">Dashboard</a></li>
                        <li><a href="<?php echo $depth; ?>admin/logout.php">Logout</a></li>
                    <?php else: ?>
                        <!-- Not logged in - show login only -->
                        <li><a class="<?php echo isActive('login.php', $currentPage); ?>" href="<?php echo $depth; ?>admin/login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>