<a id="top"></a>

<div align="center">
  <img src="assets/resource-banner.svg" alt="ReSource — Recovering Resources. Creating Value." width="100%">

  <p>
    <a href="https://github.com/builtbyrehan/ReSource">
      <img src="https://img.shields.io/badge/GitHub-ReSource-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub repository">
    </a>
    <img src="https://img.shields.io/badge/HTML5-Structure-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5">
    <img src="https://img.shields.io/badge/CSS3-Styling-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3">
    <img src="https://img.shields.io/badge/PHP-Server--side%20pages-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/Project-Educational%20Prototype-4D5B2F?style=for-the-badge" alt="Educational prototype">
  </p>

  <h3>Recovering Resources. Creating Value.</h3>
  <p><strong>A web-based scrap collection and resource recovery management system.</strong></p>

  <p>
    <a href="#overview">Overview</a> ·
    <a href="#features">Features</a> ·
    <a href="#screens">Project Screens</a> ·
    <a href="#run">Run Locally</a> ·
    <a href="#implementation">Implementation</a> ·
    <a href="#roadmap">Roadmap</a>
  </p>
</div>

---

## Contents

- [Overview](#overview)
- [The Problem](#the-problem)
- [Project Goals](#project-goals)
- [Features](#features)
- [Project Screens](#screens)
- [Recyclable Materials and Sample Rates](#materials)
- [How the Project Works](#workflow)
- [Technology Stack](#technology-stack)
- [Project Structure](#project-structure)
- [Run Locally](#run)
- [Implementation Notes](#implementation)
- [Assignment Learning Outcomes](#learning-outcomes)
- [Limitations](#limitations)
- [Future Roadmap](#roadmap)
- [Author](#author)

<a id="overview"></a>
## 1. Overview

**ReSource** is a web programming project built around a familiar local problem: households often have recyclable scrap but may not have a convenient way to compare indicative prices or request collection. The project presents a simple web-based experience for viewing scrap categories, checking sample rates, submitting a pickup request, and viewing an estimated quotation.

The project is developed as a learning prototype using HTML, CSS, and introductory PHP. Its pages are connected through a shared navigation structure and a consistent olive-and-sage visual identity.

> **Project identity:** ReSource — Recovering Resources. Creating Value.

<a id="the-problem"></a>
## 2. The Problem

Traditional scrap collection can rely on informal phone calls, handwritten price lists, and arrangements that are difficult for households to compare or keep track of. ReSource explores how a small website can make the first steps clearer by bringing together:

- a readable list of recyclable materials and sample rates;
- a structured pickup request form;
- a server-generated quotation example; and
- a visual guide to the materials accepted by the project.

<a id="project-goals"></a>
## 3. Project Goals

1. Present sample scrap rates in a structured and readable table.
2. Let a visitor enter contact details, select materials, and choose a preferred pickup time.
3. Demonstrate how submitted form values can be received by a PHP page.
4. Generate a simple quotation with a PHP calculation and server-side date.
5. Use external CSS to create a consistent homepage, materials page, and image gallery.
6. Demonstrate CSS selectors, link states, layout, positioning, and pseudo-classes in a real project context.

<a id="features"></a>
## 4. Features

<details open>
  <summary><strong>Homepage and sample rate table</strong></summary>

  - Project introduction and navigation.
  - Six recyclable material entries.
  - Table caption, header, body, and footer.
  - Grouped and descendant CSS selectors.
  - Olive heading/navigation colour with a light-sage background.
  - Styled navigation link states and bordered pricing sections.
</details>

<details>
  <summary><strong>Materials and services page</strong></summary>

  - Six material cards arranged in three columns on wider screens.
  - Sticky navigation that remains visible during scrolling.
  - An 860px centred desktop container, with a narrower-screen width limit.
  - A **New Arrival** badge attached to the Copper card using relative and absolute positioning.
  - Float clearing so the pickup callout and footer follow the card grid.
  - Smaller-screen card layouts using CSS media queries.
</details>

<details>
  <summary><strong>Recycling image gallery</strong></summary>

  - Six locally stored SVG illustrations with captions and sample rates.
  - Three-column desktop gallery, changing to two and then one column at smaller widths.
  - `:nth-child(even)` for alternating card frames.
  - `:first-child` to identify Newspaper as featured.
  - `:last-child` to distinguish Copper.
  - A combined hover effect that changes the card frame, image, and caption together.
  - Link pseudo-classes and keyboard-focus styling.
</details>

<details>
  <summary><strong>Pickup request form</strong></summary>

  - Customer name, email address, and pickup address fields.
  - A dropdown for the primary scrap material.
  - Checkboxes for selecting multiple materials.
  - Radio buttons for the preferred pickup time.
  - A hidden roll-number field, plus submit and reset controls.
  - Form submission to `pickup_result.php` using the POST method.
</details>

<details>
  <summary><strong>PHP quotation page</strong></summary>

  - PHP variables for the six material rates.
  - A calculated subtotal.
  - A roll-number-based handling charge demonstration.
  - A grand total and a date generated by PHP.
</details>

<a id="screens"></a>
## 5. Project Screens

The three main HTML pages are designed as connected parts of the same site.

| Page | Purpose | Main implementation |
|---|---|---|
| `index.html` | Introduces ReSource and lists sample scrap rates | External CSS, table markup, grouped/descendant selectors |
| `services.html` | Presents accepted materials as cards | Sticky navigation, floats, relative/absolute positioning, clearing |
| `gallery.html` | Displays the six materials visually | Local SVG assets, CSS Grid, pseudo-classes, hover effects |
| `project_form.html` | Collects a pickup request | HTML form controls and POST submission |
| `pickup_result.php` | Displays received form values | PHP `$_POST` and `htmlspecialchars()` |
| `quote.php` | Generates a sample quotation | PHP variables, calculations, and date output |

### Gallery preview

The following illustrations are stored inside `gallery-images/`. They are loaded locally rather than hot-linked from external image websites.

<table>
  <tr>
    <td align="center"><img src="gallery-images/newspaper.svg" alt="Newspaper illustration" width="190"><br><strong>Newspaper</strong><br>Rs. 40 / kg</td>
    <td align="center"><img src="gallery-images/cardboard.svg" alt="Cardboard illustration" width="190"><br><strong>Cardboard</strong><br>Rs. 30 / kg</td>
    <td align="center"><img src="gallery-images/plastic-bottles.svg" alt="Plastic bottles illustration" width="190"><br><strong>Plastic Bottles</strong><br>Rs. 80 / kg</td>
  </tr>
  <tr>
    <td align="center"><img src="gallery-images/iron.svg" alt="Iron scrap illustration" width="190"><br><strong>Iron</strong><br>Rs. 100 / kg</td>
    <td align="center"><img src="gallery-images/aluminium.svg" alt="Aluminium cans illustration" width="190"><br><strong>Aluminium</strong><br>Rs. 350 / kg</td>
    <td align="center"><img src="gallery-images/copper.svg" alt="Copper wire illustration" width="190"><br><strong>Copper</strong><br>Rs. 1,800 / kg</td>
  </tr>
</table>

> Rates shown above are illustrative sample values used by this educational project. They are not live market prices or a binding purchase offer.

<a id="materials"></a>
## 6. Recyclable Materials and Sample Rates

The project uses the following sample rates per kilogram:

| Category | Material | Sample rate |
|---|---|---:|
| Paper | Newspaper | Rs. 40 / kg |
| Paper | Cardboard | Rs. 30 / kg |
| Plastic | Plastic Bottles | Rs. 80 / kg |
| Metal | Iron | Rs. 100 / kg |
| Metal | Aluminium | Rs. 350 / kg |
| Metal | Copper | Rs. 1,800 / kg |
| | **Total for 1 kg of each** | **Rs. 2,400** |

### Two separate assignment calculations

<details>
  <summary><strong>Homepage adjustment example</strong></summary>

  The homepage demonstrates a 3% adjustment based on the final roll-number digit used in the assignment:

  - Sample subtotal: Rs. 2,400
  - 3% of Rs. 2,400: Rs. 72
  - Net estimated earnings: Rs. 2,400 − Rs. 72 = **Rs. 2,328**
</details>

<details>
  <summary><strong>PHP quotation handling-charge example</strong></summary>

  The PHP quotation demonstrates a separate handling-charge calculation using the last two digits in the assignment roll number:

  - Sample subtotal: Rs. 2,400
  - Handling charge: 23 × Rs. 25 = Rs. 575
  - Grand total: Rs. 2,400 + Rs. 575 = **Rs. 2,975**
</details>

These examples are independent assignment demonstrations. They do not calculate a live quote from the visitor's selected materials or entered weights.

<a id="workflow"></a>
## 7. How the Project Works

### Website navigation and page flow

```mermaid
flowchart TD
    A[Visitor opens ReSource] --> B[index.html - Homepage]
    B --> C[services.html - Materials and Services]
    B --> D[gallery.html - Recycling Gallery]
    B --> E[project_form.html - Pickup Form]
    B --> F[quote.php - Sample Quotation]
    E -->|POST request| G[pickup_result.php]
    G --> H[Display submitted request details]
    F --> I[PHP calculates sample quotation]
    I --> J[Server returns generated HTML]
```

### PHP quotation request sequence

```mermaid
sequenceDiagram
    actor Visitor
    participant Browser
    participant Server as Local PHP Server
    participant PHP as quote.php

    Visitor->>Browser: Open quote.php
    Browser->>Server: Send HTTP request
    Server->>PHP: Execute PHP page
    PHP->>PHP: Set rates, subtotal, handling charge, date
    PHP-->>Server: Return generated HTML
    Server-->>Browser: Send HTTP response
    Browser-->>Visitor: Display quotation table
```

<a id="technology-stack"></a>
## 8. Technology Stack

<div align="center">
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white" alt="HTML5">
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white" alt="CSS3">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Git-F05032?style=flat-square&logo=git&logoColor=white" alt="Git">
  <img src="https://img.shields.io/badge/GitHub-181717?style=flat-square&logo=github&logoColor=white" alt="GitHub">
</div>

| Technology | Role in the project |
|---|---|
| HTML5 | Page structure, navigation, tables, forms, figures, and captions |
| CSS3 | Shared visual theme, page layouts, responsive rules, link states, and hover effects |
| PHP | Receives POST data and generates the sample quotation page |
| XAMPP / PHP built-in server | Runs the PHP pages locally during development |
| Git | Tracks project changes during development |
| GitHub | Hosts the project repository |
| SVG | Provides scalable, locally stored gallery illustrations |

<a id="project-structure"></a>
## 9. Project Structure

```text
ReSource/
│
├── index.html                 # Homepage and sample scrap-rate table
├── services.html              # Materials and services cards
├── gallery.html               # Six-item recycling image gallery
├── project_form.html          # Scrap pickup request form
│
├── style.css                  # Shared homepage/site stylesheet
├── services.css               # Materials page layout rules
├── gallery.css                # Gallery layout and pseudo-classes
│
├── pickup_result.php          # Displays submitted form data
├── quote.php                  # Generates the sample PHP quotation
│
├── gallery-images/
│   ├── newspaper.svg
│   ├── cardboard.svg
│   ├── plastic-bottles.svg
│   ├── iron.svg
│   ├── aluminium.svg
│   └── copper.svg
│
├── assets/
│   ├── resource-logo.svg       # ReSource logo
│   └── resource-banner.svg     # README banner graphic
│
├── screenshots/               # Assignment browser screenshots and sketch scan
├── Walkthrough.txt            # Q1, Q2, and Q3 code walkthroughs
└── README.md                  # Project documentation
```

<a id="run"></a>
## 10. Run Locally

The static HTML pages can be opened in a browser, but use a local PHP server to test the complete project, including the form submission and quotation page.

### Option A — XAMPP

1. Start Apache from the XAMPP Control Panel.
2. Copy the complete `ReSource` project folder into XAMPP's `htdocs` directory.
3. Keep all HTML, CSS, PHP, and image folders in their original relative locations.
4. Open the homepage in a browser:

   ```text
   http://localhost/ReSource/index.html
   ```

5. Test the pickup form and quotation page:

   ```text
   http://localhost/ReSource/project_form.html
   http://localhost/ReSource/quote.php
   ```

### Option B — PHP built-in development server

Open a terminal in the project root and run:

```bash
php -S localhost:8000
```

Then visit:

```text
http://localhost:8000/index.html
```

Stop the server with `Ctrl + C` when testing is complete.

### Test the main paths

- Open `index.html` and follow the navigation links.
- Open `services.html` and scroll to check the sticky navigation and card layout.
- Open `gallery.html` and hover over a card to see the image, frame, and caption change.
- Submit `project_form.html` to check the POST result page.
- Open `quote.php` and verify the displayed sample quotation.

<a id="implementation"></a>
## 11. Implementation Notes

### CSS organization

- `style.css` contains the shared colour palette, typography, site header, navigation, common panels, table styling, and footer.
- `services.css` contains the sticky navigation, centred container, floated card layout, badge positioning, clearfix, and responsive card rules.
- `gallery.css` contains the CSS Grid, equal-height image frames, card captions, pseudo-class styling, combined hover effects, and responsive column changes.

### Roll-number-specific design choices

The assignment-specific values used in this implementation are:

| Requirement | Applied value |
|---|---|
| Main heading/navigation colour | Olive `#4D5B2F` |
| Partner background shade | Light sage `#EAF0E5` |
| Services container width | `800 + (3 × 20) = 860px` |
| Services badge | `New Arrival` on the last card (Copper) |
| Gallery desktop columns | 3 columns because the second-last digit is even |

### Gallery responsive behaviour

- Wider screens: three columns.
- At widths up to 780px: two columns.
- At widths up to 540px: one column.

<a id="learning-outcomes"></a>
## 12. Assignment Learning Outcomes

This project demonstrates practice with:

- semantic HTML document structure and navigation;
- data tables, captions, header/body/footer sections, and spanning cells;
- labelled form controls, radio buttons, checkboxes, hidden inputs, and form submission;
- PHP variables, string handling, date output, and arithmetic calculations;
- external stylesheets, grouped selectors, and descendant selectors;
- CSS display, floats, clearing, relative/absolute positioning, and alignment;
- pseudo-classes such as `:hover`, `:nth-child()`, `:first-child`, `:last-child`, `:link`, `:visited`, and `:active`;
- local SVG assets, image captions, and responsive CSS layouts.

<a id="limitations"></a>
## 13. Limitations

ReSource is an educational prototype, not a deployed scrap marketplace. In its current form:

- scrap prices are sample values stored in the source code;
- there is no database or persistent booking storage;
- the pickup result page displays submitted values but does not create a stored booking;
- the quotation uses fixed demonstration quantities of one kilogram per material;
- there is no online payment, user authentication, verified collector directory, or live pickup availability;
- the project does not fetch live market prices.

These boundaries are intentional for the current learning scope and should be considered before using the project for real transactions.

<a id="roadmap"></a>
## 14. Future Roadmap

Potential extensions for a later version include:

- a database for users, material rates, and pickup requests;
- an operator dashboard to review and update collection requests;
- editable market rates and quotation quantities;
- pickup status tracking and availability by area;
- server-side validation and clearer success/error handling;
- authentication and role-based access for customers and operators.

These are proposed enhancements; they are **not implemented** in the current version.

<a id="author"></a>
## 15. Author

**Muhammad Rehan**  
BS Computer Science — University of Central Punjab  
Course: Web Programming (CASE-2163)

- GitHub: [@builtbyrehan](https://github.com/builtbyrehan)
- Project repository: [builtbyrehan/ReSource](https://github.com/builtbyrehan/ReSource)

---

<div align="center">
  <img src="assets/resource-logo.svg" alt="ReSource logo" width="320">
  <p><strong>Waste → Resources → Value</strong></p>
  <p><a href="#top">Back to top ↑</a></p>
</div>
