<?php
/**
 * Title: Home: Next week's flowers are still growing.
 * Slug: anther/home-cta
 * Categories: anther
 */
?>
<!-- wp:html -->
<!-- Closing CTA --><section class="section band-delph cta" aria-labelledby="cta-title">
      <div class="wrap cta__in">
        <div>
          <h2 id="cta-title">Next week's flowers are <em>still growing.</em></h2>
          <p>Subscribe by Sunday night and your first box arrives Wednesday. Skip any week, cancel any time.</p>
          <div class="btn-row">
            <a class="btn btn--pollen" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">Start a subscription <span class="arrow" aria-hidden="true">&rarr;</span></a>
            <a class="btn btn--ghost-light" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Meet the studio</a>
          </div>
        </div>
        <img class="cta__art" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/dahlia.svg' ) ); ?>" alt="" width="220" height="330">
      </div>
    </section>
<!-- /wp:html -->
