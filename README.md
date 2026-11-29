# ReSource

**Recovering Resources. Creating Value.**

A web-based scrap collection and resource recovery management system designed to modernize the traditional Kabari system in Pakistan.

![HTML5](https://img.shields.io/badge/HTML5-Structure-E34F26?logo=html5&logoColor=white) ![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white) ![XAMPP](https://img.shields.io/badge/XAMPP-Local%20Development-FB7A24?logo=xampp&logoColor=white) ![Git](https://img.shields.io/badge/Git-Version%20Control-F05032?logo=git&logoColor=white)

## Table of contents

- [Project overview](#project-overview)
- [Problem statement](#problem-statement)
- [Proposed solution](#proposed-solution)
- [Assignment 1 implementation](#assignment-1-implementation)
- [Technology stack](#technology-stack)
- [Project structure](#project-structure)
- [Installation and execution](#installation-and-execution)
- [Form submission and testing](#form-submission-and-testing)
- [Roll-number calculations](#roll-number-calculations)
- [Screenshots](#screenshots)
- [Version control](#version-control)
- [Current limitations](#current-limitations)
- [Future development](#future-development)
- [Academic information](#academic-information)

## Project overview

ReSource is an academic web programming project focused on making household scrap collection more organized, transparent and convenient. The platform is intended to help households discover recyclable material rates, estimate their earnings and request doorstep collection through a centralized website.

This repository contains the **Assignment 1 foundation** of a project that will be extended through Assignments 2–4 and the final course project. The current implementation uses basic HTML and PHP without custom CSS, JavaScript or a database.

## Problem statement

Traditional household scrap collection often depends on passing scrap buyers, informal price negotiations and unrecorded pickup arrangements. Households may have limited access to price information or a convenient way to arrange collection. These challenges can make selling recyclable materials time-consuming and unpredictable.

## Proposed solution

ReSource aims to provide a digital interface connecting households with scrap collection services. The initial version introduces a sample rate list, a pickup request form and a server-generated collection estimate. A later version is intended to support live pickup-slot availability and a dealer operator's desk for managing pickups and rates.

## Assignment 1 implementation

| Question | Implementation | Main file |
| --- | --- | --- |
| Q1 | Project home page, navigation, categorized material rate table and static service-charge calculation | `index.html` |
| Q2 | Pickup request form, GET demonstration and PHP-based POST result page | `project_form.html`, `pickup_result.php` |
| Q3 | Dynamic PHP quotation, handling charge, current date and Git/GitHub version control | `quote.php` |

### Q1 — Home page and scrap rate list

- Semantic HTML document with project introduction and four navigation links.
- Six recyclable materials organized into paper, plastic and metal categories.
- Table caption, header, body and footer, with meaningful `rowspan` and `colspan` attributes.
- Sample gross scrap value, 3% service charge and net estimated household earnings.
- HTML entities for copyright and arrow symbols.

### Q2 — Pickup request form

- Customer name, email address and pickup address.
- Six material options in ascending alphabetical order.
- Radio buttons for a single preferred pickup time and checkboxes for multiple materials.
- Hidden roll-number field, submit button and reset button.
- GET demonstration showing submitted values in the URL.
- Final POST implementation receiving and displaying submitted information through PHP.

The result page uses `$_POST`, `echo`, `htmlspecialchars()` and `implode()` to receive and present submitted values. It demonstrates form processing, not a confirmed or permanently stored booking.

### Q3 — PHP quotation system

- Six PHP variables containing sample scrap rates.
- Server-side subtotal, handling-charge and grand-total calculations.
- Extraction of the last two roll-number digits using `substr()`.
- Current quotation date generated with `date()` in the `Asia/Karachi` timezone.
- HTML table displaying the calculated quotation.

The quotation represents the **dealer's estimated acquisition cost**, including the handling charge, rather than the household's net earnings shown on the home page.

## Technology stack

| Technology | Purpose |
| --- | --- |
| HTML5 | Page structure, navigation, tables and forms |
| PHP 8.4 | POST data handling, server-side calculations and date generation |
| XAMPP | Local PHP and Apache development environment |
| Git | Version control and development history |
| GitHub | Remote repository and project sharing |
| Visual Studio Code | Code editing and development |
| Windows PowerShell | Local development and Git commands |

## Project structure

```text
023_MuhammadRehan_Assignment1/
├── README.md
├── index.html
├── project_form.html
├── pickup_result.php
├── quote.php
├── Walkthrough.docx
└── screenshots/
    ├── Q1_Homepage.png
    ├── Q2_Form.png
    ├── Q2_GET.png
    ├── Q2_POST.png
    ├── Q3_Quotation.png
    └── Q3_Git_Log.png
```

The assignment also requires a clear photo or scan of a handwritten Q3 request–response explanation. Include it in the submission folder; the suggested filename is `screenshots/Q3_Handwritten_Note.jpg`. Its presence was not confirmed when this README was prepared.

## Installation and execution

### Prerequisites

- XAMPP with PHP installed (developed using PHP 8.4.28).
- A modern web browser.
- Git, if cloning the repository.

MySQL is not needed for Assignment 1.

### Option A — XAMPP Apache (course-required environment)

1. Install XAMPP from [Apache Friends](https://www.apachefriends.org/).
2. Place the assignment folder inside `C:\xampp\htdocs`. If cloning a fresh copy, use the following PowerShell commands:

   ```powershell
   cd "C:\xampp\htdocs"
   git clone https://github.com/builtbyrehan/ReSource.git 023_MuhammadRehan_Assignment1
   ```

   If the repository is private, authenticate with an account that has access. Do not clone over an existing project folder.

3. Open the XAMPP Control Panel and start Apache.
4. Open the following address in your browser:

   ```text
   http://localhost/023_MuhammadRehan_Assignment1/index.html
   ```

5. Use the navigation links to open the pickup form or quotation page.

### Option B — PHP built-in development server (tested temporary alternative)

During development, Windows Smart App Control blocked some Apache modules and PHP extensions. The project was therefore tested using XAMPP's PHP executable and the PHP built-in development server, without disabling Windows security protections.

Open PowerShell and execute:

```powershell
cd "C:\xampp\htdocs\023_MuhammadRehan_Assignment1"
& "C:\xampp\php\php.exe" -n -S 127.0.0.1:8000
```

The `-n` flag prevents PHP from loading its `php.ini` file, which avoids loading the unnecessary extensions that caused startup warnings in this environment. Keep PowerShell open while using the website; press `Ctrl+C` to stop the server.

| Page | Local address |
| --- | --- |
| Home | [127.0.0.1:8000/index.html](http://127.0.0.1:8000/index.html) |
| Pickup form | [127.0.0.1:8000/project_form.html](http://127.0.0.1:8000/project_form.html) |
| Quotation | [127.0.0.1:8000/quote.php](http://127.0.0.1:8000/quote.php) |

The POST result page is accessed by submitting the pickup form, not by opening it directly. Do not use VS Code Live Server to execute PHP. The PHP development server is intended for local testing only, not production deployment.

**Environment note:** Apache execution has not yet been verified because of the Windows Application Control restriction. The instructor's acceptance of the alternative server remains to be confirmed. The Apache instructions above describe the intended course setup, not a successfully tested setup on the development computer.

## Form submission and testing

The final version of `project_form.html` uses:

```html
<form action="pickup_result.php" method="POST">
```

### GET demonstration

To reproduce the earlier GET test, temporarily replace the opening form tag with:

```html
<form action="project_form.html" method="GET">
```

Open the form, enter fictional customer details, submit it and observe the form parameters in the browser address bar. Restore the original POST form tag after testing and save the file.

### POST demonstration

Open the form through a PHP-capable local server. Enter fictional customer details, select a primary scrap material, choose multiple checkbox items and select one pickup time. Click **Request Pickup**. The `pickup_result.php` page should display the submitted information without placing the form values in the URL.

GET is unsuitable for passwords and payment details because values in URLs may be retained in browser history and logs. POST uses the request body, but POST alone does not encrypt data; HTTPS is necessary for secure transmission. Use fictional data for all tests and screenshots.

## Roll-number calculations

The assignment calculations use roll number **023**.

| Condition | Value | Application |
| --- | --- | --- |
| Last digit | 3 | Q1 service charge: 3% |
| Second-last digit | 2 (even) | Q2 dropdown order: ascending (A–Z) |
| Last two digits | 23 | Q3 handling charge: 23 × Rs. 25 |

### Sample scrap rates

| Category | Material | Sample rate (PKR/kg) |
| --- | --- | ---: |
| Paper | Newspaper | 40 |
| Paper | Cardboard | 30 |
| Plastic | Plastic Bottles | 80 |
| Metal | Iron | 100 |
| Metal | Aluminium | 350 |
| Metal | Copper | 1,800 |

These are illustrative academic project rates, not verified current market prices. The calculations assume one kilogram of each material.

### Q1 — Estimated household earnings

```text
Gross scrap value = 40 + 30 + 80 + 100 + 350 + 1800
                  = Rs. 2,400
Service charge    = 2,400 × 3 / 100 = Rs. 72
Net earnings      = 2,400 - 72 = Rs. 2,328
```

### Q3 — Estimated dealer acquisition cost

```text
Subtotal         = Rs. 2,400
Handling charge  = 23 × 25 = Rs. 575
Grand total      = 2,400 + 575 = Rs. 2,975
```

The Q1 and Q3 calculations are separate assignment demonstrations, not a reconciled transaction ledger or a final payment policy.

## Screenshots

### Q1 — Home page

![ReSource home page and scrap rate table](screenshots/Q1_Homepage.png)

### Q2 — Pickup booking form

[View pickup booking form](screenshots/Q2_Form.png)

### Q2 — GET submission

[View GET URL demonstration](screenshots/Q2_GET.png)

### Q2 — POST submission

[View POST result](screenshots/Q2_POST.png)

### Q3 — PHP quotation

![ReSource PHP quotation page](screenshots/Q3_Quotation.png)

### Q3 — Git history

[View Git log screenshot](screenshots/Q3_Git_Log.png)

## Version control

The project uses Git to preserve separate development milestones. The following commits were created and pushed before this README was prepared:

| Commit | Description |
| --- | --- |
| `95552a0` | Home page and table added |
| `43c6533` | Pickup form completed with GET and POST handling |
| `cd6cdd7` | PHP quotation system completed |
| `3d042a7` | Added Git history screenshot |

Repository: [github.com/builtbyrehan/ReSource](https://github.com/builtbyrehan/ReSource)

Default working branch: `main`.

## Current limitations

- Sample rates are static and do not reflect live scrap market prices.
- Pickup requests are received and displayed, but are not stored in a database or assigned to a dealer.
- There is no authentication, live slot availability, dealer dashboard or payment processing yet.
- The form is a basic academic demonstration, not a production-ready data collection system.
- The quotation uses fixed sample quantities; visitors cannot enter their own weights yet.
- The interface uses browser-default HTML styling. Styling is planned for Assignment 2.
- Apache compatibility remains unresolved on the development computer; local PHP testing succeeded using the alternative described above.

## Future development

| Stage | Planned scope |
| --- | --- |
| Assignment 1 | HTML foundation, forms, PHP basics and version control |
| Assignment 2 | Styling the existing pages, table and form according to the assignment brief |
| Assignments 3–4 | Extend the same project according to the forthcoming assignment instructions |
| Final project | Live pickup-slot availability with a current rate list, and a dealer operator's desk to assign pickups and update rates |

Possible optional enhancements include a weight-based earnings calculator, pickup status tracking, dealer comparisons, recycling statistics and a rewards system. These are ideas for later consideration, not implemented features or confirmed assignment requirements.

## Academic information

| Field | Details |
| --- | --- |
| Project | ReSource |
| Academic title | A Web-Based Scrap Collection and Resource Recovery Management System |
| Official topic | 24 — Scrap (Kabari) Pickup Booking from Home |
| Course | Web Programming (CASE-2163) |
| Programme | BS Computer Science (BSCS), 7th Semester |
| Submission stage | Assignment 1 |
| Assignment marks | 30 |
| Student | Muhammad Rehan |
| Roll number used | 023 |

The project walkthrough is maintained separately in [`Walkthrough.docx`](Walkthrough.docx). The course-prescribed reading includes Thomas A. Powell's *HTML & CSS: The Complete Reference* (2010) and *PHP 5 Recipes: A Problem-Solution Approach* (Apress). The walkthrough should record the topics actually read by the student.

---

**ReSource — Recovering Resources. Creating Value.**
