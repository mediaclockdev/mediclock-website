/* ============================================================
   crm.js — CRM Implementation & Integration (crm-implementation.php)
   Everything shared (scroll progress, reveal on scroll, "Our process",
   the enquiry form) runs from home-new.js, and the FAQ from main.js.
   This only adds what the platform cards need.
   ============================================================ */
(function () {
  const page = document.querySelector(".crm-page");
  if (!page) return;

  /* * Platform buttons — jump to the enquiry form and note the platform in
     the lead's "interest", so the team email says which one they picked */
  (function () {
    const interest = page.querySelector('#hnContactForm [name="interest"]');
    if (!interest) return;
    page.querySelectorAll("[data-crm-platform]").forEach((link) =>
      link.addEventListener("click", () => (interest.value = link.dataset.crmPlatform)),
    );
  })();
})();
