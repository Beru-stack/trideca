Trideca — PUBLIC version (for Google)
=====================================
This is a copy of the class project (trideca-team-project), with SEO added
so it can be hosted publicly and found on Google. Nothing in the pages,
layout or CSS was redesigned.

What changed vs the class version:
- Every page now has a descriptive <title> and meta description using the
  Paystack description: "Trideca is a web app that helps small shops in
  Kenya track their stock and sales..."
- Added sitemap.xml (6 pages) and robots.txt — replace YOUR-SITE-URL in
  both files with your real hosted URL after step 2.
- This README only; the site files are otherwise unchanged.

IMPORTANT — this is the STATIC version:
- The tracker buttons here are a demo; entries do NOT save.
- The working tracker Ben built this morning (data saved) cannot go
  public as-is. Do the static one first.

TO GO PUBLIC:
1. Host free: Netlify Drop (app.netlify.com/drop) — drag this whole
   trideca-public folder in — or GitHub Pages (upload to a repo, turn
   on Pages in Settings). You get a public link like trideca.netlify.app.
2. In sitemap.xml and robots.txt, replace YOUR-SITE-URL with that link.
3. Google Search Console (search.google.com/search-console): add the
   site URL, verify ownership, then URL Inspection > Request Indexing
   for the homepage, and submit the sitemap under Sitemaps.
4. Wait: Google usually indexes a new site in a few days to a few
   weeks. Check with a search for site:trideca.netlify.app (your URL).
5. Optional: buy a domain like trideca.co.ke and point it to Netlify.

STILL PLACEHOLDERS IN THE PAGES (from the class example — fix before
sharing widely): phone 0712 345 678 and hello@trideca.example.
