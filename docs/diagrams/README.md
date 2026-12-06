# Diagrams (rendered by GitHub)
Editable sources: the `.mmd` files in this folder. GitHub renders the blocks below.

## Use-case diagram (`use-case.mmd`)

```mermaid
%% Use-case diagram (Mermaid has no native UML use-case type; actors = stadium nodes,
%% use cases = rounded nodes inside the system boundary). Login / private gallery descoped 2026-12-06.
flowchart LR
  visitor([Visitor / Teacher / Recruiter])
  owner([Owner])

  subgraph System["Personal website (InfinityFree)"]
    uc1(Read pages in kk / ru / en)
    uc2(Switch language)
    uc3(Toggle theme)
    uc4(Write to the owner — form opens own email app)
    uc5(Explore projects, subjects, travel globe)
    uc6(Copy owner's email)
    uc9(Edit content JSON and deploy files)
  end

  visitor --- uc1
  visitor --- uc2
  visitor --- uc3
  visitor --- uc4
  visitor --- uc5
  visitor --- uc6
  owner --- uc9
```

## Sequence diagram — contact form (`sequence-contact.mmd`)

```mermaid
%% Sequence diagram: contact form (no database, no login; since 2026-12-06)
sequenceDiagram
  autonumber
  actor V as Visitor (browser)
  participant P as contact.php
  participant J as assets/js/form.js
  participant M as Visitor's email app

  V->>P: GET /contact.php (cookie lang=kk|ru|en, else kk)
  P-->>V: HTML in the visitor's language + security headers (CSP 'self')
  V->>J: Submit form (name, email, message, hidden honeypot)
  alt honeypot filled (bot)
    J-->>V: neutral success text, nothing prepared
  else invalid input
    J-->>V: per-field errors in kk/ru/en (aria-invalid, focus first error)
  else valid input
    J->>M: location = mailto:owner?subject=…&body=… (rawurlencoded)
    J-->>V: hint "your email app is opening"
    M-->>V: pre-filled draft — the visitor presses Send
  end
  Note over V,P: Without JavaScript the browser POSTs to contact.php, which runs the same validation<br/>and answers with the errors or an "Open in email app" mailto link. Nothing is stored.
```

## Component diagram (`components.mmd`)

```mermaid
%% Component diagram of the personal website (authentication and database removed 2026-12-06)
flowchart TB
  subgraph Client["Browser"]
    HTML[Server-rendered HTML]
    CSS[assets/css: tokens, base, components, motion]
    JS[assets/js/main.js ES modules:<br/>theme · nav · lang · reveal · tabs · charts · palette ·<br/>form → mailto · lightbox · projects · travel globe · subjects]
    Vendor[assets/vendor: d3-geo, d3-array, topojson-client, land-110m — self-hosted]
    Mail[Visitor's email app]
  end

  subgraph Server["InfinityFree htdocs (Apache + PHP 8, no database)"]
    Pages[Pages: index, about, subjects, interests,<br/>projects, plans, contact, 404]
    Redirects[journey.php · activities.php → 301]
    subgraph Partials["partials/"]
      Head[head.php]
      Header[header.php]
      Footer[footer.php]
      Comp[components.php: SVG diagrams, cards, picture]
      LB[lightbox.php]
    end
    subgraph Lib["lib/"]
      Boot[bootstrap.php]
      I18n[i18n.php]
      Content[content.php]
      Sec[security.php: escaping, security headers]
    end
    Data[(i18n/*.json, content/*.json, photos.json)]
    Img[(assets/img/public: WebP + JPG srcset)]
    Cfg[[config.php — env + site_url, git-ignored]]
  end

  HTML --> CSS
  HTML --> JS
  JS --> Vendor
  JS -- contact form: mailto --> Mail
  Pages --> Boot
  Pages --> Partials
  Boot --> I18n --> Data
  Boot --> Content --> Data
  Boot --> Sec
  Boot --> Cfg
  Pages --> Img
```
