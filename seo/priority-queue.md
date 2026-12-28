# Priority queue for REFRESH and STRENGTHEN runs (set 2026-11-18)

Built from Google Search Console, 28 days to 2026-11-14. The routine works from the TOP open row that is not
in its 14-day cooldown. For the target query, read that page's rows in the GSC page x query data and apply the
playbook's selection rules (5+ impressions, buyer intent, hard blocklist). If the page has no qualifying query,
use the page's own main keyword from its H1. Mark a row `done YYYY-MM-DD` after the run and leave it in place.
Re-rank the queue every 4 weeks from fresh GSC data.

Why this order: pages already at positions 5 to 15 for hire-an-agency topics can reach page one fastest, so they go
first. High-impression pages stuck at positions 35 to 80 come next. These pages now each have 40+ internal links
from the footer "Buyer guides" column and 4+ links from "Related guides" blocks.

| # | Page | GSC (28d) | Status |
|---|---|---|---|
| 1 | blog/tiktok-shop-partner-tsp-vs-independent-agency-cost.html | 30 impr, pos 11.1 | done 2026-11-19 |
| 2 | blog/tiktok-shop-agency-flat-fee-vs-percentage-of-gmv.html | 38 impr, pos 13.5 | done 2026-11-20 |
| 3 | blog/questions-to-ask-before-hiring-a-tiktok-shop-agency.html | 11 impr, pos 14.6 | done 2026-11-23 |
| 4 | blog/tiktok-shop-management-services.html | 11 impr, pos 8.8 | done 2026-11-24 |
| 5 | blog/tiktok-shop-agency-retainer-vs-commission-pricing.html | 17 impr, pos 7.1 | done 2026-11-25 |
| 6 | blog/tiktok-shop-marketing-agency-for-startups.html | 4 impr, pos 7.8 | done 2026-11-26 |
| 7 | blog/tiktok-shop-compliance-requirements-usa.html | 105 impr, pos 37.6 | done 2026-11-27 |
| 8 | blog/best-tiktok-shop-agency-for-ecommerce-brands.html | 166 impr, pos 67.1 | done 2026-11-30 |
| 9 | blog/tiktok-shop-agency-usa.html | 119 impr, pos 77.2 | done 2026-12-01 |
| 10 | service-creators.html (strengthen: depth, FAQ, proof, links) | 10 impr, pos 37.7 | done 2026-12-02 |
| 11 | service-live.html (strengthen) | 11 impr, pos 38 | done 2026-12-03 |
| 12 | service-ads.html (strengthen) | 3 impr, pos 32 | done 2026-12-04 |
| 13 | blog/tiktok-shop-vs-amazon-for-brands.html | 47 impr, pos 19.2 | done 2026-12-07 |
| 14 | blog/tiktok-shop-creator-affiliate-commission-rates.html | 41 impr, pos 37.2 | done 2026-12-08 |
| 15 | service-setup.html (strengthen) | 5 impr, pos 8.6 | done 2026-12-09 |
| 16 | index.html (homepage: add buyer-intent FAQ or proof content BELOW the hero only; do not change the hero design or CTAs) | 97 impr, pos 19 | done 2026-12-10 |
| 17 | blog/tiktok-shop-ai-automation.html | 62 impr, pos 52 | done 2026-12-11 |
| 18 | about.html (strengthen founder/process/proof with verifiable facts only; no new numbers) | 28 impr, pos 9.2 | done 2026-12-14 |
| 19 | service-listings.html (strengthen) | no data yet | done 2026-12-15 |
| 20 | service-ai-research.html (strengthen) | no data yet | done 2026-12-16 |
| 21 | blog/tiktok-shop-listing-optimization.html | 8 impr, pos 54 | done 2026-12-18 |
| 22 | blog/tiktok-shop-for-beauty-brands.html | 8 impr, pos 43 | done 2026-12-21 |
| 23 | blog/how-to-scale-tiktok-shop-sales.html (after its cooldown) | 11 impr, pos 40 | done 2026-12-23 |
| 24 | blog/tiktok-shop-seller-onboarding-usa.html (after its cooldown) | 52 impr, pos 27.7 | done 2026-12-24 |
| 25 | blog/is-tiktok-shop-worth-it-for-established-amazon-brands.html | 6 impr, pos 7.7 | done 2026-12-25 |

Already refreshed recently (skip until their cooldown ends): how-to-scale-tiktok-shop-sales (2026-11-17),
tiktok-shop-seller-onboarding-usa (2026-11-18), how-much-does-a-tiktok-shop-agency-cost (restored 2026-11-16).

**Queue exhausted (2026-12-28):** all 25 rows above are now marked done. Per the playbook ("fall back to the
GSC rules below only if the queue is empty"), the 2026-12-28 REFRESH run used GSC-only selection (see that
date's GSC snapshot in `seo/rank-log.md`) and will keep doing so until this queue is re-ranked from fresh
GSC data — it was last ranked 2026-11-18, already past its own "every 4 weeks" cadence. Flagged for a future
run or the human team to rebuild this table.
