#!/usr/bin/env python3
"""Seed Tita's Malunggay Tea site content via WP REST API.

Reads credentials from environment variables or a `.env` file in the theme
root (see `.env.example`):

    WP_DOMAIN    Site URL, e.g. http://titas-malunggay-tea.local (no slash)
    WP_USERNAME  WordPress username with content-creation rights
    WP_PASSWORD  WordPress application password (or user password)

Example:
    cp .env.example .env   # fill in values
    python3 tools/seed.py
"""

import base64
import json
import mimetypes
import os
import sys
import urllib.request
import urllib.error
from datetime import date, timedelta

THEME_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
REF = os.path.join(THEME_DIR, "reference")


def load_dotenv(path):
    """Load KEY=value pairs from a .env file without overwriting env vars."""
    if not os.path.isfile(path):
        return
    with open(path, "r", encoding="utf-8") as fh:
        for line in fh:
            line = line.strip()
            if not line or line.startswith("#") or "=" not in line:
                continue
            key, value = line.split("=", 1)
            key = key.strip()
            value = value.strip().strip('"').strip("'")
            if key and key not in os.environ:
                os.environ[key] = value


load_dotenv(os.path.join(THEME_DIR, ".env"))

BASE = os.environ.get("WP_DOMAIN", "").rstrip("/")
USER = os.environ.get("WP_USERNAME", "")
PASS = os.environ.get("WP_PASSWORD", "")

if not (BASE and USER and PASS):
    sys.exit(
        "Missing credentials. Set WP_DOMAIN, WP_USERNAME and WP_PASSWORD "
        "in the environment or in a .env file (see .env.example)."
    )

AUTH = base64.b64encode(f"{USER}:{PASS}".encode()).decode()


def req(method, path, data=None, files=None, params=None):
    """Perform an HTTP request with auth. Returns parsed JSON."""
    url = BASE + path
    if params:
        sep = "&" if "?" in url else "?"
        url += sep + "&".join(f"{k}={v}" for k, v in params.items())

    headers = {"Authorization": "Basic " + AUTH}

    if files:
        # multipart
        boundary = "----TitasBoundary7MA4YWxkTrZu0gW"
        body = b""
        for name, value in (data or {}).items():
            body += f"--{boundary}\r\n".encode()
            body += f'Content-Disposition: form-data; name="{name}"\r\n\r\n'.encode()
            body += f"{value}\r\n".encode()
        for field, (filename, filepath, mime) in files.items():
            with open(filepath, "rb") as fh:
                filedata = fh.read()
            body += f"--{boundary}\r\n".encode()
            body += (
                f'Content-Disposition: form-data; name="{field}"; filename="{filename}"\r\n'
            ).encode()
            body += f"Content-Type: {mime}\r\n\r\n".encode()
            body += filedata + b"\r\n"
        body += f"--{boundary}--\r\n".encode()
        headers["Content-Type"] = f"multipart/form-data; boundary={boundary}"
        payload = body
    elif data is not None:
        payload = json.dumps(data).encode()
        headers["Content-Type"] = "application/json"
    else:
        payload = None

    r = urllib.request.Request(url, data=payload, headers=headers, method=method)
    try:
        with urllib.request.urlopen(r, timeout=60) as resp:
            raw = resp.read()
            return json.loads(raw) if raw else {}
    except urllib.error.HTTPError as e:
        raw = e.read()
        try:
            detail = json.loads(raw)
        except Exception:
            detail = raw.decode(errors="replace")[:500]
        print(f"  HTTP {e.code} on {method} {path}: {json.dumps(detail)[:600] if not isinstance(detail, str) else detail}", file=sys.stderr)
        raise


def upload_image(filename, title=None):
    """Upload an image from reference/ and return attachment ID."""
    path = os.path.join(REF, filename)
    if not os.path.exists(path):
        print(f"  !! missing {path}")
        return 0
    mime = mimetypes.guess_type(filename)[0] or "image/jpeg"
    result = req(
        "POST",
        "/wp-json/wp/v2/media",
        data={"title": title or filename, "status": "publish"},
        files={"file": (filename, path, mime)},
    )
    print(f"  uploaded {filename} -> id {result.get('id')}")
    return result.get("id", 0)


def create_page(title, slug, content="", status="publish", parent=0, acf=None, template=""):
    payload = {
        "title": title,
        "slug": slug,
        "content": content,
        "status": status,
    }
    if parent:
        payload["parent"] = parent
    if template:
        payload["template"] = template
    if acf is not None:
        payload["acf"] = acf
    result = req("POST", "/wp-json/wp/v2/pages", data=payload)
    print(f"  page '{title}' -> id {result.get('id')}")
    return result.get("id", 0)


def create_post(title, slug, content, excerpt="", acf=None, date_str=None, status="publish"):
    payload = {
        "title": title,
        "slug": slug,
        "content": content,
        "excerpt": excerpt,
        "status": status,
    }
    if date_str:
        payload["date"] = date_str
    if acf is not None:
        payload["acf"] = acf
    result = req("POST", "/wp-json/wp/v2/posts", data=payload)
    print(f"  post '{title}' -> id {result.get('id')}")
    return result.get("id", 0)


def create_event(title, slug, content, acf=None, status="publish"):
    payload = {
        "title": title,
        "slug": slug,
        "content": content,
        "status": status,
    }
    if acf is not None:
        payload["acf"] = acf
    result = req("POST", "/wp-json/wp/v2/events", data=payload)
    print(f"  event '{title}' -> id {result.get('id')}")
    return result.get("id", 0)


def create_product(title, slug, content, acf=None, featured=0, status="publish"):
    payload = {
        "title": title,
        "slug": slug,
        "content": content,
        "status": status,
    }
    if featured:
        payload["featured_media"] = featured
    if acf is not None:
        payload["acf"] = acf
    result = req("POST", "/wp-json/wp/v2/products", data=payload)
    print(f"  product '{title}' -> id {result.get('id')}")
    return result.get("id", 0)


def set_settings(**kwargs):
    result = req("POST", "/wp-json/wp/v2/settings", data=kwargs)
    print(f"  settings updated: {list(kwargs.keys())}")
    return result


def main():
    print("== 1. Upload media ==")
    ids = {}
    ids["packshot"] = upload_image(
        "Tita’s Malunggay Tea Jar.png", "Tita's Malunggay Tea Jar"
    )
    for f in [
        "malunggay.jpg",
        "malunggay2.jpg",
        "malunggay3.jpg",
        "malunggay4.jpg",
        "malunggay5.jpg",
        "malunggay6.jpg",
        "malunggay7.jpg",
        "malunggay8.jpg",
        "malunggay9.jpg",
        "malunggay10.jpg",
    ]:
        ids[f.replace(".jpg", "")] = upload_image(f)

    packshot = ids["packshot"]
    malunggay = ids.get("malunggay", 0)
    malunggay2 = ids.get("malunggay2", 0)
    malunggay3 = ids.get("malunggay3", 0)
    malunggay4 = ids.get("malunggay4", 0)
    malunggay5 = ids.get("malunggay5", 0)
    malunggay6 = ids.get("malunggay6", 0)
    malunggay7 = ids.get("malunggay7", 0)
    malunggay8 = ids.get("malunggay8", 0)
    malunggay9 = ids.get("malunggay9", 0)
    malunggay10 = ids.get("malunggay10", 0)

    print("== 2. Pages ==")
    # Home (will become static front page).
    home_id = create_page(
        "Home",
        "home",
        content="",
        acf={
            "hero_slides": [
                {
                    "slide_image": malunggay10,
                    "slide_headline": "Naturally Nourishing, One Cup at a Time",
                    "slide_description": "Tita's Malunggay Tea brings the goodness of malunggay leaves to your daily cup — pure, dried, and conveniently packed.",
                    "slide_button_label": "Discover Our Tea",
                    "slide_link": "/our-product/",
                },
                {
                    "slide_image": malunggay,
                    "slide_headline": "Straight from the Leaf, Straight to You",
                    "slide_description": "No additives. No caffeine. Just 100% dried Moringa oleifera leaves, carefully prepared the way Tita intended.",
                    "slide_button_label": "Learn About Malunggay",
                    "slide_link": "/learn-about-malunggay/",
                },
                {
                    "slide_image": malunggay7,
                    "slide_headline": "Share the Wellness",
                    "slide_description": "Join our community events and discover how simple daily wellness can be.",
                    "slide_button_label": "View Events",
                    "slide_link": "/events/",
                },
            ],
            "product_eyebrow": "Our Signature Blend",
            "product_heading": "Tita's Malunggay Tea",
            "product_desc": "A warm, earthy infusion made from 100% dried malunggay (Moringa oleifera) leaves. Naturally caffeine-free and packed with the goodness of one of nature's most nourishing plants.",
            "product_ingredient_note": "Made from 100% dried malunggay (Moringa oleifera) leaves.",
            "product_highlights": [
                {"highlight_title": "100% Natural", "highlight_text": "No additives, fillers, or artificial flavors — just pure leaves."},
                {"highlight_title": "Caffeine-Free", "highlight_text": "A soothing cup you can enjoy any time of day."},
                {"highlight_title": "Carefully Dried", "highlight_text": "Gently dried to preserve flavor and natural goodness."},
                {"highlight_title": "Conveniently Packed", "highlight_text": "Resealable bottle keeps every cup fresh."},
            ],
            "product_cta_label": "View Product Details",
            "product_cta_link": "/our-product/",
            "about_eyebrow": "Our Story",
            "about_heading": "Brewed with Love, Rooted in Tradition",
            "about_text": "Tita's Malunggay Tea began in a family kitchen, where a simple cup of malunggay leaves was shared after every meal. What started as a household habit grew into a mission: to bring the nourishing goodness of malunggay to more Filipino tables — one convenient bottle at a time.",
            "about_image": malunggay4,
            "about_cta_label": "Read Our Story",
            "about_cta_link": "/about-us/",
            "why_eyebrow": "Why Choose Us",
            "why_heading": "Goodness You Can Trust",
            "why_intro": "Every bottle reflects our commitment to natural sourcing, careful preparation, and convenient everyday wellness.",
            "why_items": [
                {"why_title": "100% Natural", "why_text": "No additives, no caffeine — just pure dried malunggay leaves."},
                {"why_title": "Carefully Dried", "why_text": "Leaves are gently dried to preserve their natural goodness and flavor."},
                {"why_title": "Conveniently Packed", "why_text": "Sealed in a resealable bottle so every cup stays fresh."},
                {"why_title": "Family Recipe", "why_text": "Prepared the way Tita has always done it — with care and tradition."},
                {"why_title": "Locally Sourced", "why_text": "Malunggay leaves sourced from trusted local growers."},
                {"why_title": "Everyday Wellness", "why_text": "A simple daily ritual the whole family can enjoy."},
            ],
            "discover_eyebrow": "Meet Moringa Oleifera",
            "discover_heading": "The Miracle Tree in Your Cup",
            "discover_text": "Malunggay (Moringa oleifera) has been treasured in Filipino households for generations. Known as the 'miracle tree', its leaves are naturally rich in vitamins and minerals. In our tea, they are gently dried to create a mild, earthy brew that fits effortlessly into your daily routine.",
            "discover_image": malunggay2,
            "discover_cta_label": "Learn About Malunggay",
            "discover_cta_link": "/learn-about-malunggay/",
            "news_eyebrow": "From the Blog",
            "news_heading": "Latest News & Articles",
            "news_cta_label": "View All Articles",
            "news_cta_link": "/news/",
            "events_eyebrow": "Join Us",
            "events_heading": "Upcoming Events",
            "events_cta_label": "View All Events",
            "events_cta_link": "/events/",
            "cta_heading": "Ready to Steep Your First Cup?",
            "cta_text": "Discover the nourishing taste of Tita's Malunggay Tea — naturally sourced, carefully dried, and conveniently packed for your daily wellness ritual.",
            "cta_primary_label": "Discover Our Tea",
            "cta_primary_link": "/our-product/",
            "cta_secondary_label": "Inquire Now",
            "cta_secondary_link": "/contact-us/",
        },
    )

    about_id = create_page(
        "About Us",
        "about-us",
        content="<p>Welcome to Tita's Malunggay Tea — where tradition meets everyday wellness. We are a small Filipino brand with one big belief: that the humble malunggay leaf deserves a place in every home.</p><p>From our family kitchen to your cup, every step is done with care.</p>",
        acf={
            "banner_intro": "The story, vision, and people behind Tita's Malunggay Tea.",
            "banner_image": malunggay5,
        },
    )

    story_id = create_page(
        "Our Story",
        "our-story",
        content="""<p>It started at the family table. After every meal, Tita would brew a pot of malunggay leaves — a habit passed down through generations. Friends asked for the recipe. Neighbors asked for a bottle. And a household tradition became a brand.</p>
<p>Tita's Malunggay Tea is our way of sharing that tradition with you. We source fresh malunggay leaves from trusted local growers, dry them gently to preserve their natural goodness, and pack them conveniently so a nourishing cup is always within reach.</p>
<p>Every bottle carries a simple promise: pure leaves, careful preparation, and the warmth of a family recipe.</p>""",
        parent=about_id,
        acf={"banner_intro": "How a family kitchen habit became a brand.", "banner_image": malunggay3},
    )

    vision_id = create_page(
        "Our Vision",
        "our-vision",
        content="""<p>We believe wellness should be simple, natural, and accessible to everyone.</p>
<p>Our vision is to become the Philippines' most trusted malunggay tea brand — known not only for quality products but also for championing the humble malunggay leaf as a daily wellness staple.</p>
<ul>
<li><strong>Natural first.</strong> No additives, no shortcuts.</li>
<li><strong>Community rooted.</strong> Supporting local growers and Filipino families.</li>
<li><strong>Everyday wellness.</strong> Making healthy habits convenient and enjoyable.</li>
</ul>""",
        parent=about_id,
        acf={"banner_intro": "Our commitment to natural, community-rooted wellness.", "banner_image": malunggay6},
    )

    product_page_id = create_page(
        "Our Product",
        "our-product",
        content="<p>Discover our signature malunggay tea — pure dried leaves, carefully packed for your daily cup.</p>",
        acf={
            "banner_intro": "Pure dried malunggay leaves, conveniently packed for your daily wellness ritual.",
            "banner_image": malunggay9,
        },
    )

    learn_id = create_page(
        "Learn About Malunggay",
        "learn-about-malunggay",
        content="""<h2>What is Malunggay?</h2>
<p>Malunggay (<em>Moringa oleifera</em>), known internationally as the moringa or "miracle tree," is a fast-growing tree native to the Indian subcontinent and widely cultivated across the tropics — including the Philippines, where it has been part of daily life for centuries.</p>
<h2>Nutritional Highlights</h2>
<p>Malunggay leaves are naturally rich in vitamins and minerals. In Filipino households, they are added to soups, stews, and teas as a simple, nourishing ingredient.</p>
<h2>A Long History in Filipino Kitchens</h2>
<p>From <em>tinola</em> to <em>tinutong</em> rice, malunggay is a familiar comfort food. Tita's Malunggay Tea reimagines this tradition as a convenient, everyday infusion — so you can enjoy the goodness of malunggay wherever you are.</p>
<h2>How We Prepare Our Tea</h2>
<p>We source fresh leaves, dry them gently at controlled temperatures, and pack them in a resealable bottle to lock in freshness. No additives. No caffeine. Just leaves.</p>""",
        acf={
            "banner_intro": "Everything you need to know about the miracle tree in your cup.",
            "banner_image": malunggay8,
        },
    )

    howto_id = create_page(
        "How to Prepare",
        "how-to-prepare",
        content="""<h2>Your Perfect Cup in Three Steps</h2>
<ol>
<li><strong>Scoop.</strong> Place 1–2 teaspoons of dried malunggay leaves into your cup or infuser.</li>
<li><strong>Steep.</strong> Pour hot (not boiling) water over the leaves and steep for 3–5 minutes.</li>
<li><strong>Enjoy.</strong> Sip warm as-is, or add honey and calamansi to taste.</li>
</ol>
<h2>Tips</h2>
<ul>
<li>Use water around 85–90°C for the smoothest flavor.</li>
<li>Re-steep the leaves once for a lighter second cup.</li>
<li>Store the bottle in a cool, dry place away from direct sunlight.</li>
</ul>""",
        parent=learn_id,
        acf={"banner_intro": "Three simple steps to a nourishing cup.", "banner_image": malunggay3},
    )

    contact_id = create_page(
        "Contact Us",
        "contact-us",
        content="""<p>Have a question about our products, wholesale inquiries, or partnership ideas? We would love to hear from you.</p>
<p>Fill out the form below or reach us directly:</p>
<ul>
<li><strong>Email:</strong> hello@titasmalunggaytea.ph</li>
<li><strong>Phone:</strong> +63 (02) 8123 4567</li>
<li><strong>Hours:</strong> Monday – Saturday, 9:00 AM – 6:00 PM</li>
</ul>""",
        acf={
            "banner_intro": "Questions, wholesale inquiries, or just a friendly hello — get in touch.",
            "banner_image": malunggay6,
        },
    )

    news_id = create_page(
        "News",
        "news",
        content="",
        acf={
            "banner_intro": "Articles, updates, and wellness tips from Tita's Malunggay Tea.",
            "banner_image": malunggay7,
        },
    )

    print("== 3. Blog posts ==")
    posts = [
        {
            "title": "5 Reasons to Add Malunggay to Your Daily Routine",
            "slug": "reasons-to-add-malunggay-daily",
            "excerpt": "From natural nourishment to a caffeine-free ritual, here's why malunggay deserves a spot in your day.",
            "content": """<p>Malunggay has been a kitchen staple in the Philippines for generations. Here are five reasons to make it part of your everyday wellness routine.</p>
<h2>1. Naturally Nourishing</h2>
<p>Malunggay leaves are naturally rich in vitamins and minerals — a simple, plant-based boost in every cup.</p>
<h2>2. Caffeine-Free Comfort</h2>
<p>Unlike coffee or black tea, malunggay tea is naturally caffeine-free, making it perfect any time of day.</p>
<h2>3. Gentle on the Stomach</h2>
<p>Its mild, earthy flavor is soothing and easy to enjoy, even for sensitive palates.</p>
<h2>4. Incredibly Convenient</h2>
<p>With Tita's Malunggay Tea, a nourishing cup is just a scoop and a steep away — no prep, no fuss.</p>
<h2>5. A Taste of Home</h2>
<p>Every cup carries the warmth of tradition — the same comfort Filipinos have enjoyed for centuries.</p>""",
        },
        {
            "title": "How to Brew the Perfect Cup of Malunggay Tea",
            "slug": "brew-perfect-cup-malunggay-tea",
            "excerpt": "Three simple steps, one perfect cup. Here's how we brew it — and how you can too.",
            "content": """<p>Brewing malunggay tea is refreshingly simple. Follow these steps for a smooth, nourishing cup every time.</p>
<h2>What You Need</h2>
<ul>
<li>1–2 teaspoons of Tita's Malunggay Tea dried leaves</li>
<li>Hot water (around 85–90°C)</li>
<li>Your favorite mug or infuser</li>
</ul>
<h2>The Steps</h2>
<ol>
<li><strong>Scoop</strong> the leaves into your cup or infuser.</li>
<li><strong>Pour</strong> hot water over the leaves.</li>
<li><strong>Steep</strong> for 3–5 minutes, then sip and enjoy.</li>
</ol>
<h2>Pro Tips</h2>
<p>Add a drizzle of honey and a squeeze of calamansi for a classic Filipino twist. And don't throw the leaves away — you can re-steep them for a lighter second cup.</p>""",
        },
        {
            "title": "Malunggay Through the Generations",
            "slug": "malunggay-through-generations",
            "excerpt": "From tinola pots to modern wellness shelves — the story of malunggay in Filipino homes.",
            "content": """<p>Ask any Filipino grandparent about malunggay, and you'll get a story. It's in the tinola simmering on the stove, in the rice pot, in the afternoon tea.</p>
<h2>A Household Tradition</h2>
<p>For generations, malunggay has been the humble ingredient every kitchen trusts — affordable, available, and quietly nourishing.</p>
<h2>From Pot to Bottle</h2>
<p>Tita's Malunggay Tea honors that tradition while making it convenient. We dry and pack the leaves so the same comfort can travel with you — to the office, the dorm, or wherever life takes you.</p>
<h2>Keeping the Story Steeping</h2>
<p>When you brew a cup, you're not just making tea. You're continuing a story that started long before us — and one we're proud to share.</p>""",
        },
        {
            "title": "What Makes Our Drying Process Special",
            "slug": "our-drying-process",
            "excerpt": "Gentle temperatures, careful timing, and no shortcuts — here's how we preserve every leaf's goodness.",
            "content": """<p>Great tea starts with great leaves — and a careful drying process.</p>
<h2>Why Drying Matters</h2>
<p>Malunggay leaves lose their character quickly if dried too fast or at too high a temperature. That's why we control both heat and time.</p>
<h2>Our Approach</h2>
<ul>
<li><strong>Source fresh.</strong> Leaves come from trusted local growers, harvested at their best.</li>
<li><strong>Dry gently.</strong> Low, controlled temperatures preserve flavor and natural goodness.</li>
<li><strong>Pack tight.</strong> Leaves are sealed in a resealable bottle to lock in freshness until you're ready.</li>
</ul>
<h2>No Shortcuts</h2>
<p>No additives. No fillers. No artificial anything. Just leaves — handled with the care Tita always insisted on.</p>""",
        },
        {
            "title": "Malunggay in the Kitchen: Beyond Tea",
            "slug": "malunggay-beyond-tea",
            "excerpt": "Tinola, pesto, smoothies — five delicious ways to enjoy malunggay at home.",
            "content": """<p>Malunggay isn't just for tea. Here are five ways to bring the miracle tree into your kitchen.</p>
<h2>1. Tinola</h2>
<p>The classic: chicken ginger soup finished with a handful of fresh malunggay leaves.</p>
<h2>2. Malunggay Pesto</h2>
<p>Swap basil for malunggay leaves for a Filipino-inspired pesto with an earthy twist.</p>
<h2>3. Smoothies</h2>
<p>Blend a spoonful of dried malunggay powder into your morning smoothie.</p>
<h2>4. Scrambled Eggs</h2>
<p>Fold dried leaves into beaten eggs for a nourishing breakfast scramble.</p>
<h2>5. Of Course — Tea</h2>
<p>Sometimes the simplest way is the best. Scoop, steep, sip, and enjoy.</p>""",
        },
    ]
    for p in posts:
        create_post(p["title"], p["slug"], p["content"], excerpt=p["excerpt"])

    print("== 4. Events ==")
    today = date.today()
    events = [
        {
            "title": "Malunggay Wellness Fair 2027",
            "slug": "malunggay-wellness-fair-2027",
            "content": "<p>Join us for a day of wellness booths, free tea tastings, and talks about the nourishing power of malunggay. Bring the whole family!</p><p>Look for the Tita's Malunggay Tea booth near the main stage.</p>",
            "acf": {
                "event_date": (today + timedelta(days=35)).isoformat(),
                "event_start_time": "9:00 am",
                "event_end_time": "5:00 pm",
                "event_location": "Quezon Memorial Circle, Quezon City",
                "registration_link": "https://titasmalunggaytea.ph/events/wellness-fair",
                "event_status": "scheduled",
            },
        },
        {
            "title": "Weekend Market Pop-Up",
            "slug": "weekend-market-popup",
            "content": "<p>Catch us at the weekend market for fresh brews, exclusive bundle deals, and a chance to meet the team behind the bottle.</p>",
            "acf": {
                "event_date": (today + timedelta(days=12)).isoformat(),
                "event_start_time": "8:00 am",
                "event_end_time": "2:00 pm",
                "event_location": "Salcedo Weekend Market, Makati",
                "registration_link": "",
                "event_status": "scheduled",
            },
        },
        {
            "title": "Community Tea & Talk: Wellness for the Family",
            "slug": "community-tea-talk",
            "content": "<p>An intimate afternoon session on incorporating malunggay into family meals — with live brewing demos and open Q&A.</p>",
            "acf": {
                "event_date": (today - timedelta(days=20)).isoformat(),
                "event_start_time": "2:00 pm",
                "event_end_time": "4:00 pm",
                "event_location": "Barangay Hall Community Room, Pasig City",
                "registration_link": "",
                "event_status": "completed",
            },
        },
        {
            "title": "Farmers' Market Collaboration",
            "slug": "farmers-market-collaboration",
            "content": "<p>A collaborative market day with local malunggay growers — celebrating the people behind every leaf.</p>",
            "acf": {
                "event_date": (today - timedelta(days=55)).isoformat(),
                "event_start_time": "7:00 am",
                "event_end_time": "12:00 pm",
                "event_location": "Farmers' Market, Cubao",
                "registration_link": "",
                "event_status": "completed",
            },
        },
    ]
    for e in events:
        create_event(e["title"], e["slug"], e["content"], acf=e["acf"])

    print("== 5. Products ==")
    product = create_product(
        "Tita's Malunggay Tea — Original",
        "titas-malunggay-tea-original",
        """<p>Our signature blend of 100% dried malunggay leaves — mild, earthy, and naturally nourishing. The perfect introduction to daily malunggay wellness.</p>
<p>Each bottle contains carefully selected and gently dried leaves, sealed fresh for your daily brew.</p>""",
        acf={
            "product_short_desc": "100% dried malunggay (Moringa oleifera) leaves in a convenient resealable bottle. Naturally caffeine-free.",
            "product_gallery": [malunggay4, malunggay5, malunggay6],
            "packaging": "Transparent cylindrical bottle with white screw cap",
            "net_weight": "100g",
            "ingredients": "100% dried malunggay (Moringa oleifera) leaves.",
            "preparation": "1. Scoop 1–2 teaspoons of leaves into your cup or infuser.\n2. Pour hot water (85–90°C) over the leaves.\n3. Steep for 3–5 minutes.\n4. Sip warm, or add honey and calamansi to taste.",
            "storage": "Store in a cool, dry place away from direct sunlight. Reseal the bottle after each use.",
            "price": "",
            "inquiry_link": "",
        },
        featured=packshot,
    )

    create_product(
        "Tita's Malunggay Tea — Family Pack",
        "titas-malunggay-tea-family-pack",
        """<p>Two bottles of our original malunggay tea at a better value — perfect for sharing with the whole family.</p>
<p>Same pure leaves, same careful drying, double the convenience.</p>""",
        acf={
            "product_short_desc": "Two 100g bottles of our original malunggay tea — great value for sharing.",
            "product_gallery": [malunggay7, malunggay8],
            "packaging": "2 × transparent cylindrical bottle with white screw cap",
            "net_weight": "2 × 100g",
            "ingredients": "100% dried malunggay (Moringa oleifera) leaves.",
            "preparation": "Same as original — scoop, steep for 3–5 minutes, and enjoy.",
            "storage": "Store in a cool, dry place away from direct sunlight. Reseal after each use.",
            "price": "",
            "inquiry_link": "",
        },
        featured=packshot,
    )

    print("== 6. Settings ==")
    set_settings(
        show_on_front="page",
        page_on_front=str(home_id),
        page_for_posts=str(news_id),
        title="Tita's Malunggay Tea",
        description="Pure malunggay tea — naturally nourishing, conveniently packed.",
    )

    print("== 7. Verify ==")
    front = req("GET", "/wp-json/wp/v2/settings")
    print(f"  show_on_front={front.get('show_on_front')} page_on_front={front.get('page_on_front')} page_for_posts={front.get('page_for_posts')}")

    print("\nDONE.")


if __name__ == "__main__":
    main()
