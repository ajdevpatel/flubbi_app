# DHANSAHAY website — puri samaj (design + workflow)

Source: https://dhansahay.vercel.app/
Tapas ni tarikh: 2026-12-05
Kevi rite tapasyu: sitemap na badha pages + app-flow na hidden routes (kul 43 pages) download karya, JavaScript bundles mathi apply / login / checkout / portal no logic vanchyo, ane desktop + mobile screenshots joya.

Nondh: jya "(andaj)" lakhyu che e vastu code ma sidhi nathi dekhai, structure parthi samjeli che.

---

## 1. Aa site shu che ane kona mate che

- DHANSAHAY Surat, Gujarat ni **loan consultancy / loan facilitation** company che.
- E pote **lender nathi** (bank ke NBFC nathi). Loan approve, rate, amount, disbursal badhu lender nakki kare che. Aa vaat site par lagbhag darek page par lakheli che.
- Target users:
  - Salaried (pagardar)
  - Self-employed (professional / freelancer)
  - Business owner (dukan, firm, company)
- Be j loan product che:
  - **Personal Loan**: ₹50,000 thi ₹5,00,000
  - **Business Loan**: ₹1,00,000 thi ₹10,00,000
- Home renovation, property, medical, education, wedding, travel e badha alag product nathi. E badha **personal loan na purpose** che, fakt marketing mate alag pages banavya che.
- Home loan, mortgage, loan against property site par nathi.

### Kamani nu model

- Website, calculators ane loan discovery profile **free** che.
- Paisa **DHANSAHAY Premium Membership** mathi ave che:
  - Fee ₹499.00 + GST 18% (₹89.82) = **₹588.82**
  - Validity 6 mahina
  - Membership hoy to j DHANSAHAY "assisted application" kare (expert + lenders sathe madad + tracking portal).
  - Membership loan ni guarantee nathi apti, ane lender ne e joiti pan nathi.

### Contact details (site par)

| Vastu | Value |
|---|---|
| Phone | +91 76005 45799 (`tel:+917600545799`) |
| WhatsApp | `https://wa.me/917600545799` |
| Email | info@dhansahay.com |
| Location | Surat, Gujarat, India |

---

## 2. Sauthi mahatva ni vaat: aa fakt frontend demo che

Site par pote "Demonstration" lakhelu che. Real backend haji nathi.

| Feature | Atyare shu thay che |
|---|---|
| OTP | SMS nathi jato. Code hamesha `1234`. |
| Form data | Kyay submit ke store nathi thato. Tab bandh karo etle jato rahe. |
| Session | Browser na `sessionStorage` ma key `ds_demo_journey_v1` |
| Payment | Gateway nathi. "Complete demo purchase" button fakt demo membership chalu kare che. |
| Portal / dashboard | Sample data, statuses simulated |
| Contact form, callback form | Bandh. "Online messages open soon" batave che. |
| CIBIL score check | Button disabled: "Check my score — not yet available" |
| Lenders list | 19 naam "Reference listing" tarike, partnership confirmed nathi |
| Document upload | Nathi ("arrives with the backend") |
| Expert assignment | Nathi ("To be assigned") |

Code ma `POST /api/enquiries` nu call lakhelu che (callback / contact form mate), pan form UI ma bandh rakhelu che.

`robots.txt` ma `Disallow: /` che ane pages par `noindex, nofollow` che, etle aa staging / preview site che.

---

## 3. Tech stack (je dekhay che)

- Next.js (App Router, Turbopack build), Vercel par hosted
- React client components (apply flow, calculators, portal badhu client-side)
- Tailwind CSS (v4 style tokens)
- Validation mate schema library (zod jevu `safeParse`) (andaj)
- Icons: Lucide
- Fonts: Manrope, Inter, Instrument Serif (self-hosted woff2)
- Images: `.webp`, Next image optimizer thi

---

## 4. Badha pages (sitemap)

### 4.1 Marketing
| URL | Page |
|---|---|
| `/` | Home |
| `/about-us` | About |
| `/contact-us` | Contact |
| `/faqs` | FAQs |
| `/membership` | Premium Membership |

### 4.2 Loans
| URL | Naam | Product | Default amount |
|---|---|---|---|
| `/loans` | Loans index | - | - |
| `/loans/personal-loan` | Personal Loan | personal | ₹2,00,000 |
| `/loans/business-loan` | Business Loan | business | ₹5,00,000 |
| `/loans/home-renovation` | Home Renovation | personal | ₹3,00,000 |
| `/loans/property-needs` | For Property's Needs | personal | ₹2,00,000 |
| `/loans/medical-purpose` | Medical Purpose | personal | ₹1,00,000 |
| `/loans/education-purpose` | Education Purpose | personal | ₹1,00,000 |
| `/loans/wedding-purpose` | Wedding Purpose | personal | ₹3,00,000 |
| `/loans/travel-purpose` | Travel Purpose | personal | ₹1,50,000 |

### 4.3 Financial tools
| URL | Tool |
|---|---|
| `/financial-tools` | Tools index |
| `/financial-tools/emi-calculator` | EMI Calculator |
| `/financial-tools/loan-eligibility-calculator` | Eligibility Calculator |
| `/financial-tools/loan-comparison` | Loan Comparison |
| `/financial-tools/interest-calculator` | Interest Calculator |
| `/financial-tools/loan-repayment-calculator` | Repayment Calculator |
| `/financial-tools/prepayment-calculator` | Prepayment Calculator |
| `/financial-tools/personal-loan-emi-calculator` | Personal Loan EMI |
| `/financial-tools/business-loan-emi-calculator` | Business Loan EMI |
| `/financial-tools/cibil-score` | CIBIL Score Guide |

### 4.4 Content
| URL | Page |
|---|---|
| `/blog` | Blog index (articles) |
| `/guides` | Financial guides index |
| `/blog/how-loan-emi-is-calculated` | Loan Basics, 3 Nov 2026, 7 min |
| `/blog/what-shapes-your-cibil-score` | Credit Score, 6 Nov 2026, 7 min |
| `/blog/loan-documents-checklist` | Guide, 13 Nov 2026, 6 min |
| `/blog/how-much-loan-can-you-repay-foir-guide` | Guide, 18 Nov 2026, 7 min |
| `/blog/business-loan-application-step-by-step` | Guide, 24 Nov 2026, 7 min |

### 4.5 Legal
`/privacy-policy`, `/terms-and-conditions`, `/cancellation-and-refund-policy`, `/disclaimer`, `/cookie-policy`, `/grievance-redressal`, `/digital-lending-disclosure`

### 4.6 App flow (sitemap ma nathi)
| URL | Kaam |
|---|---|
| `/apply` | Loan application wizard |
| `/login` | Mobile + OTP login |
| `/membership/checkout` | Membership checkout |
| `/membership/welcome` | Membership confirmation |
| `/portal` | Customer dashboard |

---

## 5. Common layout

### 5.1 Header (sticky)
- Dabi baju logo (`/brand/logo-horizontal.webp`, "DHANSAHAY.com")
- Vachche menu: Home, **Loans** (mega menu), **Financial Tools** (mega menu), **Resources** (mega menu), About Us, Contact Us
- Jamni baju: **Login** (outline pill) + **Apply Now** (navy pill)
- Login thayela hoy to "Login" ni jagya e "Dashboard" (`/portal`) dekhay
- Active link niche nani saffron line

Mega menus:
- **Loans**: 8 loan links + "Not sure which loan fits? → Find your loan" card + quick links (Calculate your EMI, Check eligibility, Compare loan offers) + "View all loan options"
- **Financial Tools**: 7 tools + "EMI by loan type" (Personal / Business) + "All financial tools"
- **Resources**: Blog, Financial Guides, FAQs + latest guide card ("Read now")

Mobile: hamburger thi jamni baju thi drawer khule, andar Loans / Tools / Resources accordion, niche Premium Membership, Login, Apply Now.

### 5.2 Footer
- Brand block: logo, "Clear guidance for every financial step.", social / contact icons
- Contact cards: Call, Email, Location
- 4 link columns: Loans, Financial Tools, Company, Legal
- "Important information" disclaimer (lender nathi, guarantee nathi, OTP share na karo)
- Niche: © 2026 DHANSAHAY, Privacy, Terms, Sitemap, Top

### 5.3 CTA band (lagbhag darek page na ant ma)
"Let's Make Your Next Financial Move Simpler." + Apply Now + Calculate your EMI + Call / WhatsApp / Email

### 5.4 App flow nu alag layout
`/apply`, `/membership/checkout`, `/membership/welcome`, `/portal` par main header / footer nathi. Tya minimal header che:
- Logo + "LOAN APPLICATION / Get started"
- Stepper (Start, Verify, Profile, Loan, Review)
- "Need help?" popover (Call, WhatsApp, Email, Read common questions)
- "Exit" button → confirm dialog: "Leave the application? Your answers are not saved." (Leave / Stay and continue)
- Niche saffron demo strip + "Fill sample details" button

---

## 6. Home page (section pramane)

| # | Section (id) | Shu che |
|---|---|---|
| 0 | Intro splash | Pehli var logo animation (ring, core, word) |
| 1 | Hero | Badge "Personal & business loan consultancy", H1 "Your Financial Goals. *The Right Loan Solutions.*", 3 buttons (Check loan options, Calculate EMI, Apply Now), 3 trust points, photo + floating chips (Illustrative EMI ₹9,415/mo) |
| 2 | Quick planner | "What are you planning for?" 8 chips (Personal, Business, Renovation, Property, Medical, Education, Wedding, Travel), amount slider ₹50K–₹5L, presets ₹1L / ₹2L / ₹3L / ₹5L, live EMI, Apply Now |
| 3 | `#loans` | "A loan for what *matters* to you": 8 photo cards (pehlu motu) + "Not sure which loan fits?" card |
| 4 | `#find-your-loan` | 3 profile tabs: Salaried, Self-employed, Business Owner. Darek ma "What lenders usually look at" + "Loans that often suit this profile" + "Apply as ..." |
| 5 | `#why-dhansahay` | Navy section, 5 numbered points (01–05) |
| 6 | `#personal-guidance` | 4 step guidance + "Start your loan discovery" |
| 7 | `#emi-calculator` | Embedded EMI calculator (Personal / Business tabs) |
| 8 | `#how-it-works` | 4 steps: Share requirement → Basic details → Discuss options → Apply with lender |
| 9 | `#financial-solutions` | 8 loan tabs: uses, lender factors, documents, Apply + Learn more |
| 10 | `#financial-education` | 5 latest articles / guides |
| 11 | `#faqs` | 7 FAQ accordion + Call / WhatsApp / All FAQs |
| 12 | CTA band + footer | |

Hero ane planner na buttons values sathe `/apply` par lai jay che, dakhla tarike `/apply?loan=personal-loan&amount=200000&tenure=24`.

---

## 7. Loan detail page template (8 pages ek j dhancho)

1. Breadcrumb + eyebrow + H1 + description
2. Facts: Loan product, Amount, Security ("None required")
3. Buttons: Apply Now (`/apply?category=<slug>`), Calculate EMI (`#emi`)
4. Photo + "Illustrative EMI" chip + "N documents commonly requested"
5. Sticky sub-nav: Overview, Uses, Eligibility, Documents, Interest rates, Repayment, EMI calculator, FAQs
6. **Overview**: "What is a ...?" + "At a glance"
7. **Possible uses**: 6 cards
8. **General eligibility**: 2 applicant groups (salaried / self-employed, ke business owners / professionals)
9. **Documents**: 3 groups (KYC, income proof salaried, income proof self-employed; business ma KYC, registration, financial)
10. **Interest rates**: numbered factors (credit score, income, FOIR, employer, amount / tenure, relationship)
11. **Repayment**: 5 points (EMIs, tenure, prepayment, NACH auto-debit, missed payments)
12. **EMI calculator** (e loan ni range sathe)
13. **FAQs** (6–7)
14. **Related options** (3 cards)
15. CTA band: "Ready to explore a ... loan?"

Example EMI je pages par batavya che:
- Personal: ₹2L, 2 years, 12% → ₹9,415/mo
- Business: ₹5L, 3 years, 15% → ₹17,333/mo
- Wedding: ₹3L, 2 years, 12% → ₹14,122/mo

---

## 8. Financial tools (calculators)

Badha calculators live che: slider ke input badlo etle result turant badlay. Darek tool page par: calculator + samjuti + formula + "More tools" + FAQs.

### 8.1 Product limits (badhe vaparay che)
| Product | Min | Max | Step | Example rate | Tenure | Default tenure |
|---|---|---|---|---|---|---|
| Personal | ₹50,000 | ₹5,00,000 | ₹5,000 | 12% | 6–60 months | 24 |
| Business | ₹1,00,000 | ₹10,00,000 | ₹10,000 | 15% | 12–60 months | 36 |

### 8.2 EMI Calculator
- Tabs: Personal Loan / Business Loan
- Inputs: Loan amount (product range), Interest rate 1–30% (step 0.05), Tenure (Years / Months toggle, 1–5 yrs)
- Output: Monthly EMI, Principal, Total interest, Total repayment, donut (% interest), principal vs interest bar
- Buttons: "Apply for this amount" → `/apply?loan=&amount=&tenure=`, "View schedule" → `/financial-tools/loan-repayment-calculator?amount=&rate=&tenure=`
- Formula (reducing balance): `EMI = P × r × (1 + r)^n ÷ [(1 + r)^n − 1]`, `r = annual rate ÷ 12 ÷ 100`, `n = months`

### 8.3 Eligibility Calculator (FOIR)
- Inputs: Net monthly income ₹10K–₹10L (default 60,000), Existing EMIs ₹0–₹5L (default 5,000), Rate 1–30% (default 12), Tenure 1–30 years (default 5), FOIR: Cautious 40% / Typical 50% / Higher 60%
- Logic: `allowed EMI = income × FOIR`, `available = allowed − existing EMIs`, pachi e EMI thi ketli loan male e ulti ganatri
- Example: 60,000 income, 5,000 EMI, 50% → available ₹25,000 → ₹11,23,876
- Button: "Check loan options" → `/apply?amount=<amount>`

### 8.4 Loan Comparison
- 2 offers default (Offer A, Offer B), "Add a third offer" thi 3
- Darek offer: Name, Loan amount, Rate, Tenure (months), Fee %, Fixed fee
- Output: Monthly EMI, Total interest, Processing fee, **Total cost of borrowing** (interest + fee)
- Sauthi sasti offer par "Lowest total cost" badge

### 8.5 Interest Calculator
- Mode 1 **Flat vs reducing**: Amount ₹10K–₹1Cr, Rate 1–30%, Tenure 3–120 months. Output: flat ma vadhu ketlu interest, flat rate no reducing equivalent, banne ni EMI.
- Mode 2 **Simple vs compound**: Principal ₹1K–₹1Cr, Rate, 1–30 years, Compounding frequency. Output: banne nu interest ane tafavat.

### 8.6 Repayment Calculator
- Inputs: Loan amount ₹10K–₹5Cr, Rate, Tenure 6–360 months
- Prepayment type: "Extra paid every month" ke one-time part payment ("Paid in month")
- Output: Monthly EMI, "Loan closes in X instead of Y", interest with / without prepayment, interest saved, total repayment
- **Repayment schedule** table (monthly / yearly view)
- URL thi values le che: `?amount=&rate=&tenure=`

### 8.7 Prepayment Calculator
- Inputs: Outstanding principal ₹50K–₹5Cr, Rate, Remaining tenure 6–360 months, Part-payment amount, Prepayment charge 0–5%
- Output be option sathe: "Keep EMI, shorten tenure" ane "Keep tenure, lower EMI", darek ni net saving

### 8.8 Personal / Business Loan EMI
EMI calculator j che, fakt e product preset sathe.

### 8.9 CIBIL Score Guide
- Static guide: score ranges (750–900 Excellent, 700–749 Good, 650–699 Fair, 300–649 Needs work), 5 factors, sudharva na upay
- "Check my score" button disabled (authorised bureau partner avya pachi)
- Callback form bandh

---

## 9. Main workflow: `/apply` (loan application wizard)

Stages (code ma): `start → verify → profile → loan → review → discovery → results → membership`
User ne stepper ma 5 steps dekhay: **Start, Verify, Profile, Loan, Review**.

### Step 1: Start — "Let's find the right loan for you"
| Field | Type | Rule |
|---|---|---|
| `fullName` | text | jaruri |
| `mobile` | tel, `+91` prefix, placeholder `98765 43210` | jaruri, 10 digit |
| `contactConsent` | checkbox | jaruri. "I agree that DHANSAHAY may contact me ... I accept the Terms & Conditions and Privacy Policy." |

- Trust points: No documents to start, No credit check now, Lenders decide approval
- Button: **Get OTP**
- Jo URL ma category hoy to upar "A personal loan for <purpose>" + "You can change this later" dekhay

### Step 2: Verify — "Verify your mobile number"
- 4 alag OTP boxes (auto-focus agal, Backspace / Arrow keys, `autocomplete="one-time-code"`)
- "Code sent to +91 xxxxx" + "Change number"
- OTP rules:
  - Length: 4
  - Expiry: 300 seconds (timer "Code expires in m:ss")
  - Resend: 30 seconds pachi ("Resend in ..." → "Resend OTP")
  - Attempts: 5. Khoto code: "Incorrect code. N attempts left." Badha puri: "Too many incorrect attempts. Please request a new code."
  - Expire thay to: "This code has expired. Please request a new one."
- Button: **Verify & continue**
- Safety line: "DHANSAHAY will never ask for your OTP over a call or message."

### Step 3: Profile — "Your applicant profile"
`employmentType` (radio cards):
| Value | Label | Hint |
|---|---|---|
| `salaried` | Salaried | I receive a monthly salary |
| `self-employed` | Self-employed | Professional or freelancer |
| `business-owner` | Business owner | I run a business or firm |

Pasandgi pramane fields:
| Employment | Fields |
|---|---|
| salaried | `salaryMode` (Cash / Bank account / Cheque), `monthlyIncome` "Take-home salary per month" (min ₹5,000) |
| self-employed | `monthlyIncome` "Average income per month" (min ₹5,000) |
| business-owner | `turnoverRange` "Annual business turnover", `hasCurrentAccount` (Yes / No), `hasGst` (Yes / No) |

Badha mate: `email`, `pincode` (6 digits), `city`, `state` (dropdown)

### Step 4: Loan — "Your loan requirement"
| Field | Detail |
|---|---|
| `loanCategory` | 8 categories (radio cards). Personal ke Business range batave. |
| `loanPurpose` | Pasand karela category na purposes (niche section 13.1) |
| `requestedAmount` | Slider + input, product range ma |
| `tenureMonths` | Radio: 6, 12, 18, 24, 36, 48, 60 months (product ni range ma) |
| Illustrative EMI | Live, example rate par. "This is not a lender offer" |
| `cibil` | Self-declared range dropdown. "We don't check your credit report." |
| `currentMonthlyEmi` | "Total of all existing loan EMIs", 0 chale |

Button: **Save and review**

### Step 5: Review — "Review your details"
- 4 blocks, darek par "Edit" button: Personal details, Employment details, Financial profile, Loan requirement
- `declaration` checkbox (jaruri): "I confirm these details are correct. I understand that DHANSAHAY is not a lender, the CIBIL score above is self-declared ..."
- Button: **Discover loan options**

### Stage 6: Discovery (loading screen)
- Navy background, gold ring progress animation
- "One moment, <name>. We're preparing your loan discovery profile."
- Checklist ek pachi ek tick thay: Personal details, Employment and income, Loan requirement, Self-declared credit information, Lending options to explore
- Button: "View your results"

### Stage 7: Results
Result state kevi rite nakki thay:
- 12 fields check thay (name, mobile, pincode, city, state, employmentType, income ke turnover, currentMonthlyEmi, loanCategory, loanPurpose, amount, CIBIL)
- `profileCompletion = bharela ÷ 12 × 100`
- 100% thi ochu → `additional-info-required`
- 100% → badha lenders list thay → `options-available`
- Lender ek pan na hoy → `no-match`

Koi real eligibility check ke matching nathi. Darek lender par same illustrative EMI batave che.

Screen par:
- "Congratulations, <name>. Your loan discovery profile is ready." (gold tick + sparkle animation)
- "Your requirement" card: Loan product, Category, Purpose, Amount, Repayment period, Illustrative EMI, Profile completion %
- "Unlock personalised loan assistance" → **Get Premium for ₹499 + GST**
- "Potential lenders to explore": pehla 6 dekhay, "Show all" thi badha. Darek card: "Reference listing", Interest rate / Loan amount / Tenure = "Lender-specific", Est. EMI, **Apply Now**
- Lender par "Apply Now": membership na hoy to membership taraf, hoy to "Assistance requested" / "Requested"
- "What happens next": Activate membership → Online consultation → Assisted applications → Lender decides

Result states na labels (code ma badha che, demo ma pehla 3 j vapray che):
| State | Title |
|---|---|
| `profile-completed` | Profile completed |
| `options-available` | Potential lenders to explore |
| `additional-info-required` | Additional information required |
| `no-match` | No matching options right now |
| `lender-assessment-pending` | Lender assessment pending |
| `verified-offer-available` | Verified lender offer available |

### Stage 8: Membership
Results ni andar j membership card + price + "Continue to secure checkout" → `/membership/checkout`. "Back to your results" link che.

### Bija behaviours
- "Fill sample details": ek click ma sample persona bharay (Asha Mehta, 98765 43210, Surat 395007; salaried ₹65,000, self-employed ₹80,000, business turnover ₹10–25 lakh)
- Page chhodta `beforeunload` warning
- Validation error par pehla khota field par scroll + focus
- Buttons ma loading state: "Sending…", "Please wait…", "Verifying…"

---

## 10. Membership flow

### 10.1 `/membership` (marketing page)
- Hero: "Loan assistance that stays with you"
- 6 benefits: Multiple NBFC loan assistance, Online financial consultation, Personalised tracking portal, Dedicated loan expert, Six-month validity, 48-hour processing assistance
- Jamni baju navy **membership card** (mouse sathe 3D tilt, "Premium Member", YOUR NAME, 6 months)
- Price box: ₹499 + GST, Membership fee ₹499.00, GST (18%) ₹89.82, Total payable ₹588.82
- "Continue to secure checkout"
- Membership terms (5 points) + Membership questions (5 FAQ)
- Niche "Total incl. GST ₹588.82 — Get Premium" bar (mobile par sticky, andaj)

### 10.2 `/membership/checkout`
- "Customer information": Full name (as on the card), Mobile (application mathi ave)
- "Payment method": placeholder. "UPI, cards and net banking will appear here once the payment gateway is integrated."
- "What's included" + "Order summary"
- Terms checkbox (jaruri): membership loan ni guarantee nathi + Terms + Cancellation & Refund Policy
- Button: "Complete demo purchase · ₹588.82" → "Activating demo…" → `/membership/welcome`
- Membership pehla thi active hoy to: "Your membership is already active" + "Go to my dashboard"

### 10.3 `/membership/welcome`
- "Welcome to DHANSAHAY Premium" + membership card (naam sathe)
- Member ID, Activated, Valid till
- Benefits list + Next steps
- Buttons: "Go to my dashboard" (`/portal`), "Continue loan assistance" (`/portal#loan-options`)
- Membership na hoy to: "No active membership yet" + "View membership"

---

## 11. `/login`

- Mobile number (`+91`) → **Get OTP** → 4-digit OTP → **Verify & log in**
- Safal thay to `/portal` par jay. `?next=` param hoy to tya jay (dakhla tarike `/login?next=/portal`)
- "New here? Start your loan discovery" → `/apply`
- Jamni baju motu photo

---

## 12. `/portal` (customer dashboard)

Login na hoy to `/login?next=/portal` par mokle.

Blocks:
1. Header: "Customer dashboard", Welcome, Log out
2. Greeting: Good morning / afternoon / evening + naam
3. **Status banner** (state pramane message + main button)
4. **Your loan journey**: progress bar + 5-stage tracker
5. **Loan requirement** card (amount, product, category, purpose, period, EMI) + "View or edit"
6. **Membership** card (active hoy to card, nahi to ₹499 + GST + Get Premium)
7. **Your loan expert**: "To be assigned"
8. **Loan options** (`#loan-options`): lenders list, "Apply Now" thi assistance request
9. **Help and support**: Call, WhatsApp, Email

### 12.1 Tracker na 5 stages
| # | Stage | Samjuti |
|---|---|---|
| 1 | Loan discovery profile | Details, requirement, self-declared credit info |
| 2 | Premium membership | Assisted application unlock |
| 3 | Loan assistance requested | User e lenders pasand karya |
| 4 | Expert review | Expert profile ane documents juve |
| 5 | Lender decision | Lender assess kari ne nakki kare |

### 12.2 Customer states (aa j backend nu status model banse)
| State | Label | Main button | Kya jay |
|---|---|---|---|
| `new-customer` | New customer | Start your loan discovery | `/apply` |
| `incomplete-application` | Incomplete application | Continue application | `/apply?resume=1` |
| `completed-profile` | Completed profile | Unlock loan assistance | `/membership` |
| `membership-pending` | Membership pending | Complete membership | `/membership/checkout` |
| `membership-active` | Membership active | Choose lenders for assistance | `#loan-options` |
| `assistance-requested` | Loan assistance requested | Track your request | `#track-heading` |
| `under-review` | Under review | - | - |
| `additional-info-required` | Additional info required | - | warning box |
| `lender-decision-available` | Lender decision available | - | success box |

---

## 13. Master data (dropdown / options)

### 13.1 Loan categories ane purposes
**personal-loan** (Personal Loan): Personal expenses, Emergency expenses, Family expenses, Home renovation, Medical expenses, Education expenses, Wedding expenses, Travel expenses, Other personal needs

**business-loan** (Business Loan): Business expansion, Working capital, Inventory purchase, Machinery and equipment, Office or shop renovation, Marketing and advertising, Operational expenses, Other business needs

**home-renovation**: Home interiors, Home repairs, Renovation, Festival preparation, Wedding-related home improvements

**property-needs**: Stamp duty, Registration fees, Legal expenses, Property token amount, Brokerage, Society transfer charges, Down payment assistance, Other property-related expenses

**medical-purpose**: Hospital expenses, Medical treatment, Surgery, Emergency medical expenses, Other healthcare expenses

**education-purpose**: School and college fees, Professional courses, Skill development, Competitive examination coaching, Study materials, Laptop and study setup

**wedding-purpose**: Engagement (Sagpan), Ring ceremony, Wedding arrangements, Destination wedding, Catering, Photography, Decoration, Wedding outfits, Honeymoon, Other wedding expenses

**travel-purpose**: Domestic travel, International travel, Family holidays, World tours, Business meetings, Conferences and trade expos, Academic seminars and university visits, Overseas training, Visa expenses, Flights and accommodation

Juna slugs nu mapping (code ma): `home-loan → home-renovation`, `loan-against-property → property-needs`, `medical-loan → medical-purpose`, `education-loan → education-purpose`, `wedding-loan → wedding-purpose`, `travel-loan → travel-purpose`

### 13.2 CIBIL score (self-declared)
`below-550` Below 550, `550-599`, `600-649`, `650-699`, `700-749`, `750-799`, `800-900`, `no-history` No credit history, `unknown` I don't know my score

### 13.3 Salary mode
`cash` Cash, `bank-account` Bank account, `cheque` Cheque

### 13.4 Annual business turnover
`below-1l` Below ₹1 lakh, `1l-5l` ₹1 lakh – ₹5 lakh, `5l-10l` ₹5 lakh – ₹10 lakh, `10l-25l` ₹10 lakh – ₹25 lakh, `above-25l` Above ₹25 lakh

### 13.5 Tenure options
6, 12, 18, 24, 36, 48, 60 months

### 13.6 States
Bharat na badha states + union territories (Andaman and Nicobar Islands thi West Bengal sudhi) dropdown ma.

### 13.7 Lenders (reference listing, badha "unverified")
Tata Capital, L&T Finance, Hero FinCorp, Fullerton India, Chola, InCred Finance, Ujjivan, Lendingkart, Fibe, PaySense, CASHe, MoneyTap, Upwards, WeRize, Faircent Pro, MoneyAse, InvestKraft, Credizy, Moneycontrol

Darek lender ma: `id`, `name`, `verification` (unverified), `applicationUrl` (null), `sources`. Card par naam na pehla aksharo no avatar.

---

## 14. Data structure (frontend ma je shape che)

```
draft
├─ applicant         fullName, mobile, email, pincode, city, state
├─ financialProfile  employmentType, salaryMode, monthlyIncome, turnoverRange,
│                    hasCurrentAccount, hasGst, currentMonthlyEmi
├─ requirement       loanProduct, loanCategory, loanPurpose, requestedAmount, tenureMonths
├─ selfDeclaredCibilScore
└─ consents          contact, declaration

membership           status, memberId, activatedAt, expiresAt
session              stage, applicationStatus, signedIn, requestedLenders[], category
```

- `draft` (form na javab) fakt memory ma rahe che, refresh par jato rahe.
- `sessionStorage` (`ds_demo_journey_v1`) ma fakt: `stage`, `applicationStatus`, `membership`, `signedIn`, `requestedLenders`, `category`.
- Demo IDs: OTP challenge `OTP-XXXXXX`, order `DEMO-ORDER`, member `DEMO-...`.

### URL parameters
| Param | Kya | Kaam |
|---|---|---|
| `loan` | `/apply` | product / category preselect (`personal-loan`, `business-loan`) |
| `category` | `/apply` | purpose category preselect (`wedding-purpose` vagere) |
| `amount` | `/apply`, repayment calc | amount prefill (range ma clamp thay) |
| `tenure` | `/apply`, repayment calc | months |
| `rate` | repayment calc | interest rate |
| `employment` | `/apply` | `salaried` vagere |
| `resume` | `/apply?resume=1` | adhuri application chalu rakhe |
| `next` | `/login` | login pachi kya javu |

---

## 15. Content pages

### 15.1 FAQs (`/faqs`)
6 groups: About DHANSAHAY, Applying for a loan, Eligibility, EMI and repayment, Credit score, Privacy and safety. Ant ma "Still have a question?"

### 15.2 Blog article template
Breadcrumb → category tag + date + read time → H1 → intro → content sections → **Key takeaways** → "Questions on this topic" → "Explore related loan options" → "Related articles and guides" → CTA band

### 15.3 About
Who we are → What we value (Transparency, Responsible borrowing, Respect for your data, Genuine assistance) → How we help (4 steps) → Surat contact strip

### 15.4 Contact
4 contact cards + support photo + safety note + "Send us a message" (form bandh, fakt Call / WhatsApp / Email buttons)

### 15.5 Legal pages (headings)
- **Privacy Policy**: Information we collect, How we use, When we share, Credit information, Retention, Security, Your rights, Contact
- **Terms & Conditions**: Our services, No guarantee of a loan, Membership fee and validity, Your responsibilities, Payments to lenders, Limitation of liability, Governing law
- **Cancellation & Refund**: What the fee pays for, When refund male, When na male, How to request, Timelines, Taxes
- **Digital Lending Disclosure**: Our role, RBI framework, What you should receive from a lender, Lending partners, Data handling, Fraud thi bachav, Complaints
- **Grievance Redressal**: Step 1 support team, Step 2 Grievance Officer (info@dhansahay.com), What happens next, Lender complaints, Privacy complaints
- **Disclaimer**, **Cookie Policy**

---

## 16. Design system

### 16.1 Colors
| Naam | Hex | Kya vapray |
|---|---|---|
| navy-700 | `#1b2e82` | Primary buttons, links |
| navy-800 | `#142468` | Headings, active text |
| navy-900 / 950 / 1000 | `#0d1a4f` / `#08113a` / `#050b29` | Dark sections, footer, result panels |
| royal-500 / 600 | `#3d63ea` / `#2b4fd6` | Slider fill, highlights |
| royal-50 / 100 | `#f2f5ff` / `#e3eafd` | Halka blue backgrounds |
| saffron-500 | `#e88a10` | Main CTA (Apply Now), accents |
| saffron-50 / 100 / 700 | `#fff8ec` / `#fdeed6` / `#a95d00` | Demo strip, eyebrow text |
| gold-300 / 400 / 500 | `#e9cd88` / `#d8b162` / `#c29544` | Premium / membership |
| ink | `#0b1433` | Main text |
| ink-soft | `#364266` | Secondary text |
| muted | `#59647f` | Hints, captions |
| line / line-strong | `#e1e6f1` / `#cbd3e6` | Borders |
| surface / surface-2 | `#f6f8fc` / `#edf1f8` | Page background, input background |
| success-600 | `#127a4b` | Success |
| danger-600 | `#c0322b` | Errors |

### 16.2 Typography
- **Manrope**: headings (bold, tight)
- **Inter**: body text
- **Instrument Serif italic**: heading na accent shabdo ("*The Right Loan Solutions.*", "*matters*", "*your profile*")
- Eyebrow labels: nana, uppercase, letter-spacing, agal nani saffron line
- Rupee sign mate alag font subset (₹ barabar dekhay e mate)

### 16.3 Shapes ane components
- Buttons: full pill. Primary navy, CTA saffron, secondary white outline. Jamni baju arrow icon.
- Cards: white, radius 18–24px, halki border + soft shadow
- Inputs: mota, rounded, focus par navy border
- Sliders: navy / royal fill, gol thumb
- Radio cards: selected par navy border + tick
- Accordion (FAQ): "+" icon
- Stepper: patli lines, active saffron
- Dark panels: navy gradient + halka circle / grid patterns
- Photo cards: niche dark gradient, upar number (01–08) + title

### 16.4 Animations
Intro splash (ring, core, word), scroll par fade-up reveal (stagger sathe), hero chips float, membership card tilt + sheen, discovery ring progress, result par gold tick + sparkles, step change par step-in.

### 16.5 Responsive
- Desktop: 2 column layouts, mega menus
- Mobile: single column, drawer menu, loan cards horizontal swipe ("Swipe to see all loan types"), sticky bottom bars

### 16.6 Images
```
/brand/      logo-horizontal.webp, logo-stacked.png, symbol.webp, og-default.jpg,
             intro-core.webp, intro-ring.webp, intro-word.webp
/images/hero/     hero-main.webp
/images/loans/    personal-loan, business-loan, home-renovation, property-needs,
                  medical-purpose, education-purpose, wedding-purpose, travel-purpose (.webp)
/images/people/   salaried-professional, self-employed, business-owner, entrepreneur,
                  working-couple, family (.webp)
/images/topics/   emi-planning, credit-score, documents, budgeting, business-growth (.webp)
/images/about/    consultation.webp
/images/contact/  support.webp
```

---

## 17. Real banavva mate shu khute che (backend list)

1. **OTP**: real SMS gateway, expiry, resend limit, attempts limit, rate limiting
2. **Database**: users, applications, memberships, payments, lender requests, enquiries, status history
3. **Auth / session**: mobile + OTP login, device badlay to pan resume
4. **Application save**: darek step par save, `resume=1` real kare
5. **Payment gateway**: ₹588.82 membership, GST invoice, refund flow
6. **Membership**: member ID, activated / expiry date (6 mahina)
7. **Lender assistance request**: user kaya lenders pasand kare e save
8. **Admin panel**: applications jova, expert assign karva, status badalva (section 12.2 na states), lender decision nakhva
9. **Document upload** (additional info required mate)
10. **Enquiry / callback forms**: `POST /api/enquiries` (fullName, mobile, message, source, consent)
11. **Notifications**: SMS / WhatsApp / email
12. **Credit bureau integration** (CIBIL check): site par "coming" lakhelu che
