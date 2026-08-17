<?php
/**
 * Corporate homepage content.
 *
 * @package JSCASTA
 */
?>

    <main id="main">
      <section class="corporate-hero section-dark" id="home" aria-labelledby="hero-title">
        <div class="container corporate-hero-grid">
          <div class="corporate-hero-copy reveal">
            <p class="eyebrow">Corporate magician for hire in Sydney</p>
            <h1 id="hero-title">A Sydney corporate magician who gets the room talking.</h1>
            <p class="hero-subhead">
              Interactive strolling magic that creates energy, starts conversations, and
              gives guests a shared experience to remember.
            </p>
            <div class="corporate-cta-row" aria-label="Primary actions">
              <a class="button button-primary" href="#contact">Tell me about your event</a>
              <a class="button button-secondary" href="#how-it-works">See how it works</a>
            </div>
            <p class="cred-line">
              Based in Sydney and available across New South Wales. Interstate and
              international engagements are available by arrangement.
            </p>
          </div>

          <div class="corporate-hero-visual reveal">
            <figure class="corporate-media-placeholder" data-media-slot>
              <div class="corporate-media-frame">
                <img
                  src="<?php echo jscasta_asset_uri( 'images/video-thumbnail.svg' ); ?>"
                  alt="Editorial illustration representing a live JSCASTA performance"
                  fetchpriority="high"
                />
              </div>
              <figcaption>Selected live performance moments</figcaption>
            </figure>
            <div class="corporate-note-card">
              <span>Built around your event</span>
              <strong>Flexible, self-contained, and built around the room.</strong>
              <p>Designed for arrivals, networking, cocktail periods, and transitions.</p>
            </div>
          </div>
        </div>
      </section>

      <section class="corporate-outcome section-light" aria-labelledby="outcome-title">
        <div class="container outcome-grid">
          <div class="section-intro reveal">
            <p class="eyebrow dark">What strolling magic adds</p>
            <h2 id="outcome-title">Create energy, conversation, and memorable shared moments.</h2>
          </div>
          <div class="outcome-copy reveal">
            <p>
              During arrivals, networking, cocktails, and transitions, JSCASTA moves through
              the event creating short, interactive moments for small groups. Guests gather,
              laugh, react, and leave with something natural to talk about.
            </p>
            <p>
              Strolling magic fits naturally into the event schedule and helps the room feel
              warmer, more engaging, and more memorable without requiring a stage, complex
              production, or a captive seated audience.
            </p>
          </div>
        </div>
      </section>

      <section class="contact section-dark" id="contact" aria-labelledby="contact-title">
        <div class="container contact-grid">
          <div class="section-intro reveal">
            <p class="eyebrow">Inquiry</p>
            <h2 id="contact-title">Tell me about your event.</h2>
            <p>
              Share the basic details and JSCASTA will personally review your event and
              respond with the best next step.
            </p>
            <div class="contact-links">
              <span>Prefer email?</span>
              <a href="mailto:booking@jscasta.com">booking@jscasta.com</a>
            </div>
          </div>

          <!-- Not approved for production: mailto submission remains temporary until a real endpoint is connected. -->
          <form
            class="contact-form reveal"
            action="mailto:booking@jscasta.com"
            method="post"
            data-recipient="booking@jscasta.com"
            data-subject="Sydney corporate event inquiry"
            data-success-message="Please complete the message that opens to send your inquiry."
            data-error-message="Please complete the required fields before sending your inquiry."
          >
            <label>
              <span>Name</span>
              <input type="text" name="name" autocomplete="name" required />
            </label>
            <label>
              <span>Email</span>
              <input type="email" name="email" autocomplete="email" required />
            </label>
            <label>
              <span>Phone <small>(optional)</small></span>
              <input type="tel" name="phone" autocomplete="tel" />
            </label>
            <label>
              <span>Company or organization</span>
              <input type="text" name="company" autocomplete="organization" required />
            </label>
            <label>
              <span>Your role <small>(optional)</small></span>
              <input type="text" name="role" autocomplete="organization-title" />
            </label>
            <label>
              <span>Event type</span>
              <select name="event-type" required>
                <option value="">Select one</option>
                <option>Corporate cocktail reception</option>
                <option>Networking event</option>
                <option>Conference</option>
                <option>Awards night</option>
                <option>Client function</option>
                <option>Company celebration</option>
                <option>Other corporate event</option>
              </select>
            </label>
            <label>
              <span>Event date <small>(optional)</small></span>
              <input type="date" name="date" />
            </label>
            <label>
              <span>Event location</span>
              <input
                type="text"
                name="location"
                autocomplete="address-level2"
                placeholder="Sydney, NSW"
                required
              />
            </label>
            <label>
              <span>Estimated guests <small>(optional)</small></span>
              <input type="number" name="guests" min="1" inputmode="numeric" />
            </label>
            <label class="full">
              <span>What should the entertainment help with?</span>
              <textarea
                name="message"
                rows="5"
                required
                placeholder="Tell me about the room, the audience, and what you want guests to feel."
              ></textarea>
            </label>
            <p class="inquiry-expectations full">
              Submitting an inquiry does not reserve the date.<br />
              JSCASTA normally responds personally within approximately 2&ndash;4 working hours.
            </p>
            <button class="button button-primary full" type="submit">Tell me about your event</button>
            <p class="form-note" data-form-note aria-live="polite"></p>
          </form>
        </div>
      </section>

      <section class="corporate-process section-light" id="how-it-works" aria-labelledby="process-title">
        <div class="container">
          <div class="section-intro center reveal">
            <p class="eyebrow dark">How strolling magic works</p>
            <h2 id="process-title">Magic that moves with the event.</h2>
          </div>

          <ol class="process-timeline" aria-label="How strolling magic works">
            <li class="process-step reveal">
              <span class="process-marker" aria-hidden="true">01</span>
              <div>
                <h3>Before the performance</h3>
                <p>
                  JSCASTA confirms the timing, room layout, audience, and any important moments
                  in the run sheet.
                </p>
              </div>
            </li>
            <li class="process-step reveal">
              <span class="process-marker" aria-hidden="true">02</span>
              <div>
                <h3>Magic among the guests</h3>
                <p>
                  He moves between small groups with short, interactive pieces that fit naturally
                  into arrivals, drinks, networking, and conversation.
                </p>
              </div>
            </li>
            <li class="process-step reveal">
              <span class="process-marker" aria-hidden="true">03</span>
              <div>
                <h3>Built around the schedule</h3>
                <p>
                  The performance works around speeches, dinner, awards, and other scheduled
                  moments so the event continues as planned.
                </p>
              </div>
            </li>
          </ol>
        </div>
      </section>

      <section class="corporate-events section-dark" id="events" aria-labelledby="events-title">
        <div class="container corporate-two-column">
          <div class="section-intro reveal">
            <p class="eyebrow">Best-fit events</p>
            <h2 id="events-title">Strolling magic for Sydney corporate events.</h2>
            <p>
              A natural fit for parts of an event where guests are arriving, having a drink,
              networking, or moving between scheduled moments.
            </p>
          </div>
          <div class="event-list reveal" aria-label="Suitable event types">
            <span>Corporate cocktail receptions</span>
            <span>Networking events</span>
            <span>Conferences and trade shows</span>
            <span>Awards nights</span>
            <span>Client functions</span>
            <span>Company celebrations</span>
            <span>Product launches and brand events</span>
            <span>Agency-led activations</span>
          </div>
        </div>
      </section>

      <section class="corporate-benefits section-light" aria-labelledby="benefits-title">
        <div class="container">
          <div class="section-intro center reveal">
            <p class="eyebrow dark">For event organisers</p>
            <h2 id="benefits-title">Simple to integrate. Comfortable for guests.</h2>
          </div>
          <div class="benefit-list">
            <article class="benefit-row reveal">
              <h3>Works around the run sheet</h3>
              <p>
                Useful during arrivals, networking, cocktails, and transitions, with clear start
                and finish times.
              </p>
            </article>
            <article class="benefit-row reveal">
              <h3>Minimal production requirements</h3>
              <p>
                The core format is self-contained and does not require a stage, sound system, or
                lighting setup.
              </p>
            </article>
            <article class="benefit-row reveal">
              <h3>Respectful participation</h3>
              <p>Interaction is warm, voluntary, and suited to a professional audience.</p>
            </article>
            <article class="benefit-row reveal">
              <h3>Professional coordination</h3>
              <p>
                JSCASTA confirms the brief, communicates with venue or production teams when
                needed, and adjusts when timings change.
              </p>
            </article>
          </div>
        </div>
      </section>

      <section class="media-proof proof-merged section-dark" id="credibility" aria-labelledby="credibility-title">
        <div class="container proof-editorial">
          <div class="proof-copy reveal">
            <p class="eyebrow">Credibility</p>
            <h2 id="credibility-title">Experience built across audiences, countries, and platforms.</h2>
            <p>
              JSCASTA has spent more than <strong class="proof-metric">17 years</strong> performing
              for audiences across Latin America, North America, Europe, and Australia.
            </p>
          </div>

          <div class="proof-evidence" aria-label="JSCASTA credibility highlights">
            <article class="proof-evidence-row reveal">
              <h3>International experience</h3>
              <p>
                Performances across <strong class="proof-metric">four continents</strong> and
                <strong class="proof-metric">more than nine countries</strong>.
              </p>
            </article>
            <article class="proof-evidence-row reveal">
              <h3>Brand experience</h3>
              <p>
                Work with <strong class="proof-metric">dozens of brands</strong>, including Google,
                Coca-Cola, Sony Music Entertainment, and Warner Bros. Pictures.
              </p>
            </article>
            <article class="proof-evidence-row reveal">
              <h3>Digital audience</h3>
              <p>
                <strong class="proof-metric">Millions of views</strong> across Instagram, TikTok,
                YouTube, and Facebook.
              </p>
            </article>
            <article class="proof-evidence-row reveal">
              <h3>Professional background</h3>
              <p>
                Degree in psychology and graduate of the Chavez Studio of Magic in Los Angeles.
              </p>
            </article>
          </div>
        </div>
      </section>

      <section class="corporate-engagements section-light" id="engagements" aria-labelledby="engagements-title">
        <div class="container">
          <div class="section-intro center reveal">
            <p class="eyebrow dark">Ways it can fit your event</p>
            <h2 id="engagements-title">A format that fits the room and the schedule.</h2>
            <p>
              These options are a practical starting point. JSCASTA will recommend the most
              suitable format after personally reviewing your event.
            </p>
          </div>

          <div class="process-grid">
            <article class="process-card reveal">
              <span>Focused engagement</span>
              <h3>60 minutes</h3>
              <p>
                A defined period of strolling magic for smaller events, arrivals, cocktail
                periods, or short networking windows.
              </p>
            </article>
            <article class="process-card reveal">
              <span>Extended reach</span>
              <h3>90 minutes</h3>
              <p>
                More time to reach guests across larger receptions, conferences, awards
                nights, and events where interaction is a central goal.
              </p>
            </article>
            <article class="process-card reveal">
              <span>Tailored to the brief</span>
              <h3>Custom or extended</h3>
              <p>
                For longer events, multiple performance periods, featured moments, brand
                integration, travel, or schedules requiring additional planning.
              </p>
            </article>
          </div>

          <p class="engagement-note reveal">
            You do not need to choose a format before inquiring. No prices or package selection
            are required on the inquiry form.
          </p>
        </div>
      </section>

      <section class="about section-light" id="about" aria-labelledby="about-title">
        <div class="container about-grid">
          <div class="portrait-frame reveal">
            <img
              src="<?php echo jscasta_asset_uri( 'images/about-portrait.svg' ); ?>"
              alt="Editorial portrait artwork of JSCASTA"
              loading="lazy"
            />
          </div>

          <div class="about-copy reveal">
            <p class="eyebrow dark">About JSCASTA</p>
            <h2 id="about-title">A personal approach to close-up magic.</h2>
            <p>
              Juan Sebasti&aacute;n Casta&ntilde;eda is the magician behind JSCASTA. He combines
              close-up magic, humour, storytelling, and a background in psychology with more than
              17 years of live performance experience.
            </p>
            <p>
              He has performed across Latin America, North America, Europe, and Australia, in
              English and Spanish. His work also reaches an international online audience through
              Instagram, TikTok, YouTube, and Facebook.
            </p>

            <div class="button-row">
              <a class="button button-primary" href="#contact">Tell me about your event</a>
              <a class="button button-secondary" href="<?php echo esc_url( home_url( '/experiences/' ) ); ?>">Explore more work</a>
            </div>
          </div>
        </div>
      </section>

      <section class="corporate-faq section-dark" id="faq" aria-labelledby="faq-title">
        <div class="container corporate-two-column">
          <div class="section-intro reveal">
            <p class="eyebrow">FAQ</p>
            <h2 id="faq-title">A few practical details.</h2>
          </div>
          <div class="faq-list reveal">
            <details>
              <summary>Where does strolling magic fit in the event schedule?</summary>
              <p>
                It works especially well during arrivals, pre-dinner drinks, networking sessions,
                cocktail receptions, and transitions. JSCASTA will recommend the timing after
                reviewing your run sheet.
              </p>
            </details>
            <details>
              <summary>Will guests be put on the spot?</summary>
              <p>
                Participation is invitational and respectful. JSCASTA approaches groups naturally
                and adjusts to the interest and tone of each audience.
              </p>
            </details>
            <details>
              <summary>Does the venue need to provide any equipment?</summary>
              <p>
                The core strolling format is self-contained and normally requires no stage, sound
                system, or dedicated lighting.
              </p>
            </details>
            <details>
              <summary>Can it work for a large guest list?</summary>
              <p>
                Strolling magic is performed for small groups throughout the room. The recommended
                performance length depends on the guest count, room layout, and how people will
                move through the event.
              </p>
            </details>
            <details>
              <summary>What happens if the schedule changes?</summary>
              <p>
                JSCASTA coordinates with the organiser and adjusts around speeches, service,
                awards, and other live changes where practical.
              </p>
            </details>
          </div>
        </div>
      </section>
    </main>
