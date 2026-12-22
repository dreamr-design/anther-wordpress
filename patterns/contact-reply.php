<?php
/**
 * Title: Write to the studio: Anther Flower Studio: Dear Anther,
 * Slug: anther/contact-reply
 * Categories: anther
 */
?>
<!-- wp:html -->
<section class="section section--flush" aria-labelledby="reply-title">
      <div class="wrap contact">
        <div>
          <p class="cutline label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M8.5 7.5 20 17M8.5 16.5 20 7"/></svg>
            Fill in, cut along the line, send
          </p>
          <form class="reply" aria-labelledby="reply-title" data-slapform-success="Your letter is on the bench. One of us will write back within two working days, usually sooner if the flowers are quiet." action="{theme:if:slapform_form_id}https://api.slapform.com/{theme:config:slapform_form_id}{theme:endif}" method="POST" data-slapform>
<input class="slap-honey" type="text" name="slap_honey" tabindex="-1" autocomplete="off" aria-hidden="true">
            <p class="reply__stamp" aria-hidden="true">Reply<br>paid<small>No. 39</small></p>
            <p class="plan__no">Reply card</p>
            <h2 id="reply-title">Dear <em>Anther,</em></h2>
            <div class="field-row">
              <div class="field">
                <label for="contact-name">Your name</label>
                <input id="contact-name" name="name" type="text" autocomplete="name" required>
              </div>
              <div class="field">
                <label for="contact-email">Your email</label>
                <input id="contact-email" name="email" type="email" autocomplete="email" required placeholder="you@example.com">
              </div>
            </div>
            <div class="field">
              <label for="contact-message">Your letter</label>
              <textarea id="contact-message" name="message" rows="7" required placeholder="We are getting married on 17 October 2027 at the Fairmount boathouse. Could you tell us what will be growing?"></textarea>
            </div>
            <button class="btn" type="submit">Send the letter <span class="arrow" aria-hidden="true">&rarr;</span></button>
            <p class="form-status" role="status"></p>
          </form>
        </div>

        <aside class="visit" aria-labelledby="visit-title">
          <figure class="visit__photo">
            <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/story-stall.jpg' ) ); ?>" alt="A flower stall on a stone street: roses and spray roses in wicker baskets and white crates, heather in pots, and a chalkboard price list" width="1600" height="1068" loading="lazy">
          </figure>
          <h2 id="visit-title">Find <em>the studio.</em></h2>
          <dl class="visit__list">
            <div><dt>Studio</dt><dd>The old Keystone print works, 1140 Coral Street, Kensington, Philadelphia 19125. The green door on the loading dock.</dd></div>
            <div><dt>Hours</dt><dd>Tuesday to Saturday, 9am to 6pm. Sundays are workshops only.</dd></div>
            <div><dt>Telephone</dt><dd><a href="tel:+12155550139">(215) 555-0139</a>, answered at the bench</dd></div>
            <div><dt>Email</dt><dd><a href="mailto:support@dreamrdesign.com">support@dreamrdesign.com</a></dd></div>
            <div><dt>Deliveries</dt><dd>Every Wednesday, 8am to 2pm, within twelve miles of the studio.</dd></div>
          </dl>
        </aside>
      </div>
    </section>
<!-- /wp:html -->
