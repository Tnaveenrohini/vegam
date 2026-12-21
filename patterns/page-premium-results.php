<?php
/**
 * Title: Premium: Exam results (Result Hub)
 * Slug: vegam/page-premium-results
 * Categories: vegam-pages
 * Keywords: premium, exam results
 * Description: Violet gradient, glass search box for hall ticket number, boards grid, live results table.
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package Vegam
 */
?>
<!-- wp:group {"align":"full","className":"vg-site vg-p2","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull vg-site vg-p2" style="margin-top:0;margin-bottom:0"><!-- wp:html -->
<section class="hero">
  <span class="tag">Sample · Results live today</span>
  <h2>Check your result in 10 seconds</h2>
  <p>SSC, Inter, degree and entrance exam results, with marks memo download.</p>
  <div class="glass">
    <div><label>Exam</label><div class="field">Inter 2nd year (sample)</div></div>
    <div><label>Hall ticket number</label><div class="field">Enter your number</div></div>
    <a href="#" class="btn">Get result</a>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="sec">
  <div class="sh"><h3>Choose your board</h3><a href="#">All boards →</a></div>
  <div class="boards">
    <div style="--bg2:#fff1e6;--fg2:#9a4a00"><span class="it"><svg class="vi " viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3z" fill="currentColor" opacity=".18"/><path d="M5 17V4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3 3 3 0 0 1 3-3h11M9 8h6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>SSC 10th</div>
    <div style="--bg2:#eef2ff;--fg2:#3730a3"><span class="it"><svg class="vi " viewBox="0 0 24 24" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5z" fill="currentColor" opacity=".18"/><path d="M2 9l10-5 10 5-10 5zM6 11v5c3 2.5 9 2.5 12 0v-5M22 9v5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Inter</div>
    <div style="--bg2:#ecfdf5;--fg2:#047857"><span class="it"><svg class="vi " viewBox="0 0 24 24" aria-hidden="true"><path d="M6 20l4.5-9V4h3v7L18 20z" fill="currentColor" opacity=".18"/><path d="M9 4h6M10.5 4v7L6 20h12l-4.5-9V4M8 15h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>EAMCET</div>
    <div style="--bg2:#fdf2f8;--fg2:#a21caf"><span class="it"><svg class="vi " viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v12H3z" fill="currentColor" opacity=".18"/><path d="M3 4h18v12H3zM7 20l3-4M17 20l-3-4M7 8h6M7 11h10" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>TET</div>
    <div style="--bg2:#f0f9ff;--fg2:#0369a1"><span class="it"><svg class="vi " viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4h10v5a5 5 0 0 1-10 0z" fill="currentColor" opacity=".18"/><path d="M7 4h10v5a5 5 0 0 1-10 0zM7 6H4a3 3 0 0 0 3 4M17 6h3a3 3 0 0 1-3 4M12 14v3M8 20h8M9 20l1-3h4l1 3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Degree</div>
    <div style="--bg2:#fefce8;--fg2:#a16207"><span class="it"><svg class="vi " viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4a5 5 0 0 0 5 7l-9 9-3-3 9-9a5 5 0 0 0-2-4z" fill="currentColor" opacity=".18"/><path d="M15 3a5 5 0 0 0 6 6l-2.5-.5-3 3-11 11-3-3 11-11 3-3z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Polytechnic</div>
  </div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="sec" style="padding-top:0">
  <div class="sh"><h3>Latest results</h3><a href="#">View all →</a></div>
  <table class="tbl">
    <thead><tr><th>Exam</th><th class="hide">Date</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <tr><td><b>Inter 2nd year</b></td><td class="hide">21 Dec</td><td><span class="live">Live</span></td><td><a href="#" class="chk">Check</a></td></tr>
      <tr><td><b>Degree 3rd sem</b></td><td class="hide">20 Dec</td><td><span class="live">Live</span></td><td><a href="#" class="chk">Check</a></td></tr>
      <tr><td><b>TET Paper 1</b></td><td class="hide">Expected</td><td><span class="soon">Soon</span></td><td><a href="#" class="chk">Notify</a></td></tr>
    </tbody>
  </table>
  <p class="sample">Sample data. Link each row to the official result page.</p>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section class="sec" style="padding-top:0">
  <div class="sh"><h3>How to check</h3></div>
  <div class="steps">
    <div><i>1</i><div><b>Pick your exam</b><br><small>Choose the board and year.</small></div></div>
    <div><i>2</i><div><b>Enter hall ticket</b><br><small>As printed on your hall ticket.</small></div></div>
    <div><i>3</i><div><b>Download memo</b><br><small>Save the PDF or take a screenshot.</small></div></div>
  </div>
</section>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
