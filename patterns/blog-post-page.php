<?php
/**
 * Title: A journal note: Anther Flower Studio: blog-post-page
 * Slug: anther/blog-post-page
 * Categories: anther
 */
?>
<!-- wp:group {"tagName":"article","className":"post","ariaLabel":"{theme:post:title}"} -->
<article class="wp-block-group post" aria-label="{theme:post:title}"><!-- wp:html -->
<header class="pagehead wrap post__head">
        <div class="runhead"><span>Anther Weekly, No. 39</span><span>The journal</span><span>p. 27</span></div>
        <p class="kicker">From the cutting room</p>
        <h1 id="page-title">{theme:post:title}</h1>
        <p class="lede post__deck">{theme:post:description}</p>
        <p class="post__meta"><span>Anther Weekly</span><span>{theme:post:date}</span><span>Coral Street, Kensington</span></p>
      </header>

      <figure class="post__lead wrap">
        <img src="{theme:post:cover}" alt="{theme:post:alt}" width="400" height="500">
      </figure>
<!-- /wp:html -->

<!-- wp:group {"className":"wrap"} -->
<div class="wp-block-group wrap"><!-- wp:post-content {"className":"post-body"} /-->

<!-- wp:paragraph {"className":"post__back"} -->
<p class="post__back"><a class="textlink" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><span aria-hidden="true">&larr;</span> Back to the journal</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
