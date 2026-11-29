Good. Here's the full implementation plan — clearly broken into **PHP changes**, **HTML structure changes**, and **JS logic**, so you can review before anything is touched.

---

## The Core Strategy

```
PHP  → generates fixed page shells (no row chunking, no blank rows)
     → passes ALL section data as hidden JSON/data-attributes

JS   → runs after render
     → measures each page's available tbody height
     → calculates how many rows fit per page
     → distributes data rows across pages
     → fills remaining slots with blank <tr> rows
     → fires overflow warning if data > total capacity
```

---

## Phase 1 — PHP Changes

### Remove RPP chunking — use fixed page shells instead

Currently PHP does:
```php
$RPP = 12;
$salaryChunks   = $salaryHistory->chunk($RPP);
$wagesPageCount = max(4, $salaryChunks->count()); // page count driven by data
```

New approach:
```php
// Page counts are FIXED by service book rules — not driven by row count
$ownerPageCount  = 4;  // always Pg 2-5
$wagesPageCount  = 4;  // always Pg 6-9
$leavePageCount  = 4;  // always Pg 10-13
$conductPageCount = 3; // always Pg 14-16

// No chunking — pass ALL data flat; JS distributes across pages
// (keep $salaryHistory, $yearlyLeaveRecords, etc. as-is)
```

### Embed all section data as JSON in a `<script>` tag

Add one `<script>` block after `@endphp` that serializes all section data for JS:

```html
<script id="sb-data" type="application/json">
{
  "owner": @json($ownerRows->values()),
  "wages": @json($salaryHistory->values()),
  "leave": @json($yearlyLeaveRecords->values()),
  "conduct": @json($conducts->values())
}
</script>
```

---

## Phase 2 — HTML Structure Changes

### Each section page gets data attributes

```html
{{-- Page shells — no rows rendered by PHP --}}
@for ($p = 0; $p < $wagesPageCount; $p++)
<section class="page"
         data-sb-section="wages"
         data-sb-page-index="{{ $p }}"
         data-sb-section-total="{{ $wagesPageCount }}">
    <div class="hd">...</div>
    <h2>তৃতীয় অংশ: ...</h2>
    <div class="wide">
        <table>
            <thead>
                <tr>... column headers ...</tr>
                <tr>... sub-headers ...</tr>
            </thead>
            <tbody>
                {{-- LEFT EMPTY — JS fills this --}}
            </tbody>
        </table>
    </div>
    <div class="sign">
        <span>{{ $empName }}</span>
        <span>পৃষ্ঠা {{ $en2bn($pgNum) }}</span>
    </div>
</section>
@endfor
```

### Row templates (hidden, one per section)

Each section needs a hidden `<template>` element that JS clones for each data row and each blank row:

```html
{{-- Wages data row template --}}
<template id="tmpl-wages-row">
    <tr data-sb-row="data">
        <td class="effDate"></td>
        <td class="desig"></td>
        <td class="c basic"></td>
        <td class="c house"></td>
        <td class="c medical"></td>
        <td class="c">—</td>
        <td class="c allowance"></td>
        <td class="c pf-total"></td>
        <td class="c pf-worker"></td>
        <td class="c pf-employer"></td>
        <td class="c">&nbsp;</td>
        <td class="c">&nbsp;</td>
    </tr>
</template>

{{-- Wages blank row template --}}
<template id="tmpl-wages-blank">
    <tr data-sb-row="blank">
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
    </tr>
</template>
```

---

## Phase 3 — JavaScript Logic

### Step-by-step flow after DOM ready

```
1. Read all section data from <script id="sb-data">
2. For each section (owner / wages / leave / conduct):
   a. Find all pages belonging to this section (data-sb-section="wages")
   b. For each page, measure available tbody height:
        availH = page.clientHeight
                 - paddingTop - paddingBottom
                 - hd.offsetHeight - h2.offsetHeight
                 - thead.offsetHeight
                 - sign.offsetHeight
   c. Determine min row height (measure a hidden sample row OR use fixed min: 28px A5, 36px A4)
   d. rowsFitOnPage = Math.floor(availH / minRowH)
   e. totalCapacity = sum of rowsFitOnPage across all section pages
   
3. If sectionData.length > totalCapacity → push to warningsList

4. Distribute data rows across pages:
   - Page 0: rows 0 → rowsFit[0]-1
   - Page 1: rows rowsFit[0] → rowsFit[0]+rowsFit[1]-1
   - etc.
   
5. For each page:
   a. Clone data row template, populate fields from JSON, append to <tbody>
   b. Calculate exact rowH = floor(availH / rowsFitOnPage)
   c. Set each <tr> style.height = rowH + 'px'
   d. Fill remaining slots with blank row template clones at same height

6. If warningsList is not empty → show warning UI
```

### Overflow Warning UI

A fixed banner that appears at the top of the preview frame:

```html
<div id="sb-overflow-warning" style="display:none; position:fixed; top:0; left:0; right:0;
     background:#fef3c7; border-bottom:2px solid #f59e0b; padding:10px 16px; z-index:9999;">
    <strong>⚠ Overflow Warning:</strong>
    <span id="sb-overflow-msg"></span>
    <br>
    <small>These records exceed the dedicated pages for this section.
           Please review the original data or extend the page count.</small>
</div>
```

JS populates it like:
```
"মালিক ও চাকরি section: 15 records but only 12 rows available across 4 pages (3 overflow)."
"চাকরির রেকর্ড section: 18 records but only 16 rows available across 4 pages (2 overflow)."
```

---

## Summary Table

| Layer | Current | New |
|---|---|---|
| PHP `$RPP` | Fixed 10 or 12 | Removed |
| PHP chunking | `$salaryHistory->chunk($RPP)` | Removed |
| PHP page count | Driven by data | **Fixed by rule** (4/4/4/3) |
| PHP empty rows | `@for` blank `<tr>` loop | Removed |
| HTML rows | Rendered by PHP | **Empty `<tbody>`, filled by JS** |
| HTML data source | Inline Blade | `<template>` + JSON `<script>` |
| JS role | None | Measure → distribute → fill blank rows |
| Overflow | Silent (data cut off) | **Warning banner with row counts** |
