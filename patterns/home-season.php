<?php
/**
 * Title: Home: The market report.
 * Slug: anther/home-season
 * Categories: anther
 */
?>
<!-- wp:html -->
<!-- In season this week --><section class="section" id="season" aria-labelledby="season-title">
      <div class="wrap">
        <div class="runhead"><span>Anther Weekly, No. 39</span><span>In season</span><span>p. 04</span></div>
        <div class="market">
          <figure class="market__photo" id="stem-photo">
            <img class="is-active" data-stem="0" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/stem-dahlia.jpg' ) ); ?>" alt="A single blush and cream dahlia head, every petal cupped, on a black ground" width="1600" height="1600">
            <img data-stem="1" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/stem-hydrangea.jpg' ) ); ?>" alt="Dense heads of deep blue hydrangea filling the frame" width="1600" height="1067" loading="lazy">
            <img data-stem="2" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/stem-rose.jpg' ) ); ?>" alt="A mass of soft pink, fully open garden roses" width="1100" height="1956" loading="lazy">
            <img data-stem="3" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/stem-sunflower.jpg' ) ); ?>" alt="A tall sunflower facing the camera above a field of sunflowers" width="1200" height="1800" loading="lazy">
            <figcaption>Cut Monday, 28 Sep</figcaption>
          </figure>
          <div>
            <p class="kicker">In season this week</p>
            <h2 id="season-title">The market <em>report.</em></h2>
            <p class="lede muted">What the farms cut this Monday, where it came from, and how long it will last in your kitchen. Tap a stem to see it.</p>
            <ul class="stems">
              <li><button class="stem" type="button" aria-pressed="true" aria-controls="stem-photo" data-stem="0"><span class="stem__n">01</span><span class="stem__name">Dahlia <em>'Café au Lait'</em></span><span class="stem__mi">38 mi</span><span class="stem__meta">Hollowbrook Farm, Chester County. Vase life 5 to 6 days. At its peak until the first frost.</span></button></li>
              <li><button class="stem" type="button" aria-pressed="false" aria-controls="stem-photo" data-stem="1"><span class="stem__n">02</span><span class="stem__name">Hydrangea <em>antique blue</em></span><span class="stem__mi">22 mi</span><span class="stem__meta">Two Rivers Flower Co., Bucks County. Vase life 8 to 10 days. Dries beautifully after.</span></button></li>
              <li><button class="stem" type="button" aria-pressed="false" aria-controls="stem-photo" data-stem="2"><span class="stem__n">03</span><span class="stem__name">Garden rose <em>second flush</em></span><span class="stem__mi">51 mi</span><span class="stem__meta">Larkspur Lane, Lancaster. Vase life 4 to 5 days. Opens fully in a day and smells of tea.</span></button></li>
              <li><button class="stem" type="button" aria-pressed="false" aria-controls="stem-photo" data-stem="3"><span class="stem__n">04</span><span class="stem__name">Sunflower <em>'Procut Plum'</em></span><span class="stem__mi">14 mi</span><span class="stem__meta">Mill Creek Growers, South Jersey. Vase life 7 to 9 days. Last cut of the year next week.</span></button></li>
            </ul>
            <a class="textlink" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">Get them in this Wednesday's box &rarr;</a>
          </div>
        </div>
      </div>
    </section>
<!-- /wp:html -->
