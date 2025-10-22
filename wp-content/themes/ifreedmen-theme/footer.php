<?php
/**
 * The footer template
 * 
 * @package iFreedmen_Theme
 */
?>

    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="site-info">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?> - Powered by <a href="https://ifreedmen.website">iFreedmen Creative Suites</a></p>
            </div>
            
            <nav class="footer-navigation">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'menu_id'        => 'footer-menu',
                ));
                ?>
            </nav>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
