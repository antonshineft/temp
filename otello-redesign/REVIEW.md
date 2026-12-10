# Review: three homepage options for promokod-otello.ru

Method: dual-agent (A: design review against Nielsen's heuristics, cognitive load, emotional journey and personas, with live testing at 1440×900 and 390×844 · B: the `impeccable detect` scanner, run on the files and on the served pages). Each agent worked in isolation and did not see the other's output. Before that, the taste-skill finish gate checked each page (overflow, section heights, contrast, copy, photos).

| | A · «Сервис» (software) | B · «Путешествие» (service) | C · «Бренд» (service) |
|---|---|---|---|
| Look | teal #06525c, Onest + JetBrains Mono, app-window mockups, no photos | olive on bone, Source Serif 4 + Libre Franklin, full-bleed travel photos | the live site's green #15803d, Manrope, photos + a discount calculator |
| Nielsen score | 23/36 (64 %) | 23/36 (64 %) | 27/40 (68 %); 25/36 without H7 |
| Rating band | Acceptable | Acceptable | Acceptable, upper end |
| Specificity verdict | partly specific: content authored, skeleton is a stock SaaS page | mostly template: specific only in the code-as-type and search-only hero | partly specific: kit shell, with search and calculator built for this product |
| Cognitive load | moderate (2 of 8 fail) | moderate (2 of 8 fail) | low–moderate (1 fails, 1 borderline) |
| Detector (B) | 2 minor true positives, both in decorative mocks | 0 true positives | 0 true positives |
| Taste gate | **1 open FAIL** after 3 rounds (see below) | PASS, 14 warnings | PASS, 22 warnings |

**Recommendation: C**, with the P1 fixes below. It keeps the brand colour people already know, it scores highest, it passes the gate, and its calculator is the only part on any page that makes the deal concrete. Its weak points are decorative photos and four sections built on the same template. Both are cheap to fix and become moot once real hotel photos replace the stand-ins.

---

## Problems all three share (fix these whatever option is picked)

These come from the content and the plugin, not the styling, so each of them appears in every option.

1. **The search label promises cities, but the plugin returns one hotel (P1).** «Название гостиницы или города» with a city example: a query like «Сочи» returns one hotel, as if it were the only one. **Fix:** label it «Название гостиницы», and add a separate row of city links to /location/… under the field. If the plugin can be extended later, send an exact city match to the city page.
2. **The code can't be copied unless you search first (P1).** SPATPM is shown 3 to 5 times per page as display type, but the only copy button is inside the search result. **Fix:** add «Скопировать код» (with a «Скопировано» state) wherever SPATPM is shown large, plus a «Выбрать номер на Отелло →» link marked as advertising.
3. **One universal code, or a code per hotel? (P1)** Every hotel in the preview answers SPATPM, yet the FAQ and the card mockups talk about each hotel's own code and terms. In option A the mockups even show a second code, SH0TELTP0, capped at 1 000 ₽. **The owner must confirm which model is true** (see the questions at the end). The page should then tell one story.
4. **The hotel-owner terms contradict each other (P2).** One place says «бесплатно до 31.12.2026», another «первые 100 гостиниц… навсегда», and a card says «0 ₽ навсегда». **Fix:** write one sentence, repeat it word for word, and say what happens after the deadline.
5. **The search result has no busy or error state (P2, plugin).** Nothing changes while the request runs. A network error just hides the result, and any click outside the result wipes it (on a phone, that includes tapping to dismiss the keyboard). **Fix in the plugin:** add `aria-busy` and «Ищем…» on the button, an error line with a link to /hotels/, and keep the result until the query changes.
6. **The not-found state offers a guest an owner action (P2).** «Добавить гостиницу» has the same weight as «Найти на Отелло». **Fix:** lead with «Проверьте написание…», show city links, and demote the owner link to «Вы владелец? Добавьте гостиницу».
7. **The visible label is hidden on phones (P3).** Once the visitor types, the placeholder disappears. Keep the label; it costs one line.
8. **Housekeeping (P3).** `og:image` points to share.jpg, which doesn't exist, and the path is relative; it needs an absolute URL. The code date 31.12.2026 is hard-coded in about 6 places per page, which is three weeks from today, so pull it from one WordPress option. The «Ильмень» placeholder returns «не найдена» in the preview mock (the mock only knows 4 hotels), so don't demo with it.

---

## Option A · «Сервис»

**Verdict:** the copy is specific to this product (real hotels, terms, a worked discount, honest "we are not an agency" lines). The skeleton is a stock B2B SaaS page: fake macOS windows, a sand panel used as a backdrop five times, pill buttons, two pricing cards, a giant animated type moment. The "software" framing miscasts a traveller who is hunting for a coupon. The page's most ownable object, the dashed code ticket, appears only small and inside a mockup.

| # | Heuristic | Score | What earns the next point |
|---|---|---|---|
| 1 | Visibility of system status | 2 | busy and error states (shared 5) |
| 2 | Match with the real world | 3 | dead buttons in the mockup; «Каталог без комиссии» aimed at guests; macOS chrome |
| 3 | User control and freedom | 3 | result wiped on outside tap; closing button looks like an input |
| 4 | Consistency and standards | 2 | two codes with two caps for one hotel; contradictory "free" terms; step 1 says "after three letters" but the search fires after two |
| 5 | Error prevention | 2 | "first booking only" first appears in the footer; label invites cities |
| 6 | Recognition rather than recall | 3 | result shows the code without its terms |
| 7 | Flexibility and efficiency | n/a | one-task page |
| 8 | Aesthetic and minimalist design | 3 | full-screen sections with long empty stretches; the phone hero art looks unfinished; filler panels |
| 9 | Error recovery | 2 | silent network failure; the not-found state has no route forward |
| 10 | Help and documentation | 3 | FAQ lacks "the code didn't work: what to check" |
| | **Total** | **23/36** | |

**Priority issues**
- **P1:** two codes for the same hotel and the same 15 000 ₽ stay: SPATPM gives 2 250 ₽ off, SH0TELTP0 in #card and the steps gives 1 000 ₽. Use SPATPM in every illustration.
- **P1:** the biggest button on screen 2 («Скопировать промокод и открыть Отелло» in the #card mockup) does nothing. Make the frame a real link, or flatten the fake controls so they read as illustration.
- **P2:** the page's largest type, the letters-assemble «Каталог без комиссии», carries an owner argument in the guest flow. Move it into #hotels, or retitle it for guests.
- **P2:** every section is forced to screen height, leaving about 300 to 400 px blank stretches; on a phone a near-empty screen reads as the end of the page.
- **P2:** on phones, the #card button label wraps to two lines inside a fixed 40 px pill (the detector flagged this too). The phone hero shows a window with one row and about 150 px of white space.
- **P2:** the kit's controls have English accessible names on a `lang="ru"` page («Show Каталог links», «Pause animation»).
- **P3:** the mock data is incoherent: a «Челябинская область» window lists Moscow and Kostroma hotels, with duplicate rows. Mixing 0 and O in SH0TELTP0 invites typos. The «0 ₽» price is set in the muted colour, so it reads as disabled. The featured plan's CTA is identical to the basic one.

**Strengths:** the primary task leads on both widths. The copy is honest and concrete. The accessibility baseline is solid: body contrast about 8:1, a 2 px focus outline everywhere, a skip link, a live region, and a pause control on the animation.

---

## Option B · «Путешествие»

**Verdict:** mostly template. Strip out SPATPM and the search, and the page would work unchanged for a tour operator. That matters here because the key positioning line is «мы не агентство». Two moves belong to this product: SPATPM set at 96 px as display type, and the real search as the hero's only action. The page never shows a single hotel.

| # | Heuristic | Score | What earns the next point |
|---|---|---|---|
| 1 | Visibility of system status | 2 | phone result lands below the fold; no busy or error state |
| 2 | Match with the real world | 3 | label invites cities; closing headline reads as aimed at hotel owners |
| 3 | User control and freedom | 3 | result dismissed on any outside click |
| 4 | Consistency and standards | 3 | highlight accent equals ink; inconsistent CTA arrows |
| 5 | Error prevention | 2 | label and placeholder lead to not-found |
| 6 | Recognition rather than recall | 2 | SPATPM can't be copied; not-found gives no suggestions |
| 7 | Flexibility and efficiency | n/a | one-task page |
| 8 | Aesthetic and minimalist design | 3 | #about is half empty; empty «Все 93» tile; #cities takes 2 screens before the offer |
| 9 | Error recovery | 2 | not-found recovery |
| 10 | Help and documentation | 3 | help is far from the result |
| | **Total** | **23/36** | |

**Priority issues**
- **P1:** #promo, the code band, has no link and no button.
- **P1:** the universal code contradicts the per-hotel code story (shared 3).
- **P1:** the label says «или города», but a city search fails; the placeholder «Грин Флоу, Сочи» returns not found.
- **P1:** on phones the search result appears below the fold, so the success is invisible. Scroll it into view, or keep it above the field.
- **P2:** the mid-scroll word highlight has 2.5:1 contrast, and its accent equals the ink colour. #about is a half-empty screen. The «Все 93» tile is empty. The 0 ₽ price appears three times.
- **P3:** the closing photo (Moscow City glass at night) is cold for a page about cheaper stays, and Krasnaya Polyana is used twice. City tiles have no hover state. The skip link goes to #top.

**Strengths:** the code set as typography, with an honest four-row terms ledger. The hero does one job on both widths. The positioning lines are honest, and the owner path is visually secondary. Contrast: ink 8.7:1, muted 5.3:1.

---

## Option C · «Бренд»

**Verdict:** partly specific. The page structure is a standard kit set, and four sections in a row share one template (heading, paragraph, stretched photo). Two parts are built for this product: the hero search with the plugin markup untouched, and the calculator, whose maths matches the real terms (15 %, capped at 2 500 ₽ from a 16 667 ₽ booking). Keeping the live site's green is the right brand instinct. The missed chance: nothing shows the real mechanism (the hotel card with its code, or Otello's promo-code field).

| # | Heuristic | Score | What earns the next point |
|---|---|---|---|
| 1 | Visibility of system status | 3 | busy state; the calculator shows a false 0 ₽ |
| 2 | Match with the real world | 3 | the h1 «…для гостиниц» reads as B2B; the step photos (a ship, the Kremlin) don't show the steps |
| 3 | User control and freedom | 3 | the closing CTA only scrolls 6 000 px back to the top |
| 4 | Consistency and standards | 3 | «Открыть» looks like a link but isn't; the float card looks clickable; blue native clear × |
| 5 | Error prevention | 2 | label invites cities; cap note hidden on phones; plan terms contradict |
| 6 | Recognition rather than recall | 2 | SPATPM shown 5 times, never copyable; no quick picks |
| 7 | Flexibility and efficiency | 2 | no copy shortcut; no «Все 93 направления» link in #cities |
| 8 | Aesthetic and minimalist design | 3 | filler photos (lamp, pillow, blankets); voids in the calculator and the hero; four sections share one layout |
| 9 | Error recovery | 3 | a city query has no route to the city page |
| 10 | Help and documentation | 3 | the how-to should show Otello's real promo field |
| | **Total** | **27/40** | (25/36 without H7) |

**Priority issues**
- **P1:** the label invites a city (shared 1). The code can't be copied outside the search (shared 2). #cities promises 88 more cities but has no link to /locations/.
- **P2:** the h1 «Промокоды Отелло для гостиниц» can read as "for hotel owners"; frame it for the guest, for example «Скидка 15 % на гостиницу по промокоду Отелло».
- **P2:** the calculator has edge cases. An empty field shows 0/0 and the slider jumps to 21 000. 16 666 shows 2 500 ₽ (rounded) while the note says the cap starts at 16 667. Floor the discount rather than round it. On phones the cap note is hidden, so 30 000 → 2 500 ₽ looks wrong; keep the note.
- **P2:** the side photos fill leftover height on phones (about 400 px of pillow, about 440 px of blankets). The step photos don't show the steps, and the third looks like smoke. The calculator, the page's peak, has no next action.
- **P3:** pinned #how takes 1 800 px for three short steps, and the inactive steps look disabled. The city link hover is 4.17:1, just under AA. The mega menu chevron has no `aria-expanded`.

**Strengths:** search comes first and works. The calculator is honest and specific. The trust copy is good («Вы бронируете номера? Нет»). The brand green holds AA (4.65:1 for button text). The focus rings are visible.

---

## Detector results (Assessment B)

- **A:** two true positives, both in decorative mockups (role=img or aria-hidden). `span.hc__btn` is cramped at 390 px, the same issue the design review found. Mock text is 3.3–4.0:1 at 13 px. Everything else is a false positive:
  - the "AI colour palette" is the link underline;
  - gray-on-colour measures 5.6:1;
  - the nested cards are illustrations;
  - the skipped heading levels are inside aria-hidden mockups;
  - pulsing-dot, radial-halo and repeating-stripes come from unused kit CSS.
- **B:** 10 findings on the files, 0 on the served page; all are false positives.
- **C:** 4 findings on the files and 1 (pulsing-dot) on the served page; all are false positives (the computed animation is `none`).

## Taste-skill gate

- **A:** round 1 had 45 FAILs, round 2 had 5, and round 3 ended with **one open FAIL**: on a 390 px phone the second screen of `#hotels` shows the start of the next section. The likely fix is `style="--hm: 2"` on `#hotels` or a shorter phone layout. The gate allows three rounds, so this is reported rather than fixed. Waived: `hero-lines` (the h1 is deliberately 3 lines).
- **B:** round 1 had 18 FAILs, round 2 had 11, round 3 **PASS** with 14 warnings (a scroll-reveal on #about, headline copy, the heading scale, section gaps, the photo set).
- **C:** round 1 had 10 FAILs, round 2 **PASS** with 22 warnings (the pinned section, no visual in #promo and #hotels, CTA, headline copy). Waived: `hero-lines`.
- **Kit bug found:** the kit's WebP export writes a RIFF size of 0, so the files can't be decoded. Every photo was re-exported as JPG (640/1280/1920).

## Before going live

- **Photos are stand-ins** (openly licensed, attributed in each option's `credits.html`). Replace them with the owner's own or catalogue photos. Option A has none, option B has 13 sets, option C has 12 images.
- **Facts taken from the live site on 10.12.2026 that the owner must confirm:**
  - 6 030 hotels, 93 cities and regions;
  - SPATPM: 15 %, up to 2 500 ₽, first booking, until 31.12.2026, СберСпасибо;
  - hotel offer: free basic card; direct booking free forever for the first 100 hotels before 31.12.2026; cards published within 24 h;
  - the ad marking and erid.
- `share.jpg` for `og:image` doesn't exist yet.
- The preview JS files (`otello-preview.js`) fake the AJAX answer and **must not be deployed**; see README.md.

---

## Round 2: option C chosen, fixes applied (10.12.2026)

**P1 fixes**
- **Search label:** it now says «Название гостиницы», and the example is a hotel the preview knows (Славянка). Under the field, a row of city links («Или выберите город: Москва, Санкт-Петербург, Сочи, Казань, Все 93») goes to the /location/ pages.
- **The code can be copied without searching:** the hero card is now a button, #promo has «Скопировать код» plus «Выбрать номер на Отелло» (marked `rel="sponsored"`), and the closing section has «Скопировать SPATPM». Each shows «Скопировано», and a screen reader hears it through a live region.
- **#cities:** the whole row is a link now (before, «Открыть» couldn't be clicked), and a last row «Все 93 города и региона» goes to /locations/.
- **One universal code or one per hotel:** the FAQ now says SPATPM works for a first booking at any hotel, and that a hotel's own offer is listed on its card. **The owner still needs to confirm this.**

**Also fixed**
- **Hotel-owner terms** read the same in both places: «0 ₽ навсегда для первых 100 гостиниц, подключённых до 31.12.2026».
- **Calculator:** the discount is rounded down (16 666 → 2 499 ₽); an empty or negative entry keeps the last result instead of showing 0 ₽; the cap note now shows on phones.
- **Search label on phones** stays visible.
- **FAQ:** «Почему скидка не видна сразу?» became «Скидка не появилась. Что проверить?».
- **Share image:** `share.jpg` (1200×630) was added, with an absolute `og:image` URL and its size.
- **City link hover** is darker (#11692f), for AA contrast.

**«Как получить скидку на гостиницу»**
- **The problem:** the pinned-scroll animation drew its three photos as a jumbled strip inside an empty frame. On phones it left an empty box and nearly a screen of blank space before «Гостиницы по городам».
- **The fix:** the animation is gone. The section now has three cards in a row, each showing the actual step as an interface mock-up: the search finding Славянка, the code with its «Скопировать» button, and Otello's checkout with the discount applied.
- **Fit:** the section is exactly one screen on desktop. On phones the three cards fill the section's two screens, with no gap.

**Images:** all nine content images and the share image were generated with Google Gemini (gemini-2.5-flash-image on Vertex AI) for this page, replacing every stand-in photo; the Imagen models are not enabled on the project. Each is about 1 250 px on its long side, served as 640 px and full-size JPGs.

**Design check (taste-skill gate):** a new run started for the changed page. Round 1 found 10 problems and round 2 found 3; round 3 **PASSED**.
- Waived: `hero-lines`, as before.
- Waived: `moment-none`. The kit expects one scroll animation per page, and the pinned one was removed at the client's request.

**Delivery bug found and fixed:** the earlier file pruning loaded the pages straight from disk, where browsers block JavaScript modules, so a few files that other scripts import looked unused and were removed. That was `assets/ui/ui.js` in all three options, plus the letters-assemble and word-highlight `moment.css` files in A and B. They are restored, and each page now loads over HTTP with no missing files.
