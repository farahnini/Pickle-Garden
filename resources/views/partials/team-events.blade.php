<section id="team-events">
  <div class="wrap">
    <div class="team-card reveal">
      <div>
        <span class="eyebrow" style="color:var(--lime)">Corporate &amp; group events</span>
        <h2>Your next team event, sorted.</h2>
        <p>Tired of the same bowling, karaoke and dinner circuit? Pickleball is a team activity everyone can actually play: easy to learn, fun, and social by design. Add a proper café and a space that impresses, and you have a team day people talk about afterwards.</p>
        <ul>
          <li>Team bonding sessions with coaching for complete beginners</li>
          <li>Client entertainment in a space that makes an impression</li>
          <li>Company wellness programmes and department days out</li>
          <li>Court hire with food and drinks packages, handled end to end</li>
        </ul>
      </div>
      <div class="team-cta">
        <p class="team-quote">"Where we did something different for the team."</p>
        <p>Enquire about team events by:</p>
        <div class="team-buttons">
          @if($waNumber)
            <a class="btn btn-primary" href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Hi '.$siteName.', I would like to ask about a team event.') }}" target="_blank" rel="noopener">WhatsApp</a>
          @endif
          <a class="btn btn-primary" href="mailto:hello@picklegarden.my?subject={{ rawurlencode('Team event enquiry') }}">Email</a>
        </div>
      </div>
    </div>
  </div>
</section>
