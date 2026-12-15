<?php
/* ============================================================
   * Zoho page — test address /zoho-test/ (for approval)
   Shows zoho-implementation.php here, with noindex and no canonical, so
   Google leaves it alone. It is not linked from the menu, footer, CRM page
   or sitemap. /zoho-implementation/ itself answers 404 until
   data/zoho/zoho.php has 'live' => true.

   After approval: set 'live' => true, turn the Zoho links back on
   (data/shared/services.php, data/crm/crm.php, sitemap.xml) and delete
   this file.
   ============================================================ */
$zoho_test = true;
require __DIR__ . '/zoho-implementation.php';
