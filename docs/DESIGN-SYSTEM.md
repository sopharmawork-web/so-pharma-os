# SO PHARMA OS — Approved design system

Approved by CEO, 19 December 2026. Enterprise Minimalism. Independent from SO EXPO.

## Visual tokens
- Navy #142B3B; teal #147D80; surface #F6F7F9; white #FFFFFF; text #253342; border #DFE4E9; muted #75818D.
- IBM Plex Sans Arabic and Inter preferred, with system font fallback; self-host licensed fonts when available.
- Compact 4–6px radii, restrained borders, no decorative gradients, glass effects, oversized cards or unnecessary welcome banners.
- Responsive RTL/LTR; keyboard navigation, visible focus, accessible contrast and semantic controls.

## Layout
White compact sidebar grouped by workspace; top bar with search, notifications and user menu. Dense but readable tables, consistent filters and actions. Executive dashboard uses a compact KPI strip, operational project table, trends and decision queue. Tasks use list/board and detail panel; projects use milestones and timeline; client records use tabs. Mobile sidebar collapses with accessible labels.

## Implementation constraints
Preserve existing routes, authorization, CSRF and workflows. No fabricated production data. Prefer shared Blade layout and reusable components; CSS tokens centralized. Tailwind/Alpine/Lucide/ECharts are proposed dependencies, not mandatory until verified with hosting and build pipeline. No integration with SO EXPO.

## Acceptance
Review actual rendered pages at desktop and mobile sizes, both locales; verify keyboard navigation, contrast, overflow, forms, error states, empty states and permissions. No claim of completed UI until actual pages are implemented and tested.
