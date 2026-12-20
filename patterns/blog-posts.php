<?php
/**
 * Title: The journal: notes from Anther Flower Studio: Latest posts
 * Slug: anther/blog-posts
 * Categories: anther
 */
?>
<!-- wp:group {"tagName":"section","className":"section section\u002d\u002dflush","ariaLabel":"Latest posts"} -->
<section class="wp-block-group section section--flush" aria-label="Latest posts"><!-- wp:query {"queryId":1,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"wrap"} -->
<div class="wp-block-query wrap"><!-- wp:heading {"className":"visually-hidden"} -->
<h2 class="wp-block-heading visually-hidden" id="posts-title">Latest posts</h2>
<!-- /wp:heading -->

<!-- wp:post-template {"className":"posts"} -->
<!-- wp:html -->
<article class="post-card">
              <figure class="post-card__photo"><img src="{theme:post:cover}" alt="{theme:post:alt}" width="400" height="500" loading="lazy"></figure>
              <p class="post-card__meta"><span class="post-card__dept">From the cutting room</span><span>{theme:post:date}</span></p>
              <h3 class="post-card__title"><a href="{theme:post:url}">{theme:post:title}</a></h3>
              <p class="post-card__excerpt">{theme:post:description}</p>
            </article>
<!-- /wp:html -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"pagination"} -->
<!-- wp:query-pagination-previous {"label":"\u0026larr; Newer notes","className":"pagination__edge"} /-->

<!-- wp:query-pagination-next {"label":"Older notes \u0026rarr;","className":"pagination__edge pagination__edge\u002d\u002dolder"} /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
