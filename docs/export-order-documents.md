# Export order documents

From Projects → export order → **مستندات العرض والفاتورة**. Existing registration, manufacturing, and export workflow templates are unchanged.

- Choose shipping only (no goods sold by SO PHARMA) or full export, and the paperwork owner separately.
- The origin and destination countries and points are required. Air shows actual, volumetric and chargeable weight. Sea distinguishes FCL/LCL. Road distinguishes FTL/LTL.
- The CEO saves the draft, reviews and approves the quote, records a reference for customer acceptance, then generates the proforma from the approved quote. Approved snapshots do not change.
- The approved quotation and proforma can be printed or saved as PDF from the browser. No files are sent automatically.
- Scoped accounting users or the CEO attach only the invoice PDF already issued by accounting. One invoice reference per order; normalized references are unique. No new official invoice is generated; scope and terms do not change accounting records.
- Uploads are on the framework local private disk and downloads require an authorized signed-in user. There is no public link.
- Deploy only after PHP CI, take a backup, and migrate the target SO PHARMA OS database. No SO EXPO or WordPress changes.
