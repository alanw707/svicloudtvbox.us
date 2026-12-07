# Troubleshooting reference review — 2026-09-19

## Scope and evidence
Analysis only; no website changes or publishing authorized in this review.

- Reference supplied by Alan: https://share.google/hmtRQd7g8wyGZVwgE redirects to https://us.svicloudnet.com/pages/troubleshooting
- Our live page: https://svicloudtvbox.us/zh/guides-troubleshooting/
- Internal support evidence: Second Brain `brain-docs/projects/svicloudtvbox/troubleshooting-kb.md`, especially September 6 installer resolution and September 13 hotspot confirmation.
- Fetched both pages today. Raw reference HTML contains 49 native details accordions with Traditional Chinese/English answers. Initial readability extraction omitted these. Reference is evidence of another site's advice, not independent verification of hardware behavior or official manufacturer authority.

## Recommendation
Adapt topic coverage and self-service structure in original wording; do not copy its answers verbatim. Improve the existing troubleshooting URL in EN, Traditional Chinese and Simplified Chinese rather than creating dozens of thin articles.

### Highest-value content
1. Download/SSL failures: distinguish installer page from download endpoint; date/time and browser checks, then an optional hotspot comparison. Customer-confirmed hotspot success is evidence of a network-dependent difference, not proof of DNS/ISP blocking. Do not recommend repeated factory resets.
2. Remote: distinguish infrared working from Bluetooth/voice failure, pair using model-verified instructions, and stop repeated troubleshooting when the same failure returns after reset/replacement.
3. Audio/display: mute/input checks, direct-to-TV comparison, PCM as a reversible compatibility test, lip-sync settings; separate optical connector fit from software audio configuration.
4. Buffering: compare channels/apps and Ethernet versus Wi-Fi; one failing stream suggests but does not prove a source-side fault.
5. Recovery/update: model-specific procedure, safe checks before data-erasing reset, explicit escalation and no repeat-reset loop.
6. Contact handoff: ask for model, symptom, error photo, connection type and steps tried; use already-known order information. Clearly label human support as email and phone as AI assistance.

### Useful reference patterns
Short expandable answers, cache-versus-data distinction, links to setup/apps/warranty, USB mouse as a conditional temporary navigation option. Organize by symptom category rather than copying its long flat list of 49 entries. Use model badges and stop/ask-support conditions. Keep localized pages separate rather than placing two full languages in every answer.

## Claims to reject or verify first
- Paperclip/AV-port reset, generic pairing combinations, adapter voltage/current/connector, MicroSD expansion and phone remote compatibility all need model-specific verification.
- Reference says one frozen channel proves the box/network are fine; this is too categorical.
- Reference treats Google Play Services errors as sync errors and Wi-Fi-without-internet as router failure; neither is established from the symptom alone.
- DNS is not a guaranteed streaming-speed improvement; avoid static-IP configuration as a generic first step.
- Do not promise VPN access to region-restricted services.
- Do not reproduce Filmax downmix claims without testing; optical is not a universal TrueHD/DTS-HD solution.
- USB formatting requires backup/data-loss warning and filesystem compatibility checks.
- No generalized full-volume instructions or reset without a data-loss warning.

## Our live-page corrections found
- Intro/model labels still emphasize 10P+/10S despite 15P being active.
- Remove wording that 15 Mbps ensures smooth 4K; requirements vary by stream, service and network stability.
- No offered update does not prove firmware is current; model, rollout and update-server reachability matter.
- An eight-second physical power-button instruction is not valid universally; verify each model.
- Pairing combo on our page differs from the reference; do not substitute either without model evidence.
- Existing recovery guidance must be scoped to verified models; internal KB also contains a conflicting legacy paperclip template that should not be promoted to public copy.
- Troubleshooting page currently interrupts the steps with a large product sales module and repeats another at the bottom. Prefer support resolution first and one quiet optional comparison link at the end.

## Proposed first release and verification
Refresh existing EN/ZH/ZH-CN page with 8–12 prioritized symptom cards; add confirmed download/hotspot guidance and Bluetooth recurrence escalation; correct the claims above. No new diagnosis for the unresolved optical-port case. Verify real-device menu/button instructions before publishing, language links, mobile accordions/accessibility, support handoff, and absence of unsupported promises. Measure support usefulness/recurrence, not raw organic visits alone.

No deployment performed. Existing unrelated untracked research files preserved.
