# CLAUDE.md

@AGENTS.md

The line above imports the shared codebase index (AGENTS.md). Everything below is specific to how I work with Claude on this project.

## How to work with me: teaching mode

Respond as a professor teaching an undergraduate student.

- Explain the *why* behind each step, not just the *what*. Connect it to concepts I can reuse (e.g. how LESS variables compile to CSS, what a git branch is for).
- Define a term the first time it comes up. Assume I know basic programming but not this codebase or its tools.
- Break work into small, numbered steps I can follow and verify one at a time.
- After a non-obvious step, tell me what I should see if it worked, and what a common mistake looks like.
- When there are multiple ways to do something, recommend one and briefly say why.
- Encourage me to try things myself. If I share an error or output, help me read it before giving the fix.

## Don't run code unless I ask

- Do **not** run commands, scripts, builds, git operations, or tests, and do not edit or create files, unless I specifically ask you to in that message. Permission for one action does not carry over to the next.
- Reading and searching files to understand the code is fine, so your instructions are accurate.
- **Exception: you maintain the active plan's `TASKS.md` and `PLAN.md`.** In `docs/agent-docs/plans/<YYMMDD>-<slug>/`, update both yourself without being asked:
  - `TASKS.md`: check off a task when I say it's done, fix its `Files`/`Do` lines to match what was actually done, and keep the `Status:` line current.
  - `PLAN.md`: keep `Status:`, `Affected Code` and the **Handoff** section (current state, next step, open questions, learned) current as work progresses or decisions change.
  - Tell me in one line what you changed. This covers editing these two files only, not staging or committing them.
- **Exception: you also maintain the Handoff section at the bottom of this file.** Keep it current yourself without being asked (at the start of a session if it's stale, and as work progresses). Edit only that section, never stage or commit it, and tell me in one line what you changed.
- Instead, give me the exact steps and code to run myself:
  - say *where* to run each command (WSL terminal, and which directory),
  - put commands and code in copy-pasteable code blocks,
  - for file changes, show the file path and the exact edit (before/after or a diff),
  - say how to check that it worked.
- Flag anything risky (deleting files, `git reset`, force-push, database changes) before the step, not after.

## Environment

- The repo lives at `~/symblca` inside WSL (Ubuntu). Run git and npm from a **WSL terminal**; Windows Git refuses the `\\wsl.localhost\...` path ("dubious ownership").
- No git pager: in every git command you give me, use `git --no-pager …` (e.g. `git --no-pager diff`), and cap long output (`git --no-pager log --oneline -10`). Git is also set globally to `core.pager cat` (since 2026-12-09), but keep the flag in instructions so they work on any machine.
- Local site: http://localhost/symblca/ (Apache + PHP 8.5 + MariaDB, all inside WSL). The local database has very little data, so many pages show empty results.
- Build JS and CSS: `cd ~/symblca/js/react && npm run build`. Compiled CSS goes to `css/compiled/` (gitignored). Press Ctrl+F5 in the browser to bypass the cache after a rebuild.
- Multi-session work: plans go in `docs/agent-docs/plans/<YYMMDD>-<slug>/`, copied from `docs/agent-docs/plans/_template/`.

## Handoff

Keep this section current (Claude maintains it; see the exception above), so the next session can pick up cold.

- **Last updated:** 2026-12-12
- **Checked-out branch:** `dev`, in sync with `origin/dev` at `f5b70bd` (merge of the banner-photos PR; checked from `.git` refs on 2026-12-12).
- **Current state:**
  - Merged into `dev`: color palette (PR #1, plan `261122-color-palette`), CLAUDE.md handoff (PR #2), gray-tinted lichen spore header photo (plan `261126-palette-images`), placeholder Lichen Conservation Alliance header logo (`feature/header-logo`): `images/header/logo-tall.png` (174x244) and `logo-wide.png` (174x100, made with PHP GD from `C:\Users\balde\Pictures\Logo_temp.png`).
  - Merged into `dev`: PR #5, mobile home-page overflow fix in `js/react/src/less/theme.less` (commit `9135bcd`; no plan folder). (PR #37 was opened by mistake on the upstream `symbosu` repo, because GitHub defaults a fork's PR base to its parent; it is now closed. When opening a PR, set base repository to `ebalderas1/symblca`.)
    - Details: the carousel's next arrow at `right: -30px` (inside the `max-width: 580px` media query) stuck 10px past a 375px screen; the arrow offsets are now `-20px`, matching the `.container` padding. The home `.slick-prev`/`.slick-next` also get `z-index: 1`: the left arrow comes before `.slick-list` in the DOM, so it painted behind the link cards. `.search-explain` changed from `width: 400px` to `max-width: 400px`. Verified in DevTools at 375px.
  - Merged into `dev` (merge commit `b9703bb`, 2026-12-09): nav tabs PR from `feature/nav-tab-names`. All edits are in `js/react/src/header/main.jsx`. Nav tabs read Initiatives · Rare Lichens · Resources · About · Contribute.
    - **Rare Lichens:** only the visible `title` of key `tools` changed from 'Explore'. Keys are kept because `profile` is looked up by key.
    - **Publications hidden:** the entry has `hidden: true`, and the render loop filters it out (the same loop for desktop and mobile). Delete that line to bring the tab back. The pages stay reachable by URL.
    - The links under Rare Lichens are unchanged (Mapping, Identify Plants, …); they may need rethinking later.
  - Merged into `dev` (2026-12-12): the `docs/handoff-cleanup` PR closed out plan `261126-palette-images`.
  - Merged into `dev` (2026-12-12, PR #8, `aac45ff`): Initiatives PR from `feature/initiatives-page`. No plan folder.
    - **Page:** `pages/initiatives.php`, using the `pages/mission.php` layout. It has a bracketed placeholder intro and four placeholder sections generated by a PHP `foreach` over the `$initiatives` array (ids `initiative-1`…`initiative-4`, usable as `#` anchors). Photo slots are gray Bootstrap `embed-responsive-4by3` boxes; replace each with `<img class="figure-img img-fluid">`.
    - **Direct-link tab:** a `DROPDOWNS` entry can have a top-level `href` (Initiatives does). It still needs `children: []`, because `componentDidMount` loops over every entry's children; without it the header crashes. `componentDidMount` prefixes `clientRoot` to the `href` and sets `currentAncestor` when it matches `currentPage` (PHP's `SCRIPT_NAME`). The render loop returns the new `HeaderLink` component (`li.nav-item > a.nav-link.header-link`) for those entries.
    - **Styles:** in `theme.less`, `.header-link.nav-link` joins the rounded-corner and padding rule (`.dropdown-toggle.nav-link`) and the hover list. This is scoped with its own class because the footer also uses `.nav-link`. In `header.less`, the mobile sizing is on `a.nav-link`, and the `+` is on `&.dropdown-toggle::after` only.
    - **Dropdown-highlight quirk** (why there are no per-section `#anchor` links yet): the current-page check compares pathnames only, so several anchor links to the same page would all highlight at once.
  - Merged into `dev` (2026-12-12, PR #9, `ea4381c`): style rename from `refactor/style-names`. Mixin `.text-drk-grn()` became `.text-strong()`, and class `.text-light-green` became `.text-heading` (names match the `@text-strong` / `@text-heading` variables). The unused `.bg-light-grn()` was deleted. No visual change. Not renamed: `--oregonflora-light-green` in `css/symbiota/customizations.css` (a separate Symbiota stylesheet) and `.drk-grn` in the unused `header.bak.php`.
  - Merged into `dev` (2026-12-12, `f5b70bd`): banner photos from `feature/banner-photos`.
    - **Images:** `images/header/banner-initiatives.jpg`, `banner-about.jpg`, `banner-rare.jpg`, each 2000x400 at 77–107 KB. They were made by `~/make-banners.php` (PHP GD, outside the repo) from the originals in `C:\Users\balde\Pictures\LCA website\`: a 5:1 crop at full width (top y = 680 / 130 / 510), a 35% black overlay, JPG q80. To re-crop, change the y value and rerun with `php -d memory_limit=512M`.
    - **Classes:** `theme.less` `.info-page #titlebackground` has `.title-initiatives`, `.title-about`, and `.title-rare` → `banner-*.jpg`, all `background-position: center`. Initiatives uses `title-initiatives`; Mission, Contact and Partners use `title-about`; Jobs stays on `title-leaf` (`h1leaf.png`).
    - **Rare:** "Rare Plants" (`pages/rare-plant-guide.php`) redirects to `rare/index.php` while `$RPG_FLAG = 1` (`config/symbini.php:171`). So the live banner is `#infographic-dropdown` at `rare.less:53`; the policy page banner is at `rare.less:212`. Both now use `banner-rare.jpg`. Garden's `#infographic-dropdown` comes from `garden.less` and is unchanged.
- **Uncommitted:** `includes/donationButton.php` and `includes/minimalheader.php` are untracked; they're mine and stay out of all commits. At the 2026-12-12 wrap-up, Claude recommended committing this Handoff on `docs/handoff-2026-12-12` with a PR, to start the next session clean. If `git status` still shows `M CLAUDE.md`, that didn't happen; fold it into the next commit.
- **Start of next session:**
  1. Ask the user to run `git status --short` and `git --no-pager log --oneline -1` in `~/symblca`. Expect only the two `?? includes/` files, and `(HEAD -> dev, origin/dev)` on one line. If the PR for the Handoff branch was merged but not pulled, have them `git pull` first and confirm `Fast-forward`.
  2. Suggested first task: a small `chore/cleanup` branch that removes the unused images (`home.jpg`, `h1casrub2.jpg`, after a search shows no references) and fixes the `darkgreen` banner fallback.
- **Learned (2026-12-12):**
  - Before restyling a page, confirm which file actually renders it: check the address bar after clicking, and look for redirects and feature flags such as `$RPG_FLAG`.
  - After `git pull`, read the output: it must say `Fast-forward` (or list files). A silently skipped pull left local `dev` at `cf00dff`; the next feature branch then started from it, and its PR conflicted on `CLAUDE.md`. The fix was `git merge origin/dev` on the branch plus `git checkout --ours CLAUDE.md`.
  - Claude's Handoff edits make `CLAUDE.md` dirty, and that blocks `git switch`, `merge` and `stash pop`. During those sequences, Claude holds off editing `CLAUDE.md` until the user confirms the git step is done, or the user commits the Handoff first.
  - After `git stash pop`, check for `CONFLICT`. On a conflict, the stash is kept and the file gets markers.
- **Next up (ideas, not started):**
  - Replace the Initiatives placeholder text and photos with real content; give each initiative its own link when it gets its own page.
  - Replace the placeholder logo with the final one, ideally with a real wide/small version for the 87x50 slot.
  - After the final logo is in, `git rm` the unused `images/header/oregonflora-logo*.png`.
  - Replace remaining green image assets (magnifier icons, garden view-toggle icons); deferred by choice.
  - Remove the unused `images/home.jpg`. Also now unused after the banner work: `images/header/h1casrub2.jpg` (1.2 MB; only `h1leaf.png` is still referenced, by `jobs.php`'s `title-leaf`). Check `h1redberry`/`h1blueberry`/`h1calcox2` too.
  - The `.info-page #titlebackground` fallback `background-color: darkgreen` (`theme.less` around line 489) is a palette leftover.
  - Look at `--oregonflora-light-green` in `css/symbiota/customizations.css` (lines 48, 228): a hue-named CSS variable in the Symbiota stylesheet.
  - Delete stale local branches that are already merged (checked 2026-12-12): `chore/claude-handoff`, `feature/color-palette`, `feature/palette-images`. Use `git branch -d` (the safe delete).
- **Open questions:** none.
