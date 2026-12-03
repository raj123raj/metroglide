# MetroGlide Transit – Improvement Register

## Purpose
Record issues identified during Batch 11 system testing and peer review, decide which improvements should be implemented, and track their verification.

## Improvement decision guide
- **Accepted:** The improvement is relevant and will be implemented.
- **Deferred:** The improvement is useful but outside the current delivery scope or time.
- **Rejected:** The suggestion is not suitable; record the reason.
- **Completed:** The change has been implemented and verified.

## Improvement register

| ID | Source (test / peer) | Finding or feedback | Priority | Decision | Planned action | Owner | Status | Retest / evidence |
|---|---|---|---|---|---|---|---|---|
| IMP-001 | | | High / Medium / Low | | | | Open | |
| IMP-002 | | | High / Medium / Low | | | | Open | |
| IMP-003 | | | High / Medium / Low | | | | Open | |
| IMP-004 | | | High / Medium / Low | | | | Open | |

## Suggested areas to review
Use these only as prompts. Add an item only if testing or peer feedback supports it.

- Clearer validation messages and form guidance.
- Consistent navigation and page layout.
- Better empty-state messages when no records are available.
- Improved mobile and small-screen layout.
- Clear confirmation before cancellation or deletion.
- More useful report filters and clearer labels.
- Better handling of unavailable or invalid schedule data.
- Accessibility improvements such as labels, contrast and keyboard navigation.

## Future enhancements outside the current implementation
The original project brief also mentions capabilities not currently implemented, including live vehicle tracking and ETA, multimodal journey planning, digital fare receipts, downloadable travel reports, driver compliance document management, maintenance document management, alerts and service announcements, and secure messaging. Record these as future development requirements unless they are actually implemented in a later version.

## Review and closure
For each completed improvement:
1. Link it to a test case or peer feedback item.
2. Record the files changed and Git commit.
3. Repeat the relevant test.
4. Record the actual retest result and evidence.
