<?php
/* ============================================================
   * Mobile App Development Perth — advertisement landing page
   Paid traffic only, and noindex. The page itself lives in
   includes/landing-v2/page.php (the v2 design, tested first on
   /mobile-adv-test/); this file just says which city it is.

   The original design is backed up in backup/ads-original/ (not served;
   see backup/README.md) and in git tag ads-v1-backup.
   To go back to it: change landing-v2/page.php to landing/page.php below.
   ============================================================ */
$lp_city = 'perth';
require __DIR__ . '/includes/landing-v2/page.php';
