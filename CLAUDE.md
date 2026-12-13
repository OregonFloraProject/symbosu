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
- **Checked-out branch:** `dev`, pulled after merging the `docs/handoff-cleanup` PR (2026-12-12).
- **Current state:**
  - Merged into `dev`: color palette (PR #1, plan `261122-color-palette`), CLAUDE.md handoff (PR #2), gray-tinted lichen spore header photo (plan `261126-palette-images`), placeholder Lichen Conservation Alliance header logo (`feature/header-logo`): `images/header/logo-tall.png` (174x244) and `logo-wide.png` (174x100, made with PHP GD from `C:\Users\balde\Pictures\Logo_temp.png`).
  - Merged into `dev`: PR #5, mobile home-page overflow fix in `js/react/src/less/theme.less` (commit `9135bcd`; no plan folder). (PR #37 was opened by mistake on the upstream `symbosu` repo, because GitHub defaults a fork's PR base to its parent; it is now closed. When opening a PR, set base repository to `ebalderas1/symblca`.)
  - Merged into `dev` (merge commit `b9703bb`, 2026-12-09): nav tabs PR from `feature/nav-tab-names` (commit `9f752b3`). No plan folder, small change. All edits are in `js/react/src/header/main.jsx`. Nav tabs now read Initiatives · Rare Lichens · Resources · About · Contribute.
    - **Rare Lichens:** only the visible `title` of key `tools` changed from 'Explore'. Keys are kept because `profile` is looked up by key.
    - **Publications hidden:** the entry has `hidden: true`, and the render loop filters it out (`Object.keys(this.state.dropdowns).filter(...)`, the same loop for desktop and mobile). Delete that line to bring the tab back. The pages stay reachable by URL.
    - **Initiatives:** a placeholder tab (`children: []`), first in `DROPDOWNS`, because object key order sets tab order. `HeaderDropdown` renders `.dropdown-menu` only when `React.Children.count(props.children) > 0`, so an empty tab opens nothing. The caret still shows, because the mobile LESS styles hang off `.dropdown-toggle`.
    - The links under Rare Lichens are unchanged (Mapping, Identify Plants, …); they may need rethinking later.
  - PR #5 details (mobile overflow, `theme.less` home section): the carousel's next arrow at `right: -30px` (inside the `max-width: 580px` media query) stuck 10px past a 375px screen; the arrow offsets are now `-20px`, matching the `.container` padding. The home `.slick-prev`/`.slick-next` also get `z-index: 1`: the left arrow comes before `.slick-list` in the DOM, so it painted behind the link cards. `.search-explain` changed from `width: 400px` to `max-width: 400px`. Verified in DevTools at 375px: page width = viewport, no elements past the edge.
  - Merged into `dev` (2026-12-12): `docs/handoff-cleanup` PR closed out plan `261126-palette-images` (PLAN.md says merged/closed) and committed a Handoff refresh.
- **Uncommitted:** `includes/donationButton.php` and `includes/minimalheader.php` are untracked; they're mine and stay out of all commits. `CLAUDE.md` has Handoff edits. On 2026-12-12, `git stash pop` hit a conflict in this section. Claude resolved the markers by hand, keeping the newer text. The palette-images `PLAN.md` on disk still shows the pre-merge text, so local `dev` likely never pulled the merge. Pending: back up `CLAUDE.md`, clear the unmerged state, drop the stash, `git pull`, and restore the backup.
- **In progress (2026-12-12):** filling the Initiatives tab with placeholder content: a new `pages/initiatives.php` (copied from the `pages/mission.php` layout, four placeholder initiative sections, gray Bootstrap `embed-responsive` boxes for photos) and one dropdown link in `js/react/src/header/main.jsx`. No plan folder (small change). Branch to use: `feature/initiatives-page`. `pages/initiatives.php` was created and loads with four sections (2026-12-12). Change of plan: the Initiatives tab will link directly to the page, not open a dropdown. The design: an optional top-level `href` on a `DROPDOWNS` entry (keep `children: []`, because `componentDidMount` loops over it); a new `HeaderLink` component (`li.nav-item > a.nav-link`, no `dropdown-toggle`); the render loop picks `HeaderLink` when `href` is set. In `header.less` (around line 337), the mobile sizing moves from `a.nav-link.dropdown-toggle` to `a.nav-link`, and the `+` `::after` stays on `&.dropdown-toggle`. `main.jsx` edits done (2026-12-12). Sharp corners on the highlighted tab are fixed: `HeaderLink`'s `<a>` has an extra class `header-link`, added to the rounding rule (`theme.less` around line 188) and the hover list (around line 206). It's scoped this way because the footer also uses `.nav-link`. The `header.less` mobile change is applied (line 337 `a.nav-link`, with `&.dropdown-toggle::after` holding the `+`). The user verified corners and hover. Now: committing 5 files on `feature/initiatives-page` and opening a PR.
- **Next up (ideas, not started):**
  - If not done at the end of 2026-12-09: `npm run build` and `git branch -d feature/nav-tab-names`.
  - Replace the Initiatives placeholder text and photos with real content; give each initiative its own dropdown link when it gets its own page.
  - Replace the placeholder logo with the final one, ideally with a real wide/small version for the 87x50 slot.
  - After the final logo is in, `git rm` the unused `images/header/oregonflora-logo*.png`.
  - Rename hue-named styles that now render gray: `.text-drk-grn()`, `.bg-light-grn()`, `.text-light-green`.
  - Replace remaining green image assets (magnifier icons, garden view-toggle icons); deferred by choice.
  - Remove the unused `images/home.jpg`.
- **Open questions:** none.
