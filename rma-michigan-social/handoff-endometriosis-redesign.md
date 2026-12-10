# Endometriosis: The Checklist (approved)

Figma: [Endometriosis — The Checklist, cover (approved Dec 10)](https://www.figma.com/design/4EVDWThiP9h3nuSMMQoArn/RMA-of-Michigan--Anton-?node-id=513-29584), in "RF January 15-21, 2027" under heading 2
Preview: `previews/jan-endometriosis-checklist.png`

This is the approved redesign of Week 3 #2, "Endometriosis: What Should You Actually Bring Up With a Fertility Doctor?". It is a 7-slide carousel at 1080×1350, and the copy is word for word from `jan-build/copy.json`.

## What happened (Dec 10)

- **Batch 1, three new directions with new references** (none of the Before You Try references were reused):
  - A · The Checklist, after the WHO Surgical Safety Checklist;
  - B · Unigrid, after Vignelli's National Park Service brochures;
  - C · Pelican, after the 1937 Pelican Books tri-band cover.
- **Feedback:** A is the only acceptable direction. Replace its square checkboxes with icons inside the circle from the RMA logo. Done, then approved.
- **Removed from Figma:**
  - B and C, with their three parts components, and their review section;
  - the earlier A and B rows in "RF January 15-21, 2027" (the January handoff's C row was already gone).
- **Moved:** the seven Checklist slides and their three parts now sit in the Week 3 section, in the slot the old A and B rows used.
- **Batch 2,** after the MediCall and DUOMO references (D · Sky, E · Card, F · Split), is a separate section ([node 518-31369](https://www.figma.com/design/4EVDWThiP9h3nuSMMQoArn/RMA-of-Michigan--Anton-?node-id=518-31369)), now named as paused and not for posting. The D · Sky look was picked for the Medication carousel; what happens to the rest of batch 2 is still to be decided.

## The design

One item per slide, the way the WHO checklist gives each check its own line. The detail sits in a tinted panel, like the checklist's tinted columns:
- **Ring:** the topic icon sits inside a ring redrawn from the RMA logo circles, top-left.
- **Headline:** below the ring.
- **Panel:** the body sits in a mist panel (#ECF1F8) underneath.
- **Closing:** turns navy, so the end of the list is clear.

| Slide | Content | Icon (Lucide) | Frame |
|---|---|---|---|
| 1 cover | "Endometriosis:" / "What Should You Actually / Bring Up With a / Fertility Doctor?" | stethoscope | 513:29584 |
| 2 | Your symptoms. | activity | 513:29707 |
| 3 | Your medical history. | clipboard-list | 513:29831 |
| 4 | Your menstrual cycle. | calendar-heart | 513:29955 |
| 5 | Your fertility goals. | goal | 513:30079 |
| 6 | Ask about your options. | message-circle-question-mark | 513:30203 |
| 7 closing | "You don't have to / minimize your symptoms." + body, navy page | message-circle-heart (white) | 513:30327 |

### The ring

The logo's circles are drawn with a pen-like stroke: thin at the upper left, heavy at the lower right. The ring copies that weight:
- an outer circle of 200 px;
- minus an inner circle of 184 px, shifted 4 px up and to the left;
- so the stroke is about 4 px at the upper left and 12 px at the lower right.

The cover ring is 280 px (the same shape at 1.4×). Icons are 48% of the ring (96 px on inner slides), stroke 1.75 at 24 px, centred in the ring.

### Type

| | Setting |
|---|---|
| Cover title | CenturyExpd BT Roman 120/132, navy |
| Cover question | CenturyExpd BT Roman 64/80, navy, explicit breaks so "Doctor?" never sits alone |
| Headline | CenturyExpd BT Roman 80/92 (closing 78/90, two lines) |
| Body | Hanken Grotesk Regular 42/62, ink #1A1A2E in the panel; white on the navy closing |
| Panel | 888 wide at x 96, 56 px padding, 56 px below the headline |

### Parts (local components, the row under the slides)

- `Endo A Checklist / Page` (512:28286): white page plus the navy logo (200×138 at 440, 1140).
- `Endo A Checklist / Page navy` (512:28405): navy page plus the white logo, for the closing slide.
- `Endo A Checklist / Ring (from the RMA logo)` (520:34219): the ring. The closing slide overrides its fill to white.

## References

- **WHO Surgical Safety Checklist, 2009** ([PDF](https://cdn.who.int/media/docs/default-source/patient-safety/9789241598590-eng-checklist.pdf)). It has one check per line, phases in tinted columns, and plain questions. The brief asks for "a checklist-style layout … a practical appointment-preparation resource". The checklist's labels and phase names were not carried over, because the copy is word for word.
- **The RMA logo** for the ring.
- **Lucide** for the icons. The brief asks for "simple illustrations or icons to distinguish symptoms, medical history, and questions".

## QA

- **Copy:** an automated check read all 7 frames against `copy.json`: 0 missing, 0 extra. Curly apostrophes are used in the design; the check treats them as equal to the straight ones in `copy.json`.
- **Widows:** checked by eye; no last line is a single word.
- **Fonts:** only CenturyExpd BT Roman and Hanken Grotesk Regular. The check was run in Figma, because `jan-build/qa.js` only allows Lora and DM Sans.
- **Logo and safe area:**
  - one logo per frame, at 440, 1140, 200×138;
  - content ends by y 900;
  - icons are centred in their rings.
- **Colours:** only #003887, #FFFFFF, #ECF1F8 and #1A1A2E; no #F2B489 or #F66504.
- **Phone size (0.36×):**
  - the ring keeps its thin-to-heavy stroke;
  - icons read clearly;
  - the 42 px body reads at about 15 px.

## Design review

**Taste Engine** (`lookup_slop`, the free check; 0 credits for the paid search):
- the closest matches are "section layouts" ≈ 0.61 and "hero-to-next-section transition" ≈ 0.60;
- "Title/Body/CTA stack" ≈ 0.58: the slides are an icon, headline and body stack with no button, so "good", not "great";
- "side-tab accent" ≈ 0.61 is not applicable (there are no side stripes);
- no closer "icons in circles" dimension came up (best 0.54).

**Impeccable** (scored against the descriptor tables in `critique-rubric.md`; the six interaction heuristics are n/a for a static carousel): **14/16, Good** (the 40-point bands scaled: 70–89% is Good).

| Heuristic | Score | Why |
|---|---|---|
| 2 Match to the real world | 3 | Plain language and a real appointment checklist. One icon (goal) needs its headline to read clearly: "occasional term needs context". |
| 4 Consistency | 4 | The ring, headline and panel sit in the same place on every slide; the closing inverts to navy. |
| 6 Recognition over recall | 3 | The icon and headline make each topic easy to scan. There is no "1 of 5" count, so the reader can't see how long the list is. |
| 8 Minimalism | 4 | Every element does a job (ring and icon name the topic, panel holds the detail); no decoration. The empty lower third is a balance issue, listed under Issues, not clutter. |

Personas:
- **Jordan, first-timer:** gets the point from the cover.
- **Casey, scrolling on a phone:** can read the headline and icon at a glance.
- **Sam, low vision:** navy on white, ink on mist and white on navy all pass AA by a wide margin, and every icon is backed by its headline.

Issues:
- **P2.** The inner slides leave about 240 px empty between the panel and the logo. Moving the block down or setting the body larger would fill it, if you want.
- **P3.** The "goal" icon (a flag in a target) is the least obvious of the set. Swap it if RMA prefers another.
- **P3.** Write alt text when posting.

## Flags

- The brief's internal note: have the clinical team review the symptom examples and the fertility wording. The post must not suggest that endometriosis always causes infertility, or that every patient needs the same evaluation. The copy is unchanged from `copy.json`.
- No photos are used in this version, so it adds no stand-in photos.
