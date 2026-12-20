<?php
/**
 * Title: Write to the studio: Anther Flower Studio: Rather just see the flowers?
 * Slug: anther/contact-cta
 * Categories: anther
 */
?>
<!-- wp:html -->
<section class="section band-delph cta" aria-labelledby="cta-title">
      <div class="wrap cta__in">
        <div>
          <h2 id="cta-title">Rather just <em>see the flowers?</em></h2>
          <p>Read this week's market report, then pick a size. Your first box arrives on Wednesday.</p>
          <div class="btn-row">
            <a class="btn btn--pollen" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">See subscriptions <span class="arrow" aria-hidden="true">&rarr;</span></a>
            <a class="btn btn--ghost-light" href="<?php echo esc_url( home_url( '/' ) ); ?>#season">This week's stems</a>
          </div>
        </div>
        <img class="cta__art" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/dahlia.svg' ) ); ?>" alt="" width="220" height="330">
      </div>
    </section>
<!-- /wp:html -->
