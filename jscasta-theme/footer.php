<?php
/**
 * Theme footer.
 *
 * @package JSCASTA
 */
?>
    <footer class="site-footer section-dark">
      <div class="container footer-grid">
        <div>
          <a class="footer-brand" href="<?php echo esc_url( home_url( '/#home' ) ); ?>">JSCASTA</a>
          <p><?php esc_html_e( 'Interactive strolling magic for Sydney corporate events.', 'jscasta' ); ?></p>
        </div>

        <nav aria-label="<?php esc_attr_e( 'Footer navigation', 'jscasta' ); ?>">
          <a href="<?php echo esc_url( home_url( '/#home' ) ); ?>"><?php esc_html_e( 'Home', 'jscasta' ); ?></a>
          <a href="<?php echo esc_url( home_url( '/#how-it-works' ) ); ?>"><?php esc_html_e( 'How it works', 'jscasta' ); ?></a>
          <a href="<?php echo esc_url( home_url( '/#events' ) ); ?>"><?php esc_html_e( 'Events', 'jscasta' ); ?></a>
          <a href="<?php echo esc_url( home_url( '/#credibility' ) ); ?>"><?php esc_html_e( 'Proof', 'jscasta' ); ?></a>
          <a href="<?php echo esc_url( home_url( '/experiences/' ) ); ?>"><?php esc_html_e( 'More work', 'jscasta' ); ?></a>
          <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'jscasta' ); ?></a>
        </nav>

        <div class="footer-socials" aria-label="<?php esc_attr_e( 'Social links', 'jscasta' ); ?>">
          <a href="https://www.instagram.com/jscasta/" target="_blank" rel="noreferrer">Instagram</a>
          <a href="https://www.tiktok.com/@jscasta" target="_blank" rel="noreferrer">TikTok</a>
          <a href="https://www.youtube.com/@jscasta" target="_blank" rel="noreferrer">YouTube</a>
        </div>
      </div>

      <?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
        <div class="container footer-widgets">
          <?php dynamic_sidebar( 'footer-widgets' ); ?>
        </div>
      <?php endif; ?>

      <p class="copyright">
        <?php
        printf(
        	esc_html__( '%1$s JSCASTA. All rights reserved.', 'jscasta' ),
        	esc_html( gmdate( 'Y' ) )
        );
        ?>
      </p>
    </footer>

    <?php wp_footer(); ?>
  </body>
</html>
