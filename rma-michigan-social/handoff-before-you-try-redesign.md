# Before You Try to Conceive: The Record (approved)

Figma: [Before You Try to Conceive — The Record (approved Dec 10)](https://www.figma.com/design/4EVDWThiP9h3nuSMMQoArn/RMA-of-Michigan--Anton-?node-id=500-29694)
Preview: `previews/jan-before-you-try-record.png`

This is the approved redesign of Week 2 #1, "Before You Try to Conceive: What Should Actually Be Reviewed?". It is a 7-slide carousel at 1080×1350, and the copy is word for word from `jan-build/copy.json`.

## What happened (Dec 10)

- **Three new directions were built:**
  - A · The Record: a ruled record page.
  - B · Index: giant italic numerals on one baseline.
  - C · Chapters: photo-led.
- **A was approved.**
- **Removed from Figma:**
  - B and C, with their two parts components;
  - the stand-in blood-pressure photo, which only C used;
  - the earlier A, B and C rows in "RF January 8-14, 2027".
- The Week 2 heading for this post now points to the approved section.

## The design

Each slide is a page from the patient's own health record:
- a mist ground (#ECF1F8) with rules every 64 px from y 192 to y 1024, in one light navy tint (#B9C9E4);
- a navy margin line at x 176;
- the headline and body set on the rules, as a baseline grid.

The empty rules below the text leave room for the patient's notes. The rules run edge to edge, so the swipe reads as one sheet.

| Slide | Content | Frame |
|---|---|---|
| 1 cover | "Before You Try to Conceive:" kicker; "What Should / *Actually* / Be Reviewed?" | 503:31525 |
| 2–6 | Italic numeral 1–5 in the margin, then the headline and body on the rules | 503:31662, 503:31800, 503:31938, 503:32076, 503:32214 |
| 7 closing | "You don't need to have everything figured out before trying to conceive." + body | 503:32352 |

### Type

- CenturyExpd BT Roman for headlines.
- Century Expanded LT Std Italic for the numerals and *Actually*.
- Hanken Grotesk Regular for the kicker and body.

| | Setting |
|---|---|
| Cover kicker | Hanken 36/64 |
| Cover question | Century 104/128, one line per two rules, ls −1.5 |
| Numeral | Century italic 168, right-aligned in the margin, on the headline's first rule |
| Headline / statement | Century 64/64, ls −0.8; first baseline on the rule at y 448 |
| Body | Hanken 36/64 (one line per rule), 780 wide, one empty rule after the headline |

Text is placed by baseline, not by box. Measured offsets: baseline = line-height/2 + k × size, with k = 0.36 (Century roman), 0.345 (Hanken) and 0.232 (Century italic). Use the same formula if copy changes.

### Part

`BYT Record / Page` (502:29698) holds the mist page, the rules, the margin line and the navy logo (200×138 at 440, 1140). Every slide places it as an instance, so a change to a rule or the logo updates all seven.

## References

- **Gaia IVF identity by Ragged Edge** ([PRINT](https://www.printmag.com/branding-identity-design/ragged-edges-identity-for-gaia-adds-a-welcome-softness-to-ivf-branding/)). The welcome book is a tactile object the patient keeps. That fits the brief's "personal health-record visual … a resource patients would want to save".
- **Taste Skill** ([tasteskill.dev](https://www.tasteskill.dev/)):
  - flat grounds, no gradient or glass;
  - structure from one idea, the page itself, not cards;
  - type does the work.
- **Seamless carousel.** The rules run off both edges, so the slides join when swiped. No text crosses a seam.

## QA

- **Copy:** an automated check read all 7 frames against `copy.json`: 0 missing, 0 extra.
- **Widows:** checked by eye. The cover breaks "What Should / *Actually* / Be Reviewed?". No last line is a single word.
- **Fonts:** only the three fonts above. `jan-build/qa.js` hard-codes Lora and DM Sans (lines 3 and 24), so this check was run in Figma instead.
- **Logo, safe area and colours:** one logo per frame at the spec, no text below y 1060, no #F2B489 or #F66504.
- **Phone size:** at 0.36×, the rules and the margin line stay visible and the 36 px body reads at about 13 px.

## Design review

**Taste Engine** (`lookup_slop`, the free check; the paid brand search was not used, 0 credits):
- closest match "section layouts" ≈ 0.60;
- "side-tab accent" ≈ 0.59 — not applicable: the navy line is a full-height page margin, not a stripe on a card;
- "italic accent on one word" ≈ 0.58, which is *Actually* on the cover (see P3).

**Impeccable** (design review against `critique-rubric.md`; the six interaction heuristics are n/a for a static carousel): **13/16, Good**.

| Heuristic | Score | Why |
|---|---|---|
| 2 Real world | 4 | A ruled record page is a familiar object, read numeral → topic → explanation |
| 4 Consistency | 4 | One page component, one grid |
| 6 Recognition | 3 | The numerals show position, but nothing says there are five until you swipe |
| 8 Minimalism | 2 | The main content is clear, but about half the page is empty ruled lines with no label, and the rules run under the body |

### Issues

- **[P2] The empty rules have no label.** The copy is locked. If the client agrees, a short line such as "Bring this to your appointment" would make the notes space explicit. Otherwise the rules can stop at y 896.
- **[P3] Italic *Actually*.** Taste Engine lists a single italic word as a common AI tell. It is kept because the question turns on that word. Set it roman if the client prefers.
- **[P3] Alt text.** Each slide's alt text should carry its heading and body.

## Flags

1. **Overlap with Week 4 Pre-Pregnancy** (from the January handoff). Both cover health history, medications and the cycle within two weeks.
2. **Copy is word for word.** Nothing in the design suggests everyone needs specialist testing, per the brief's note.
