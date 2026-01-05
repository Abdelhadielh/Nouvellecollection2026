<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    
    <div id="react-app-container">
        <!-- React app will be mounted here -->
        <div id="root"></div>
        
        <!-- Fallback content if React app fails to load -->
        <noscript>
            <div style="padding: 50px; text-align: center;">
                <h2>JavaScript Required</h2>
                <p>This application requires JavaScript to run properly.</p>
            </div>
        </noscript>
    </div>
    
    <?php wp_footer(); ?>
</body>
</html>