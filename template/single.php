<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title><?php bloginfo('name') ?></title>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=0" />
        <link rel="shortcut icon" type="image/x-icon" href="<?php echo plugin_dir_url( __FILE__ ) ?>img/favicon.ico">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black">
        <meta name="format-detection" content="telephone=no">
        <link rel="stylesheet" type="text/css" href="<?php echo plugin_dir_url( __FILE__ ) ?>css/style.css">
        <link rel="stylesheet" type="text/css" href="<?php echo plugin_dir_url( __FILE__ ) ?>css/article.css">
    </head>
    <body>
    <?php while (have_posts()) : the_post(); ?>
        
    <?php endwhile; ?>
    </body>
</html>