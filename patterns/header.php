<?php
/**
 * Title: Header
 * Slug: anther/header
 * Categories: anther
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:html -->
<a class="skip" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="wrap site-header__in">
      <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Anther Flower Studio, home">
        <span class="logo__word">Anther</span><span class="logo__sub">Flower studio</span>
      </a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">Menu <span aria-hidden="true">+</span></button>
      <nav class="nav" id="site-nav" aria-label="Main">
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"{theme:current:/}>This week</a></li>
          <li><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"{theme:current:/pricing/}>Subscriptions</a></li>
          <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"{theme:current:/about/}>The studio</a></li>
          <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"{theme:current:/blog/}>Journal</a></li>
          <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"{theme:current:/contact/}>Contact</a></li>
        </ul>
        <a class="btn" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>#plans">Subscribe <span class="arrow" aria-hidden="true">&rarr;</span></a>
      </nav>
    </div>
  </header>
<!-- /wp:html -->
