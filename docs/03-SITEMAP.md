# C. Proposed sitemap

```
blegal.me
│
├── Home ............................ index.php            (existing URL, kept)
│   ├── Hero: H1 + 2 CTAs
│   ├── Proof strip (Bar · Court of Justice · Lebanon & overseas · MENA)
│   ├── About the Firm (excerpt)
│   ├── How can we help? (journeys: Individuals · Businesses · International · Institutions · Careers)
│   ├── Areas of Expertise index (12)
│   ├── Legal Team strip (5)
│   ├── Our offices (location)
│   └── CTA band
│
├── About us ........................ about.php            (existing)
│   ├── Our story · Our standards · Who are our clients? (4 sectors)
│   └── Registered Member · Partner in the Region · Team link
│
├── Our Team ........................ team.php             (existing)
│   └── Lawyer profile .............. lawyer.php?id=<slug>  (NEW, one per lawyer)
│       ├── andre-bassil   ├── chady-aya   ├── anna-fahd
│       ├── larissa-daoud  └── sandra-el-hage
│
├── Areas of Expertise .............. services.php         (existing)
│   ├── Business & Commercial ........ #business-corporate-law · #intellectual-property-law · #bankruptcy-liquidation
│   ├── Property, Family & Estates ... #real-estate-law · #inheritance-law · #leasing-law
│   ├── Contracts, Liability & Employment  #civil-contract-law · #liability-torts · #labor-law
│   └── Institutions ................. #educational-institutions · #wakf · #non-governmental-organizations
│
├── Careers ......................... careers.php          (NEW)
├── Contact ......................... contact.php          (existing, now with an enquiry form)
│   └── ?topic=consultation|assistance|corporate|international|careers|other
│       &lawyer=<slug>&area=<slug>   → pre-filled form
│
├── Legal Notice & Privacy .......... legal.php            (NEW)
├── 404 ............................. 404.php              (NEW)
└── sitemap.xml · robots.txt                               (NEW)
```

**Backwards compatibility:** every URL that exists today still works, including the `?l=1` versions. No redirects are needed.

**Ready for French and Arabic:** add `app/content/fr.php` (or `ar.php`) and register it in `app/config.php` as `?l=2` / `?l=3`. The language switcher then appears automatically, and the CSS uses `dir` so it is RTL-ready.
