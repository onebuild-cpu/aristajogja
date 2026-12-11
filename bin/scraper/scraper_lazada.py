"""Lazada marketplace worker.

Dedicated Lazada (lazada.co.id) extractor for the product title, price range,
seller name, ratings, sold count, description and the main image.
"""

from __future__ import annotations

from scraper_common import *  # noqa: F401,F403

MARKETPLACE = "lazada"

READY_SELECTOR = "h1, [class*='pdp-mod-product-badge-title']"

SELECTORS: Dict[str, Dict[str, Any]] = {
    "ready": READY_SELECTOR,
    "price": [
        "[class*='pdp-price']",
        "[class*='price']",
        "[data-testid*='price' i]",
    ],
    "image": [
        "img.item-gallery__image-photo",
        ".pdp-product-media img",
        "[class*='gallery'] img",
        "img",
    ],
    "vendor": [
        "[class*='seller-name']",
        "[class*='shop-name']",
        "[class*='seller']",
        "[class*='shop']",
    ],
}

LAZADA_LAYOUT_JS = r"""
() => {
    const clean = (value) => (value || '').replace(/\s+/g, ' ').trim();
    const isVisible = (el) => {
        if (!el) return false;
        const style = getComputedStyle(el);
        const rect = el.getBoundingClientRect();
        if (rect.width <= 0 || rect.height <= 0) return false;
        return !(style.display === 'none' || style.visibility === 'hidden');
    };
    const ignored = (el) => {
        for (let node = el; node; node = node.parentElement) {
            const tag = node.tagName;
            if (tag === 'DEL' || tag === 'S') return true;
            const cls = (typeof node.className === 'string' ? node.className : '').toLowerCase();
            if (cls.includes('deleted') || cls.includes('original') || cls.includes('line-through')) {
                return true;
            }
        }
        return false;
    };
    const root = document.querySelector('main') || document.body;
    let title = '';
    const titleEl = document.querySelector('.pdp-mod-product-badge-title') || root.querySelector('h1');
    if (titleEl && isVisible(titleEl)) {
        title = clean(titleEl.innerText || titleEl.textContent || '');
    }
    if (!title) {
        const meta = document.querySelector('meta[property="og:title"]');
        if (meta) title = clean(meta.getAttribute('content') || '');
    }
    let priceText = '';
    let best = null;
    for (const el of root.querySelectorAll('div, span, p, b, strong')) {
        if (!isVisible(el) || ignored(el)) continue;
        const text = clean(el.innerText || el.textContent || '');
        if (!text || text.length > 80 || !/Rp\s?\d/i.test(text)) continue;
        const rect = el.getBoundingClientRect();
        if (rect.top < 0 || rect.top > 1000) continue;
        const size = parseFloat(getComputedStyle(el).fontSize) || 0;
        const cls = (typeof el.className === 'string' ? el.className : '').toLowerCase();
        const score = (cls.includes('price') ? 0 : 1);
        const candidate = {text, score, size, top: rect.top};
        if (!best || candidate.score < best.score || (candidate.score === best.score && candidate.size > best.size)) {
            best = candidate;
        }
    }
    if (best) priceText = best.text;
    let image = '';
    const og = document.querySelector('meta[property="og:image"]');
    if (og) image = clean(og.getAttribute('content') || '');
    if (!image) {
        const img = document.querySelector('img.item-gallery__image-photo, .pdp-product-media img');
        if (img) image = img.currentSrc || img.src || '';
    }
    let vendor = '';
    for (const selector of ['[class*="seller-name"]', '[class*="shop-name"]', '[class*="seller"]']) {
        const el = root.querySelector(selector);
        if (el && isVisible(el)) {
            vendor = clean(el.innerText || el.textContent || '');
            if (vendor) break;
        }
    }
    let rating = '';
    for (const el of root.querySelectorAll('[class*="rating"]')) {
        const text = clean(el.innerText || el.textContent || '');
        const match = text.match(/([0-5](?:[.,]\d{1,2})?)/);
        if (match) {
            rating = match[1];
            break;
        }
    }
    let sold = '';
    for (const el of root.querySelectorAll('div, span, p')) {
        const text = clean(el.innerText || el.textContent || '');
        if (text.length <= 60 && /(?:terjual|sold)/i.test(text)) {
            sold = text;
            break;
        }
    }
    let description = '';
    const detail = document.querySelector('.pdp-product-detail, [class*="product-detail"]');
    if (detail) {
        description = (detail.innerText || detail.textContent || '')
            .replace(/\r/g, '')
            .replace(/[ \t]+/g, ' ')
            .replace(/ *\n */g, '\n')
            .trim();
    }
    return {title, price_text: priceText, image, vendor_name: vendor, product_rating: rating, sold_text: sold, description};
}
"""


def lazy_layout_data(page: Page) -> Dict[str, str]:
    """Return the visible Lazada PDP layout fields."""
    if not hasattr(page, "locator"):
        return {}
    try:
        value = page.evaluate(LAZADA_LAYOUT_JS)
    except PlaywrightError:
        return {}
    if not isinstance(value, dict):
        return {}

    layout: Dict[str, str] = {}
    for key in (
        "title",
        "price_text",
        "image",
        "vendor_name",
        "product_rating",
        "sold_text",
    ):
        item = value.get(key)
        if isinstance(item, str):
            layout[key] = clean_whitespace(item)
        else:
            layout[key] = ""
    description = value.get("description")
    if isinstance(description, str):
        layout["description"] = clean_multiline(description)
    else:
        layout["description"] = ""
    return layout


def strip_lazada_title(title: str) -> str:
    """Remove the Lazada title suffix from a product title."""
    value = clean_whitespace(title)
    value = re.sub(r"\s*\|\s*Lazada.*$", "", value, flags=re.IGNORECASE)
    value = re.sub(r"\s*-\s*Lazada.*$", "", value, flags=re.IGNORECASE)
    return value.strip()


def is_original_price_element(element: Any) -> bool:
    """Return True when the element belongs to a struck-through original price."""
    current = element
    while current is not None:
        name = getattr(current, "name", "")
        if name in ("del", "s"):
            return True
        if hasattr(current, "get"):
            classes = current.get("class") or []
            if isinstance(classes, str):
                classes = [classes]
            marker = " ".join(str(item) for item in classes).lower()
            if "deleted" in marker or "original" in marker or "strike" in marker:
                return True
        current = current.parent
    return False


def lazada_prices(soup: BeautifulSoup, node: Dict[str, Any], layout_price: str) -> List[str]:
    """Return the selling prices of a Lazada PDP without original prices."""
    prices: List[str] = []
    if layout_price:
        prices.extend(normalize_prices(layout_price))

    for selector in SELECTORS["price"]:
        for element in soup.select(selector):
            if is_original_price_element(element):
                continue
            text = text_without_discounts(element)
            if not text or len(text) > PRICE_TEXT_LIMIT:
                continue
            if PRICE_NOISE_PATTERN.search(text):
                continue
            prices.extend(normalize_prices(text))

    if not prices:
        prices.extend(json_ld_prices(node))
    return prices


def lazada_description(soup: BeautifulSoup, node: Dict[str, Any]) -> str:
    """Return the Lazada product description."""
    for selector in (
        ".pdp-product-detail",
        "[class*='product-detail']",
        "[class*='ProductDetail']",
        "[class*='description']",
    ):
        element = soup.select_one(selector)
        if element is None:
            continue
        text = element_multiline_text(element)
        text = re.sub(r"^deskripsi produk\s*", "", text, flags=re.IGNORECASE).strip()
        if len(text) > 20:
            return text
    if node:
        description = node.get("description")
        if isinstance(description, str) and description.strip():
            return clean_multiline(description)
    return ""


def extract_fields(soup: BeautifulSoup, page: Page, url: str) -> Dict[str, str]:
    """Extract the PDP fields of a Lazada product page."""
    fields = empty_fields()
    node = soup_json_ld(soup, url)
    layout: Dict[str, str] = {}
    if page is not None:
        layout = lazy_layout_data(page)

    title = strip_lazada_title(layout.get("title", ""))
    if not title:
        for selector in ("[class*='pdp-mod-product-badge-title']", "h1"):
            element = soup.select_one(selector)
            if element is None:
                continue
            candidate = strip_lazada_title(soup_text(element))
            if candidate:
                title = candidate
                break
    if not title:
        title = strip_lazada_title(soup_meta(soup, "og:title"))
    if not title and node:
        name = node.get("name")
        if isinstance(name, str):
            title = strip_lazada_title(name)
    fields["title"] = title

    set_price_range(fields, lazada_prices(soup, node, layout.get("price_text", "")))

    image = clean_image_url(absolute_url(layout.get("image", "")))
    if not image:
        image = clean_image_url(soup_meta(soup, "og:image"))
    if not image and node:
        image = clean_image_url(json_ld_image(node.get("image")))
    if not image:
        for selector in SELECTORS["image"]:
            element = soup.select_one(selector)
            if element is None:
                continue
            source = element.get("src", "") or element.get("data-src", "")
            if isinstance(source, str) and source:
                image = clean_image_url(absolute_url(source))
                if image:
                    break
    fields["image"] = image

    vendor = clean_whitespace(layout.get("vendor_name", ""))
    if not vendor:
        shop_element = find_shop_element(soup, SELECTORS)
        if shop_element is not None:
            vendor = shop_name_of(shop_element)
    if not vendor and node:
        vendor = json_ld_seller_name(node)
    fields["vendor"] = vendor

    fields["product_rating"] = normalize_rating(layout.get("product_rating", ""))
    if not fields["product_rating"] and node:
        fields["product_rating"] = json_ld_rating(node)
    if not fields["product_rating"] or not fields["store_rating"]:
        order_index: Dict[int, int] = {}
        for position, element in enumerate(soup.find_all(True)):
            order_index[id(element)] = position
        shop_element = find_shop_element(soup, SELECTORS)
        candidates = find_rating_candidates(soup)
        product_rating, store_rating = assign_ratings(candidates, shop_element, order_index)
        if not fields["product_rating"]:
            fields["product_rating"] = product_rating
        if not fields["store_rating"]:
            fields["store_rating"] = store_rating

    fields["sold_count"] = sold_count_from_text(layout.get("sold_text", ""))
    if not fields["sold_count"]:
        fields["sold_count"] = find_sold_count(soup)

    fields["description"] = clean_multiline(layout.get("description", ""))
    if not fields["description"]:
        fields["description"] = lazada_description(soup, node)

    return fields
