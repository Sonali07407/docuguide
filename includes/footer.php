</main>

<?php
// resolve links correctly from /admin/ pages too
$fbase = (str_contains($_SERVER['PHP_SELF'], '/admin/') || str_contains($_SERVER['PHP_SELF'], '\\admin\\')) ? '../' : '';
?>

<!-- ============ FOOTER ============ -->
<footer class="site" id="contact">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <div class="brand-f">
          <b><span style="color:#fff">Docu</span><span>Guide</span></b>
        </div>
        <p style="max-width:320px; line-height:1.7;">
          Your trusted source for government document information.
          We explain who can apply, which proofs you need, and where to apply &mdash;
          with direct links to official portals.
        </p>
        <p style="margin-top:14px; color:#8fa3c8; font-size:13px;">
          Note: Guidance only. We are not a government website.
        </p>
      </div>
      <div>
        <h4>Documents</h4>
        <a href="<?= $fbase ?>category.php?id=1">Identity Documents</a>
        <a href="<?= $fbase ?>category.php?id=2">Property Documents</a>
        <a href="<?= $fbase ?>category.php?id=3">Vehicle Documents</a>
        <a href="<?= $fbase ?>category.php?id=4">Business Documents</a>
        <a href="<?= $fbase ?>category.php?id=5">Health Documents</a>
        <a href="<?= $fbase ?>category.php?id=6">Education Documents</a>
      </div>
      <div>
        <h4>Modules</h4>
        <a href="<?= $fbase ?>eligibility.php">Eligibility Checker</a>
        <a href="<?= $fbase ?>index.php#guides">Document Checklist</a>
        <a href="<?= $fbase ?>feedback.php">Feedback</a>
        <a href="<?= $fbase ?>admin/login.php">Admin Panel</a>
      </div>
      <div>
        <h4>Official Portals</h4>
        <a href="https://uidai.gov.in" target="_blank" rel="noopener">UIDAI (Aadhaar) &#8599;</a>
        <a href="https://www.passportindia.gov.in" target="_blank" rel="noopener">Passport Seva &#8599;</a>
        <a href="https://parivahan.gov.in" target="_blank" rel="noopener">Parivahan &#8599;</a>
        <a href="https://www.gst.gov.in" target="_blank" rel="noopener">GST Portal &#8599;</a>
      </div>
    </div>
    <div class="bottom">
      <span>&copy; 2026 DocuGuide &mdash; Smart Official Document Information Portal</span>
      <span class="names">Shifa Shaikh &amp; Sonali Surwade &middot; MCA First Year C &middot; ASM IBMR, Chinchwad &middot; 2026&ndash;27</span>
    </div>
  </div>
</footer>

</body>
</html>
