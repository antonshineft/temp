# January batch: RMA of Michigan (RMAMI January Social Graphics Brief)

Figma: Sandbox page, below the December batch.
- Each week is a Figma section named as in the brief, for example "RF January 1-7, 2027".
- Each asset is a section inside its week, with rows A, B and C.
- Source images are in "Source images — January", to the right of the weeks: https://www.figma.com/design/4EVDWThiP9h3nuSMMQoArn/RMA-of-Michigan--Anton-?node-id=426-16736
- Alternate photos are in "Photo options — January", to the right of the Source section: https://www.figma.com/design/4EVDWThiP9h3nuSMMQoArn/RMA-of-Michigan--Anton-?node-id=458-31478
- Week 1: https://www.figma.com/design/4EVDWThiP9h3nuSMMQoArn/RMA-of-Michigan--Anton-?node-id=421-15189
- Week 2: https://www.figma.com/design/4EVDWThiP9h3nuSMMQoArn/RMA-of-Michigan--Anton-?node-id=428-18842
- Week 3: https://www.figma.com/design/4EVDWThiP9h3nuSMMQoArn/RMA-of-Michigan--Anton-?node-id=433-24575
- Week 4: https://www.figma.com/design/4EVDWThiP9h3nuSMMQoArn/RMA-of-Michigan--Anton-?node-id=438-31244

The system carries over from November and December:
- Type: Lora for headings and body, DM Sans for the one credit line.
- Colour: navy #003887 with white, mist #ECF1F8 and ink #1A1A2E/#3A3A4A. No peach.
- Logo: the RMA logo sits bottom centre at y 1140. Content stays above y 1060 on every slide.
- Icons: Lucide, at one stroke weight.
- Copy: taken verbatim from the brief. All 162 strings were checked against the PDF text with `jan-build/verify_copy.py`.
- Typography: straight apostrophes are set as curly ones. "OB/GYN" carries a word joiner so it never breaks at the slash.

Build files are in `jan-build/`:
- `copy.json`: the brief's slide copy.
- `lib.js`: the layout helpers.
- `qa.js`: the QA scan.
- `images.json`: image hashes and sources.

A hidden, locked frame on the Sandbox page, "_January build helpers (code, hidden) — delete after sign-off", holds the same helper code. Delete it once January is approved.

## Status

| Week | Asset | Versions | Status |
|---|---|---|---|
| 1 | What Does a Reproductive Endocrinologist Actually Do? (6) | A, B, C | Built, QA passed |
| 1 | Three Questions We Wish Every Fertility Patient Felt Comfortable Asking (5) | A, B, C | Built, QA passed |
| 1 | Behind the Message: What Happens After You Contact RMA? (6) | A, B, C | Built, QA passed |
| 2 | Before You Try to Conceive: What Should Actually Be Reviewed? (7) | A, B, C | Built, QA passed |
| 2 | Don't Stop a Medication Because You're Trying to Conceive (6, or static) | A carousel, B static, C carousel | Built, QA passed |
| 2 | Fertility Question Box (feed + 4 Stories, 1080×1920) | A, B, C | Built, QA passed |
| 3 | Cervical Health Awareness Month (6) | A, B, C | Built, QA passed |
| 3 | Endometriosis: What Should You Actually Bring Up With a Fertility Doctor? (7) | A, B, C | Built, QA passed |
| 3 | AMH Explained (6) | A, B, C | Built, QA passed |
| 4 | Egg Freezing: What Exactly Gets Frozen? (8) | A, B, C | Built, QA passed |
| 4 | Why Fertility Treatment Dates Can Move (7) | A, B, C | Built, QA passed |
| 4 | National Pre-Pregnancy Awareness Month (static + 5-slide carousel) | A, B, C (each with static + carousel) | Built, QA passed |

## Week 1: versions, Taste Engine and Impeccable

Each version got an Impeccable craft-floor review of the rendered frames. Taste Engine `lookup_slop` checks were run per concept, and versions that share a pattern (for example the C poster rows) share one lookup. "Change" records what was fixed after the first render.

| Version | Taste Engine said | Impeccable review | Change |
|---|---|---|---|
| REI · A, photo-led (Dr. Jenny S. George, then light slides) | Section layouts: an icon over a heading over a body risks reading as a template. Also checks the hero-to-next transition. | The photo bookends the carousel: cover and closing use the same portrait, so it reads as one piece. The inner slides first had a dead band above the logo. | The inner text block is now centred in the safe area. The cover photo is cropped so the headline clears her chin. The closing fade no longer crosses her smile. |
| REI · B, the answer builds | No side-tab accents; typographic play limited to a state change. | The concept carries it: each slide adds one "They…" line, so the carousel builds the answer to the cover's question. The current line now always lands on the same baseline (y 560). | Earlier answers stack above that line and are dimmed. The closing slide shows all four answers above the conclusion. |
| REI · C, poster type | Title/Body/CTA stack; empty space has to look intended. | Scale and tone carry each slide: a dimmed lead-in, then a large phrase. Line balancing first split words ("Endocrinolog-ist", "reproduct-ive"). | Balancing now respects the widest word. On the cover, "Endocrinologist" alone on the second lead-in line is accepted as a single long word. |
| Three Questions · A, photo-led | Section layouts. | The cover photo (hands on a notebook) sets up the "bring your questions" closing slide, which reuses it. | None beyond QA. The A row has since been removed from the file; its Pexels replacement (4841704) is in the Source section. |
| Three Questions · B, the conversation (brief's speech bubbles) | Alignments: left/right bounce is fine when it's intentional. Contrast checked. | Patient questions are navy bubbles on the right; explanations are white reply bubbles on the left. The three "?" bubbles on the cover stand for the three questions to come. | The cover bubbles had dropped into the logo zone and were pulled up. |
| Three Questions · C, oversized question marks (brief) | Hero-to-next transition: the repeated glyph ties the slides together. | The 1500 px "?" bleeds off each slide. The questions are the copy's own numbered sequence, so the numbers carry information. | Questions set at one size (84) so none ends on a single word. The cover headline was re-wrapped to avoid a widow ("Asking."). |
| Behind the Message · A, photo-led (desk, Pexels 4315997) | Section layouts. | The headline sits in navy over a soft white scrim on the bright wall of the photo. The steps use icons for message, calendar, stethoscope and route. | None beyond QA. |
| Behind the Message · B, one route across the carousel | Hero-to-next transition: "great" means one continuous element across slides. This is that. | A single navy line runs through all six slides with one stop per step. It starts at the cover's "you reached out" (mail icon) and ends at "Not sure what to expect?" (help icon). | None. |
| Behind the Message · C, poster type | Title/Body/CTA stack. | "Now What?" at 190 px. The widow rule first shrank the short display lines on slides 5 and 6. | Display lines of three words or fewer may now break naturally, and the shrink is capped at 75%. |

QA scan for Week 1 (`jan-build/qa.js`): 51 frames, each with one centred logo at y 1140. Nothing sits below y 1060 or outside the margins. Fonts are Lora or DM Sans only, with no #F2B489 or #F66504. Two widows were found and fixed.

## Week 2: versions, Taste Engine and Impeccable

| Version | Taste Engine said | Impeccable review | Change |
|---|---|---|---|
| Before You Try · A, photo-led (water jug, glass and notebook, Pexels 8059290) | Section layouts. | The white flat-lay (water and a notebook) avoids pregnancy imagery, as the brief asks. The inner slides use icons for history, cycle, medications, conditions and partner. | Cover headline set to 86 so it ends "Be Reviewed?" instead of leaving "Reviewed?" alone. |
| Before You Try · B, health record (brief's "personal health-record visual") | Card checks: no side-tab accents; hierarchy comes from state and type, not a colour stripe. | A clipboard sheet lists the five review areas, using the slide headings as row labels. Each slide checks one row and highlights it (navy@8% band, bold label). The explanation sits under the sheet. The closing slide shows all five checked: a resource worth saving. | None. |
| Before You Try · C, poster type | Title/Body/CTA stack. | "Your" + the review area at 140. The cover ends with "Reviewed?" alone on a line; accepted as one long display word. | None. |
| Medication · A, photo-led (Pexels 13779107) | Section layouts. | The unlabelled white bottle, water and capsules keep it calm, not alarming, as the brief asks. A plant ran behind the headline in the first version. | Photo re-cropped, plus a soft white scrim behind the headline. |
| Medication · B, static (brief allows static) | Above the fold: one complete statement. | The cover headline sits on the photo-to-navy fade, with slide 5's "Before making a change, talk with your healthcare provider." as the one supporting line. That covers the internal note: consult before stopping or changing. | None. |
| Medication · C, poster type | Title/Body/CTA stack. | The full statement at scale; the cover splits "Don't Stop a Medication" and "Because You're Trying to Conceive." "Medication" alone on a line is accepted as display. | None. |
| Question Box · A, photo-led (Pexels 7283639) | Section layouts / transitions. | One photo (a woman on a sofa with her phone, face turned away) carries the feed post and Stories 1, 3 and 4. Story 2 sets the four topic questions one per line. The feed crop first hid the phone, and the body line sat on the light blanket. | Feed photo re-cropped to show the phone; fade deepened behind the text. |
| Question Box · B, the conversation | Section layouts. | The same chat language as Three Questions B, so the series reads as one: topic questions in navy bubbles, RMA's replies in white. | None. |
| Question Box · C, oversized question marks | Transitions: the glyph carries across, matching Three Questions C. | Story 3 has no glyph, so the sticker area stays clear. Story 4's headline had wrapped into a narrow 5-line column. | Set to 100, 3 lines. |

Instagram Stories: text stays below y 250 (profile bar), and logo and text stay above the bottom 340 px (reply bar). **Story 3 leaves the lower half empty for the real Instagram question sticker, added in the app.** A note on the canvas under each Story 3 says so.

QA scan for Week 2: 49 frames and 141 text layers, all matching the brief. The logo is placed correctly everywhere. Four display-headline widows were found: two fixed, two accepted as single long words.

## Week 3: versions, Taste Engine and Impeccable

Illustrations (updated Dec 2, your request): the B rows of Cervical Health, AMH and Egg Freezing now use vector illustrations generated with OpenArt GPT Image 2.6 Sunburst as SVG. The plan is in `jan-build/illustration-plan.md` and the final SVGs are in `jan-build/illustrations/openart/`. They are simplified schematics, so the clinical team should check them.

| Version | Taste Engine said | Impeccable review | Change |
|---|---|---|---|
| Cervical · A, illustration-led | Section layouts. | The navy cover carries the diagram in white with the cervix filled. Slide 2 labels Uterus, Cervix and Vagina, the words from the slide's own sentence. Screening slides make no fertility claim. | None. |
| Cervical · B, scientific illustrations (OpenArt GPT vectors) | Section layouts / components: one figure panel per slide, same position and size. | Each slide has its own topic illustration: (1) the reproductive tract with the cervix in navy; (2) a close-up of the cervical canal connecting uterus and vagina; (3) a magnified callout of healthy squamous cervical cells (screening); (4) a typical next to a narrowed canal (stenosis); (5) the cervix in navy with the other organs in outline only (screening is not a fertility test); (6) back to the full tract. All six share one anchor drawing, embedded as SVG source in every prompt so the anatomy stays identical. | Figure panels replace the corner diagram; the closing slide is navy. |
| Cervical · C, poster type | Title/Body/CTA stack. | Lead-in plus phrase at scale. | Cover re-wrapped to 92 so "Health." isn't alone. |
| Endometriosis · A, photo-led (woman writing on a sofa, seen from behind, Pexels 11025211) | Section layouts. | The photo is calm, not dramatic, and shows no face. The topics use icons for symptoms, history, cycle, goals and options, as the brief asks: "icons to distinguish symptoms, medical history, and questions". | Cover subhead restored to 64 after the widow rule shrank it, then re-wrapped. |
| Endometriosis · B, appointment notebook | No side-tab accents: the tabs are the notebook's structure, not a stripe on a card. | Five icon tabs, one per topic; the active tab joins the white page, like a real tabbed notebook. It reads as an appointment-prep resource. The text first sat high on the page. | Page text centred. |
| Endometriosis · C, bold poster | Title/Body/CTA stack. | "Endometriosis:" at 128 for the bold, straightforward cover the brief asks for. | None. |
| AMH · A, photo-led (blood tube, Pexels 9628832) | Section layouts. | The tube and rack carry no labels, values or ranges, so no lab results are fabricated. | None. |
| AMH · B, scientific illustrations (OpenArt GPT vectors) | Section layouts / components. Nested cards: AMH 5's three outlined boxes inside the figure panel would be cards in a card. | (1) The ovary with follicles at every stage (primordial, primary, secondary, antral with the egg on its cumulus); (2) one antral follicle with the granulosa cells, the cells that make AMH, in navy and hormone dots drifting out; (3) the ovarian reserve as many small antral follicles; (4) an egg in faint outline inside a dashed ring, for the egg quality AMH can't measure; (5) a blood tube, an ultrasound view and the ovary: one result among several. | AMH 5 box outlines removed, items enlarged 1.25×. AMH 4 outline tint darkened from #B9C9E4 to #8EA3C8 so it reads on a phone. The ovary's outline seam was fixed (redrawn as an ellipse). |
| AMH · C, poster type | Typographic play: the variation is scale only, applied to the whole word. | "AMH" at 360 as the cover's anchor; inner slides use lead-in plus phrase. | "AMH" pulled inside the margins (it was 1043 px wide). |

QA scan for Week 3: 57 frames and 134 text layers, all copy from the brief except the three diagram labels, which are the copy's own words. Logos are placed correctly and no illustration crosses y 1060. Three cover widows and one margin overflow were fixed.

## Week 4: versions, Taste Engine and Impeccable

| Version | Taste Engine said | Impeccable review | Change |
|---|---|---|---|
| Egg Freezing · A, photo-led (lab, Pexels 8540136) | Section layouts (same lookup as the other photo-led A rows). | Navy-gloved hands with a pipette over a dish; no labels or screens. The steps use icons for egg, syringe, procedure, microscope, snowflake and flask. | None. |
| Egg Freezing · B, step by step (OpenArt GPT vectors) | Weak matches only (0.39): typographic play and slide-to-slide continuity. No anti-pattern flagged. | The same drawn egg (zona pellucida, perivitelline space, cytoplasm, polar body) carries the story: (1) ice crystals around it; (2) the mature egg; (3) a stimulated ovary with several large follicles; (4) an aspiration needle collecting an egg into a tube; (5) GV, MI and MII eggs, with the mature one marked; (6) vitrification on a carrier into liquid nitrogen; (7) a sperm approaching; (8) back to the cover. | Cover and closing artwork scaled to 90% so the crystals clear the panel edge; slide 5 enlarged 1.2×; the egg's polar body enlarged to read at phone size. The dotted cytoplasm texture was converted so it survives Figma's SVG import. |
| Egg Freezing · C, poster type | Title/Body/CTA stack. | The closing splits "…an option for the future," / "but it cannot guarantee a future pregnancy." so the guarantee caveat is the big line. | None. |
| Dates Can Move · A, photo-led (pencil and blank notebook, Pexels 6913313) | Section layouts. | A blank page and a pencil make the point without a calendar or scheduling look. | Soft white scrim behind the headline; closing crop tightened to drop a spreadsheet at the photo's edge. |
| Dates Can Move · B, the calendar shifts (brief's calendar concept; the New Year B calendar language you liked) | Section layouts, side-tab accents and slide-to-slide continuity (0.46). No side-tab accents; the same calendar on every slide gives the continuity. | A two-week grid. Monitoring visits (activity, then ultrasound and blood-test icons) lead to the next-step block on day 9. On slide 5 it moves to day 11, with a dashed "moved from" outline and an arrow. The day numbers 1–14 are illustrative only, not real dates. There are no event labels, so it doesn't read as a scheduling announcement. | None. |
| Dates Can Move · C, poster type | Title/Body/CTA stack. | "Dates Can Move." at 170 on the cover. | None. |
| Pre-Pregnancy · A, photo-led (static + carousel, Pexels 8351179) | Section layouts. | Two people holding mugs at a wooden table: no pregnancy imagery, as the brief asks. The questions use a question icon as the bullet. "Pre-Pregnancy" broke at the hyphen. | A word joiner keeps "Pre-Pregnancy" together. The fade was extended under the static's body line, and lead lines were re-wrapped so "Month." isn't alone. |
| Pre-Pregnancy · B, appointment notes (brief: "appointment-notes concept, with highlighted questions") | Weak matches only (0.34): contact-form layout and side-tab accents. The card has none. | A sand note card (the RMA note colour), one conversation per card. The questions carry a light navy highlighter, the established RMA emphasis. The headline highlight on the static sat across two lines and read as a block. | Headline highlight removed; questions keep theirs; content centred on the card. |
| Pre-Pregnancy · C, poster type | Title/Body/CTA stack. | One conversation per slide at scale. Slide 4 ran 2 px past the safe line. | Slide 4 title set to 96. |

QA scan for Week 4: 63 frames and 265 text layers, all copy from the brief apart from the illustrative calendar day numbers. Logos are placed correctly. Lead-line widows and two safe-line overruns were fixed.

## Final QA (all four weeks, after every fix)

One scan over the four week sections found 0 issues across 220 frames and 665 text layers. It checked:

- **Coverage:** every string in `jan-build/copy.json` appears in each A, B and C row.
- **No added text:** nothing outside the brief apart from the diagram labels, the "?" glyphs and the REI credit line. Multi-paragraph bodies are set as one text layer, which is why they read as joined strings.
- **Safe zone:** no layer other than photos and fades below y 1060 (Stories: above the bottom 340 px).
- **Logo:** one RMA logo per frame, centred, at y 1140.
- **Type and colour:** Lora and DM Sans only, no #F2B489 or #F66504.
- **Layout:** text inside the margins, and no one-word last lines.

The scan is in `jan-build/qa.js`.

All Pexels photos (main and options) were checked at full size. None shows a brand name, a product label or legible handwriting. The Dates option's planner shows only printed day numbers.

Photo swap check (Dec 3), run across the whole Sandbox page:
- No AI photo is left anywhere.
- Every image fill in the January weeks and Photo options is either a Pexels photo or Dr. George's RMA portrait.
- Every option frame has one centred logo, at y 1140 on feed posts and above the 340 px safe line on Stories.
- No peach anywhere.

## Fact-check and suggestions (for RMA to decide; the graphics use the brief's copy as written)

1. **REI brief note: "Dr. Jenny George is *the* Reproductive Endocrinologist at RMA."** Dr. Dana Siegel's spotlight (Sept–Oct page) carries the same title, "Reproductive Endocrinologist". Dr. Brad T. Miller is listed as Founder and Medical Director. The REI cover credits Dr. George as "Dr. Jenny S. George, Reproductive Endocrinologist", which is an added label: confirm it, or remove it if the post should feature all physicians.
2. **National Pre-Pregnancy Awareness Month is in January.** But it was created in 2023 by a company (Poplin, a pre-pregnancy wellness brand) and is listed on NationalToday. It is not a government or medical-society observance. Confirm against the Innovation Fertility 2027 observance calendar, as the brief says. Sources: [NationalToday](https://nationaltoday.com/national-pre-pregnancy-awareness-month/), [Business Wire, Jan 2023](https://businesswire.com/news/home/20230103005539/en/Poplin-Pioneers-In-Pre-pregnancy-Awareness-Category). Separately, a VA page lists April as Preconception Health Awareness Month: [VA Madison](https://www.va.gov/madison-health-care/stories/april-preconception-health-awareness-month/).
3. **Three Questions: the slides and the caption ask different questions.**
   - Slides: what could be affecting my fertility / what are my treatment options / what happens if the first approach doesn't work.
   - Caption bullets: what might be contributing to my fertility concerns / why are you recommending this approach / what other options should I understand.
   - Suggest aligning them so the post and caption reinforce each other.
4. **Week 2 #1 (Before You Try to Conceive) and Week 4 #3 (Pre-Pregnancy carousel) overlap heavily.** Both cover health history, medications and the menstrual cycle within about two weeks. Suggest using the Week 4 static version only, or steering Week 4 toward preventive care (screenings, vaccinations), which only its caption covers.
5. **Egg Freezing slide 7: "The eggs can be thawed…".** For vitrified eggs, clinicians usually say "warmed". Ask the clinical team whether to say "warmed (thawed)".
6. **Medication cover: "Don't Stop a Medication Because You're Trying to Conceive."** Read alone, it could suggest never stopping any medication, but some medications do need to be changed before conception. The slides clarify this. Consider "Don't Stop a Medication on Your Own…" so the cover alone carries the internal note's point (consult before stopping or changing).
7. **AMH caption: "…ovarian reserve, or the remaining quantity of eggs."** AMH is an indirect marker, an estimate of the remaining egg supply rather than a count. Consider "an estimate of the remaining quantity of eggs".
8. **AMH title mismatch.** The brief's heading is "What This Fertility Blood Test Can (and Can't) Tell You". The slide copy (used in the graphics) is "What Can This Fertility Blood Test Actually Tell You?".
9. **Question Box title.** The brief's heading is "What Are You Too Embarrassed to Ask?", but the graphic text (used) is "What Have You Always Wanted to Ask?". The softer graphic wording fits better; just confirm the caption matches.

## Flags

1. **Photos are now real Pexels stock photos, not AI (updated Dec 3, at your request).** Each AI photo in the A rows was replaced with a Pexels photo close to the same subject and framing. Each asset also has one alternate photo, built into the same A-row cover and closing in the "Photo options — January" section. Preview sheets: `previews/jan-pexels-main.jpg` and `previews/jan-pexels-options.jpg`.

   | Asset | Main photo (in the A row) | Option photo (Photo options section) |
   |---|---|---|
   | Behind the Message | [4315997](https://www.pexels.com/photo/4315997/): desk with laptop and headset | [5710687](https://www.pexels.com/photo/5710687/): laptop on a glass desk by a window |
   | Before You Try | [8059290](https://www.pexels.com/photo/8059290/): water jug, glass and notebook | [3850673](https://www.pexels.com/photo/3850673/): capsules and supplements on marble |
   | Medication (A row and B static) | [13779107](https://www.pexels.com/photo/13779107/): unlabelled pill bottle, water and capsules | [576831](https://www.pexels.com/photo/576831/): hand holding a pill and a glass of water |
   | Question Box (feed and Stories) | [7283639](https://www.pexels.com/photo/7283639/): woman on a sofa with her phone, face turned away | [4068311](https://www.pexels.com/photo/person-holding-white-android-smartphone-4068311/): hand holding a phone, blank screen |
   | Endometriosis | [11025211](https://www.pexels.com/photo/a-woman-sitting-on-sofa-while-writing-in-a-notebook-11025211/): woman writing on a sofa, seen from behind (no face, like the original) | [8715972](https://www.pexels.com/photo/8715972/): woman writing in a notebook in bed (her face shows) |
   | AMH | [9628832](https://www.pexels.com/photo/9628832/): gloved hand placing a blood tube in a rack | [9628830](https://www.pexels.com/photo/9628830/): gloved hand holding a blood tube |
   | Egg Freezing | [8540136](https://www.pexels.com/photo/a-hand-wearing-medical-gloves-putting-liquid-on-a-petri-dish-8540136/): navy-gloved hands, pipette and dish | [8940519](https://www.pexels.com/photo/close-up-of-a-laboratory-worker-wearing-rubber-glove-holding-a-container-8940519/): navy-gloved hand beside a lab well plate |
   | Dates Can Move | [6913313](https://www.pexels.com/photo/6913313/): hands, pencil and a blank notebook | [4968719](https://www.pexels.com/photo/4968719/): hand writing in a spiral planner |
   | Pre-Pregnancy (static and carousel) | [8351179](https://www.pexels.com/photo/8351179/): two people holding mugs at a wooden table | [374592](https://www.pexels.com/photo/374592/): two people with mugs at an outdoor table |
   | Three Questions | [4841704](https://www.pexels.com/photo/4841704/): hands writing in a notebook | — |

   - **Three Questions:** the A row is no longer in the file. Only Three Questions B_1–B_4 and C_5 remain, so its Pexels photo isn't placed anywhere. It sits in the Source section in case the photo version comes back.
   - **Checking that the photos are real:**
     - Pexels pages can't be opened from this build environment (the site blocks automated access), so photographers' names, upload dates and EXIF data couldn't be read.
     - Each photo was checked visually at full size for AI tells. Upload years are estimated from the Pexels ID range: most IDs below about 10 million date from 2021 or earlier, before photoreal AI images were common.
     - Two photos are above that line and are not date-cleared, only visually checked: 13779107 (Medication main, likely 2022) and 11025211 (Endometriosis main, likely 2022).
     - If you want only pre-2022 photos, swap Medication to its option (576831, likely 2017). Endometriosis would then need its option, 8715972, which shows her face (see Licence).
   - **Links:** the links with a descriptive slug came from search results. The ID-only links (`pexels.com/photo/<id>/`) weren't opened from here; Pexels normally redirects them to the photo page, but please spot-check one.
   - **Licence:**
     - The Pexels License allows free commercial use with no attribution required.
     - It does not allow selling unaltered copies, implying that the people shown endorse anything, or showing identifiable people in an offensive or negative way.
     - Because these are health posts, please have RMA's marketing or legal team decide whether an identifiable person can appear on a condition-specific post. The Endometriosis main photo shows the woman from behind, like the AI photo it replaces (no face). The option, 8715972, shows her face.
   - **Changes made with the swap:**
     - Crops were set slide by slide so faces stay clear of headlines and the logo.
     - Endometriosis: the first pick (8715968) put her face under the title. The same shoot's 8715972 fixed the crop but still shows her face, so the faceless 11025211 is the main photo and 8715972 is the option.
     - Behind the Message's cover gained the white headline scrim already used on Medication, because the navy title sat on plant leaves.
     - Before You Try and Medication covers have a stronger navy fade behind the logo, because both photos are very light.
     - The Dates Can Move closing is cropped 1.25× to drop a spreadsheet at the photo's edge.
     - The Question Box Story 4 photo is cropped 1.2× so the phone sits below the logo rather than behind it.
     - The Medication option cover is cropped 1.12× so the pill clears the headline.
     - Row labels and photo layers now carry the Pexels ID.
   - **Removed from the file:** the original OpenArt AI photos (about 400 credits) and the unused Pexels uploads. The AI photos are still in OpenArt › Personal Project. The "no AI photo left" check covered the Sandbox page only.
   - **Older previews:** `previews/jan-w1…w4-*.png` still show the AI photos on the photo-led A rows. `previews/jan-pexels-main.jpg` replaces them for those rows; the B and C rows in those sheets are unchanged.

   **Behind the Message especially:** the brief asks for approved photos of the patient services team working remotely. Both desk photos are stand-ins, so please swap in real team photos if they're available.
2. **Illustrations need clinical review.** The B rows of Cervical Health, AMH and Egg Freezing use simplified vector illustrations generated with OpenArt GPT Image 2.6 (17 SVGs). Please check in particular:
   - the cervical canal close-up and the stenosis comparison (Cervical 2 and 4)
   - granulosa cells shown as the AMH source (AMH 2)
   - GV, MI and MII maturity shown by nucleus and polar body (Egg Freezing 5)
   - the retrieval needle and vitrification carrier (Egg Freezing 4 and 6), which are schematic, not procedure-accurate

   **OpenArt credits for these:** 17 SVG generations at 72 credits each (2K, medium). SVG output only accepts text prompts, so consistency comes from putting each series' anchor SVG code into the prompts. The balance went from 2,205 to 1,134.

   The A rows (Cervical, AMH, Egg Freezing) and the earlier hand-built line art are unchanged; the hand-built SVGs remain in `jan-build/illustrations/`.
3. **Added label:** the REI cover credit line naming Dr. George (see fact-check 1).
4. **Behind the Message** follows the brief's steps. It makes no promises about response time or appointment workflow, but the internal note asks to confirm RMA's actual intake sequence before finalizing.
5. **Calendar day numbers** (Dates Can Move B) are illustrative cycle days 1–14, not real dates.
6. **Pre-Pregnancy is set twice in each version:** as the static post and as the optional carousel, so RMA can pick either.
7. **Question Box Story 3** leaves its lower half empty for the real Instagram question sticker, added in the app. Text stays out of the top 250 px and bottom 340 px safe zones.
8. **Dr. George's photo** (REI A cover and closing) is the 900 × 1125 px September spotlight file, enlarged about 1.3× to fill the slide. If RMA has the original high-resolution portrait, swap it in.
9. **Question Box feed:** "Fertility Question Box" is set as the headline in all three versions, with "What Have You Always Wanted to Ask?" under it, so there's no small label above the headline.
