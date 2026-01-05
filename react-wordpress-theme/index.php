<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <div id="react-app">
        <!-- React app will be mounted here -->
        <div style="display: flex; justify-content: center; align-items: center; height: 100vh;">
            <p>Loading React application...</p>
        </div>
    </div>

    <?php wp_footer(); ?>
</body>
</html>